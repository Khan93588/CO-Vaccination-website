import prisma from '../config/database.js';
import { paginateResults, buildPaginationResponse } from '../utils/helpers.js';
import analyticsService from '../services/analyticsService.js';

export const getAllGames = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, search = '', category } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      ...(search && {
        OR: [
          { name: { contains: search } },
          { category: { contains: search } },
        ],
      }),
      ...(category && { category }),
    };

    const [games, total] = await Promise.all([
      prisma.game.findMany({
        where,
        include: {
          _count: {
            select: {
              gameSessions: true,
            },
          },
        },
        skip,
        take,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.game.count({ where }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(games, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const getGameById = async (req, res, next) => {
  try {
    const { gameId } = req.params;

    const game = await prisma.game.findUnique({
      where: { id: parseInt(gameId) },
      include: {
        gameEdits: {
          include: {
            editor: {
              select: {
                username: true,
                fullName: true,
              },
            },
          },
          orderBy: { createdAt: 'desc' },
          take: 10,
        },
        _count: {
          select: {
            gameSessions: true,
          },
        },
      },
    });

    if (!game) {
      return res.status(404).json({
        success: false,
        message: 'Game not found',
      });
    }

    res.json({
      success: true,
      data: game,
    });
  } catch (error) {
    next(error);
  }
};

export const createGame = async (req, res, next) => {
  try {
    const { name, category, gameUrl, imageUrl, description } = req.body;

    const game = await prisma.game.create({
      data: {
        name,
        category,
        gameUrl,
        imageUrl,
        description,
      },
    });

    await prisma.gameEditLog.create({
      data: {
        gameId: game.id,
        editedBy: req.user.id,
        fieldChanged: 'CREATED',
        newValue: 'Game created',
      },
    });

    res.status(201).json({
      success: true,
      message: 'Game created successfully',
      data: game,
    });
  } catch (error) {
    next(error);
  }
};

export const updateGame = async (req, res, next) => {
  try {
    const { gameId } = req.params;
    const { name, category, gameUrl, imageUrl, description, isActive } = req.body;

    const game = await prisma.game.findUnique({
      where: { id: parseInt(gameId) },
    });

    if (!game) {
      return res.status(404).json({
        success: false,
        message: 'Game not found',
      });
    }

    const editLogs = [];

    if (name && name !== game.name) {
      editLogs.push({
        gameId: parseInt(gameId),
        editedBy: req.user.id,
        fieldChanged: 'name',
        oldValue: game.name,
        newValue: name,
      });
    }

    if (category && category !== game.category) {
      editLogs.push({
        gameId: parseInt(gameId),
        editedBy: req.user.id,
        fieldChanged: 'category',
        oldValue: game.category,
        newValue: category,
      });
    }

    if (gameUrl && gameUrl !== game.gameUrl) {
      editLogs.push({
        gameId: parseInt(gameId),
        editedBy: req.user.id,
        fieldChanged: 'gameUrl',
        oldValue: game.gameUrl,
        newValue: gameUrl,
      });
    }

    if (imageUrl && imageUrl !== game.imageUrl) {
      editLogs.push({
        gameId: parseInt(gameId),
        editedBy: req.user.id,
        fieldChanged: 'imageUrl',
        oldValue: game.imageUrl,
        newValue: imageUrl,
      });
    }

    if (description && description !== game.description) {
      editLogs.push({
        gameId: parseInt(gameId),
        editedBy: req.user.id,
        fieldChanged: 'description',
        oldValue: game.description,
        newValue: description,
      });
    }

    if (typeof isActive === 'boolean' && isActive !== game.isActive) {
      editLogs.push({
        gameId: parseInt(gameId),
        editedBy: req.user.id,
        fieldChanged: 'isActive',
        oldValue: game.isActive.toString(),
        newValue: isActive.toString(),
      });
    }

    const updatedGame = await prisma.$transaction(async (tx) => {
      const updated = await tx.game.update({
        where: { id: parseInt(gameId) },
        data: {
          ...(name && { name }),
          ...(category && { category }),
          ...(gameUrl && { gameUrl }),
          ...(imageUrl && { imageUrl }),
          ...(description && { description }),
          ...(typeof isActive === 'boolean' && { isActive }),
        },
      });

      if (editLogs.length > 0) {
        await tx.gameEditLog.createMany({
          data: editLogs,
        });
      }

      return updated;
    });

    res.json({
      success: true,
      message: 'Game updated successfully',
      data: updatedGame,
    });
  } catch (error) {
    next(error);
  }
};

export const deleteGame = async (req, res, next) => {
  try {
    const { gameId } = req.params;

    const game = await prisma.game.findUnique({
      where: { id: parseInt(gameId) },
    });

    if (!game) {
      return res.status(404).json({
        success: false,
        message: 'Game not found',
      });
    }

    await prisma.game.delete({
      where: { id: parseInt(gameId) },
    });

    res.json({
      success: true,
      message: 'Game deleted successfully',
    });
  } catch (error) {
    next(error);
  }
};

export const getGameEditHistory = async (req, res, next) => {
  try {
    const { gameId } = req.params;
    const { page = 1, limit = 20 } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const [edits, total] = await Promise.all([
      prisma.gameEditLog.findMany({
        where: { gameId: parseInt(gameId) },
        include: {
          editor: {
            select: {
              username: true,
              fullName: true,
            },
          },
        },
        skip,
        take,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.gameEditLog.count({ where: { gameId: parseInt(gameId) } }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(edits, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const getMyEditHistory = async (req, res, next) => {
  try {
    const { page = 1, limit = 20 } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const [edits, total] = await Promise.all([
      prisma.gameEditLog.findMany({
        where: { editedBy: req.user.id },
        include: {
          game: {
            select: {
              name: true,
              category: true,
            },
          },
        },
        skip,
        take,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.gameEditLog.count({ where: { editedBy: req.user.id } }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(edits, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const getDashboardStats = async (req, res, next) => {
  try {
    const result = await analyticsService.getDashboardStats(req.user.id, req.user.role);
    
    if (!result.success) {
      return res.status(500).json(result);
    }

    res.json(result);
  } catch (error) {
    next(error);
  }
};

export const getGameCategories = async (req, res, next) => {
  try {
    const categories = await prisma.game.findMany({
      select: {
        category: true,
      },
      distinct: ['category'],
    });

    res.json({
      success: true,
      data: categories.map(c => c.category),
    });
  } catch (error) {
    next(error);
  }
};
