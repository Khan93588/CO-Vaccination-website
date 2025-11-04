import prisma from '../config/database.js';
import { hashPassword, paginateResults, buildPaginationResponse } from '../utils/helpers.js';
import analyticsService from '../services/analyticsService.js';

export const createLocalAdmin = async (req, res, next) => {
  try {
    const { username, email, password, fullName } = req.body;

    const existingUser = await prisma.user.findFirst({
      where: { OR: [{ username }, { email }] },
    });

    if (existingUser) {
      return res.status(409).json({
        success: false,
        message: 'Username or email already exists',
      });
    }

    const hashedPassword = await hashPassword(password);

    const localAdmin = await prisma.user.create({
      data: {
        username,
        email,
        password: hashedPassword,
        fullName,
        role: 'LOCAL_ADMIN',
        createdById: req.user.id,
      },
      select: {
        id: true,
        username: true,
        email: true,
        fullName: true,
        role: true,
        createdAt: true,
      },
    });

    res.status(201).json({
      success: true,
      message: 'Local admin created successfully',
      data: localAdmin,
    });
  } catch (error) {
    next(error);
  }
};

export const getAllLocalAdmins = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, search = '' } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      role: 'LOCAL_ADMIN',
      ...(search && {
        OR: [
          { username: { contains: search } },
          { email: { contains: search } },
          { fullName: { contains: search } },
        ],
      }),
    };

    const [localAdmins, total] = await Promise.all([
      prisma.user.findMany({
        where,
        select: {
          id: true,
          username: true,
          email: true,
          fullName: true,
          isActive: true,
          createdAt: true,
          _count: {
            select: { createdPlayers: true },
          },
        },
        skip,
        take,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.user.count({ where }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(localAdmins, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const toggleUserStatus = async (req, res, next) => {
  try {
    const { userId } = req.params;

    const user = await prisma.user.findUnique({
      where: { id: parseInt(userId) },
    });

    if (!user) {
      return res.status(404).json({
        success: false,
        message: 'User not found',
      });
    }

    const updatedUser = await prisma.user.update({
      where: { id: parseInt(userId) },
      data: { isActive: !user.isActive },
      select: {
        id: true,
        username: true,
        isActive: true,
      },
    });

    res.json({
      success: true,
      message: `User ${updatedUser.isActive ? 'activated' : 'deactivated'} successfully`,
      data: updatedUser,
    });
  } catch (error) {
    next(error);
  }
};

export const getPendingApprovals = async (req, res, next) => {
  try {
    const { page = 1, limit = 10 } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const [transactions, total] = await Promise.all([
      prisma.transaction.findMany({
        where: { status: 'PENDING' },
        include: {
          player: {
            select: {
              id: true,
              playerId: true,
              username: true,
            },
          },
          submitter: {
            select: {
              id: true,
              username: true,
              fullName: true,
            },
          },
          gameSession: {
            include: {
              game: {
                select: {
                  name: true,
                  category: true,
                },
              },
            },
          },
        },
        skip,
        take,
        orderBy: { createdAt: 'desc' },
      }),
      prisma.transaction.count({ where: { status: 'PENDING' } }),
    ]);

    res.json({
      success: true,
      ...buildPaginationResponse(transactions, total, page, limit),
    });
  } catch (error) {
    next(error);
  }
};

export const approveTransaction = async (req, res, next) => {
  try {
    const { transactionId } = req.params;

    const transaction = await prisma.transaction.findUnique({
      where: { id: parseInt(transactionId) },
      include: { player: true },
    });

    if (!transaction) {
      return res.status(404).json({
        success: false,
        message: 'Transaction not found',
      });
    }

    if (transaction.status !== 'PENDING') {
      return res.status(400).json({
        success: false,
        message: 'Transaction is not pending',
      });
    }

    const updatedTransaction = await prisma.$transaction(async (tx) => {
      const updated = await tx.transaction.update({
        where: { id: parseInt(transactionId) },
        data: {
          status: 'APPROVED',
          approvedBy: req.user.id,
          approvedAt: new Date(),
        },
      });

      if (transaction.type === 'WIN' || transaction.type === 'DEPOSIT') {
        await tx.player.update({
          where: { id: transaction.playerId },
          data: {
            balance: {
              increment: transaction.amount,
            },
          },
        });
      } else if (transaction.type === 'LOSS' || transaction.type === 'WITHDRAWAL') {
        await tx.player.update({
          where: { id: transaction.playerId },
          data: {
            balance: {
              decrement: transaction.amount,
            },
          },
        });
      }

      return updated;
    });

    res.json({
      success: true,
      message: 'Transaction approved successfully',
      data: updatedTransaction,
    });
  } catch (error) {
    next(error);
  }
};

export const rejectTransaction = async (req, res, next) => {
  try {
    const { transactionId } = req.params;
    const { reason } = req.body;

    const transaction = await prisma.transaction.findUnique({
      where: { id: parseInt(transactionId) },
    });

    if (!transaction) {
      return res.status(404).json({
        success: false,
        message: 'Transaction not found',
      });
    }

    if (transaction.status !== 'PENDING') {
      return res.status(400).json({
        success: false,
        message: 'Transaction is not pending',
      });
    }

    const updatedTransaction = await prisma.transaction.update({
      where: { id: parseInt(transactionId) },
      data: {
        status: 'REJECTED',
        rejectionReason: reason,
        approvedBy: req.user.id,
        approvedAt: new Date(),
      },
    });

    res.json({
      success: true,
      message: 'Transaction rejected successfully',
      data: updatedTransaction,
    });
  } catch (error) {
    next(error);
  }
};

export const getApprovalHistory = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, status } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      status: { in: ['APPROVED', 'REJECTED'] },
      ...(status && { status }),
    };

    const [transactions, total] = await Promise.all([
      prisma.transaction.findMany({
        where,
        include: {
          player: {
            select: {
              id: true,
              playerId: true,
              username: true,
            },
          },
          submitter: {
            select: {
              id: true,
              username: true,
              fullName: true,
            },
          },
        },
        skip,
        take,
        orderBy: { approvedAt: 'desc' },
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

export const getDailyReports = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, status, localAdminId } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      ...(status && { status }),
      ...(localAdminId && { localAdminId: parseInt(localAdminId) }),
    };

    const [reports, total] = await Promise.all([
      prisma.dailyReport.findMany({
        where,
        include: {
          localAdmin: {
            select: {
              id: true,
              username: true,
              fullName: true,
            },
          },
        },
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

export const approveDailyReport = async (req, res, next) => {
  try {
    const { reportId } = req.params;

    const report = await prisma.dailyReport.findUnique({
      where: { id: parseInt(reportId) },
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
        message: 'Report is not pending',
      });
    }

    const updatedReport = await prisma.dailyReport.update({
      where: { id: parseInt(reportId) },
      data: {
        status: 'APPROVED',
        approvedBy: req.user.id,
        approvedAt: new Date(),
      },
    });

    res.json({
      success: true,
      message: 'Report approved successfully',
      data: updatedReport,
    });
  } catch (error) {
    next(error);
  }
};

export const rejectDailyReport = async (req, res, next) => {
  try {
    const { reportId } = req.params;
    const { reason } = req.body;

    const report = await prisma.dailyReport.findUnique({
      where: { id: parseInt(reportId) },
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
        message: 'Report is not pending',
      });
    }

    const updatedReport = await prisma.dailyReport.update({
      where: { id: parseInt(reportId) },
      data: {
        status: 'REJECTED',
        rejectionReason: reason,
        approvedBy: req.user.id,
        approvedAt: new Date(),
      },
    });

    res.json({
      success: true,
      message: 'Report rejected successfully',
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
    const { period = 'month', localAdminId } = req.query;
    
    const result = await analyticsService.getIncomeChartData(
      period,
      localAdminId ? parseInt(localAdminId) : null
    );
    
    if (!result.success) {
      return res.status(500).json(result);
    }

    res.json(result);
  } catch (error) {
    next(error);
  }
};

export const getLocalAdminPerformance = async (req, res, next) => {
  try {
    const result = await analyticsService.getLocalAdminPerformance();
    
    if (!result.success) {
      return res.status(500).json(result);
    }

    res.json(result);
  } catch (error) {
    next(error);
  }
};

export const getAllPlayersData = async (req, res, next) => {
  try {
    const { page = 1, limit = 10, search = '', localAdminId } = req.query;
    const { skip, take } = paginateResults(page, limit);

    const where = {
      ...(search && {
        OR: [
          { playerId: { contains: search } },
          { username: { contains: search } },
          { email: { contains: search } },
        ],
      }),
      ...(localAdminId && { createdBy: parseInt(localAdminId) }),
    };

    const [players, total] = await Promise.all([
      prisma.player.findMany({
        where,
        include: {
          localAdmin: {
            select: {
              id: true,
              username: true,
              fullName: true,
            },
          },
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
