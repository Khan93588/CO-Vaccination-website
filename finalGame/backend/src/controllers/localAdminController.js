import prisma from '../config/database.js';
import { generateUniqueId, paginateResults, buildPaginationResponse } from '../utils/helpers.js';
import analyticsService from '../services/analyticsService.js';
import puppeteerService from '../services/puppeteerService.js';

export const createPlayer = async (req, res, next) => {
  try {
    const { username, email, phone } = req.body;

    const playerId = generateUniqueId('PLR');

    const player = await prisma.player.create({
      data: {
        playerId,
        username,
        email,
        phone,
        createdBy: req.user.id,
      },
    });

    res.status(201).json({
      success: true,
      message: 'Player created successfully',
      data: player,
    });
  } catch (error) {
    next(error);
  }
};

export const getMyPlayers = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, search = '' } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      createdBy: req.user.id,
      ...(search && {
        OR: [
          { playerId: { contains: search } },
          { username: { contains: search } },
          { email: { contains: search } },
        ],
      }),
    };

    const [players, total] = await Promise.all([
      prisma.player.findMany({
        where,
        include: {
          _count: {
            select: {
              gameSessions: true,
              transactions: true,
            },
          },
        },
        skip,
        take,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.player.count({ where }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(players, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const getPlayerDetails = async (req, res, next) => {
  try {
    const { playerId } = req.params;

    const player = await prisma.player.findFirst({
      where: {
        id: parseInt(playerId),
        createdBy: req.user.id,
      },
      include: {
        gameSessions: {
          include: {
            game: {
              select: {
                name: true,
                category: true,
              },
            },
          },
          orderBy: { startTime: 'desc' },
          take: 10,
        },
        transactions: {
          orderBy: { createdAt: 'desc' },
          take: 10,
        },
      },
    });

    if (!player) {
      return res.status(404).json({
        success: false,
        message: 'Player not found',
      });
    }

    res.json({
      success: true,
      data: player,
    });
  } catch (error) {
    next(error);
  }
};

export const updatePlayer = async (req, res, next) => {
  try {
    const { playerId } = req.params;
    const { username, email, phone, isActive } = req.body;

    const player = await prisma.player.findFirst({
      where: {
        id: parseInt(playerId),
        createdBy: req.user.id,
      },
    });

    if (!player) {
      return res.status(404).json({
        success: false,
        message: 'Player not found',
      });
    }

    const updatedPlayer = await prisma.player.update({
      where: { id: parseInt(playerId) },
      data: {
        ...(username && { username }),
        ...(email && { email }),
        ...(phone && { phone }),
        ...(typeof isActive === 'boolean' && { isActive }),
      },
    });

    res.json({
      success: true,
      message: 'Player updated successfully',
      data: updatedPlayer,
    });
  } catch (error) {
    next(error);
  }
};

export const submitTransaction = async (req, res, next) => {
  try {
    const { playerId, gameSessionId, type, amount, description, screenshotUrl } = req.body;

    const player = await prisma.player.findFirst({
      where: {
        id: parseInt(playerId),
        createdBy: req.user.id,
      },
    });

    if (!player) {
      return res.status(404).json({
        success: false,
        message: 'Player not found',
      });
    }

    const transactionId = generateUniqueId('TXN');

    const transaction = await prisma.transaction.create({
      data: {
        transactionId,
        playerId: parseInt(playerId),
        gameSessionId: gameSessionId ? parseInt(gameSessionId) : null,
        type,
        amount: parseFloat(amount),
        description,
        screenshotUrl,
        submittedBy: req.user.id,
      },
      include: {
        player: {
          select: {
            playerId: true,
            username: true,
          },
        },
      },
    });

    res.status(201).json({
      success: true,
      message: 'Transaction submitted for approval',
      data: transaction,
    });
  } catch (error) {
    next(error);
  }
};

export const getMyTransactions = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, status, type } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      submittedBy: req.user.id,
      ...(status && { status }),
      ...(type && { type }),
    };

    const [transactions, total] = await Promise.all([
      prisma.transaction.findMany({
        where,
        include: {
          player: {
            select: {
              playerId: true,
              username: true,
            },
          },
        },
        skip,
        take,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.transaction.count({ where }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(transactions, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const submitDailyReport = async (req, res, next) => {
  try {
    const { reportDate, totalSales, totalWins, totalLosses, notes, screenshotsUrls } = req.body;

    const date = new Date(reportDate);
    date.setHours(0, 0, 0, 0);

    const existingReport = await prisma.dailyReport.findUnique({
      where: {
        reportDate_localAdminId: {
          reportDate: date,
          localAdminId: req.user.id,
        },
      },
    });

    if (existingReport) {
      return res.status(409).json({
        success: false,
        message: 'Report for this date already exists',
      });
    }

    const netProfit = parseFloat(totalSales) - parseFloat(totalLosses);

    const report = await prisma.dailyReport.create({
      data: {
        reportDate: date,
        localAdminId: req.user.id,
        totalSales: parseFloat(totalSales),
        totalWins: parseFloat(totalWins),
        totalLosses: parseFloat(totalLosses),
        netProfit,
        notes,
        screenshotsUrls,
      },
    });

    res.status(201).json({
      success: true,
      message: 'Daily report submitted successfully',
      data: report,
    });
  } catch (error) {
    next(error);
  }
};

export const getMyDailyReports = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, status } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      localAdminId: req.user.id,
      ...(status && { status }),
    };

    const [reports, total] = await Promise.all([
      prisma.dailyReport.findMany({
        where,
        skip,
        take,
        orderBy: { reportDate: 'desc' },
      }),
      prisma.dailyReport.count({ where }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(reports, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const updateDailyReport = async (req, res, next) => {
  try {
    const { reportId } = req.params;
    const { totalSales, totalWins, totalLosses, notes, screenshotsUrls } = req.body;

    const report = await prisma.dailyReport.findFirst({
      where: {
        id: parseInt(reportId),
        localAdminId: req.user.id,
      },
    });

    if (!report) {
      return res.status(404).json({
        success: false,
        message: 'Report not found',
      });
    }

    if (report.status !== 'PENDING') {
      return res.status(400).json({
        success: false,
        message: 'Cannot update approved or rejected report',
      });
    }

    const netProfit = parseFloat(totalSales || report.totalSales) - parseFloat(totalLosses || report.totalLosses);

    const updatedReport = await prisma.dailyReport.update({
      where: { id: parseInt(reportId) },
      data: {
        ...(totalSales && { totalSales: parseFloat(totalSales) }),
        ...(totalWins && { totalWins: parseFloat(totalWins) }),
        ...(totalLosses && { totalLosses: parseFloat(totalLosses) }),
        netProfit,
        ...(notes && { notes }),
        ...(screenshotsUrls && { screenshotsUrls }),
      },
    });

    res.json({
      success: true,
      message: 'Report updated successfully',
      data: updatedReport,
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

export const getIncomeCharts = async (req, res, next) => {
  try {
    const { period = 'month' } = req.query;
    
    const result = await analyticsService.getIncomeChartData(period, req.user.id);
    
    if (!result.success) {
      return res.status(500).json(result);
    }

    res.json(result);
  } catch (error) {
    next(error);
  }
};

export const trackPlayerGame = async (req, res, next) => {
  try {
    const { playerId, gameId } = req.body;

    const player = await prisma.player.findFirst({
      where: {
        id: parseInt(playerId),
        createdBy: req.user.id,
      },
    });

    if (!player) {
      return res.status(404).json({
        success: false,
        message: 'Player not found',
      });
    }

    const game = await prisma.game.findUnique({
      where: { id: parseInt(gameId) },
    });

    if (!game) {
      return res.status(404).json({
        success: false,
        message: 'Game not found',
      });
    }

    const result = await puppeteerService.trackGameSession(
      game.gameUrl,
      parseInt(playerId),
      parseInt(gameId)
    );

    res.json(result);
  } catch (error) {
    next(error);
  }
};

export const verifyPlayerHistory = async (req, res, next) => {
  try {
    const { playerId, gameId, startDate, endDate } = req.query;

    const player = await prisma.player.findFirst({
      where: {
        id: parseInt(playerId),
        createdBy: req.user.id,
      },
    });

    if (!player) {
      return res.status(404).json({
        success: false,
        message: 'Player not found',
      });
    }

    const result = await puppeteerService.verifyPlayerGameHistory(
      parseInt(playerId),
      parseInt(gameId),
      new Date(startDate),
      new Date(endDate)
    );

    res.json(result);
  } catch (error) {
    next(error);
  }
};
