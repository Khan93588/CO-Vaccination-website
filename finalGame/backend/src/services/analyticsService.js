import prisma from '../config/database.js';
import { calculateDateRange } from '../utils/helpers.js';

class AnalyticsService {
  async getDashboardStats(userId, userRole) {
    try {
      const stats = {};

      if (userRole === 'SUPER_ADMIN') {
        stats.totalLocalAdmins = await prisma.user.count({
          where: { role: 'LOCAL_ADMIN', isActive: true },
        });

        stats.totalDevelopers = await prisma.user.count({
          where: { role: 'DEVELOPER', isActive: true },
        });

        stats.totalPlayers = await prisma.player.count({
          where: { isActive: true },
        });

        stats.totalGames = await prisma.game.count({
          where: { isActive: true },
        });

        const { startDate, endDate } = calculateDateRange('today');
        stats.todayTransactions = await prisma.transaction.count({
          where: {
            createdAt: { gte: startDate, lte: endDate },
          },
        });

        stats.pendingApprovals = await prisma.transaction.count({
          where: { status: 'PENDING' },
        });

        stats.pendingReports = await prisma.dailyReport.count({
          where: { status: 'PENDING' },
        });

        const todayIncome = await prisma.transaction.aggregate({
          where: {
            createdAt: { gte: startDate, lte: endDate },
            status: 'APPROVED',
            type: { in: ['WIN', 'DEPOSIT'] },
          },
          _sum: { amount: true },
        });

        const todayExpense = await prisma.transaction.aggregate({
          where: {
            createdAt: { gte: startDate, lte: endDate },
            status: 'APPROVED',
            type: { in: ['LOSS', 'WITHDRAWAL'] },
          },
          _sum: { amount: true },
        });

        stats.todayIncome = todayIncome._sum.amount || 0;
        stats.todayExpense = todayExpense._sum.amount || 0;
        stats.todayProfit = stats.todayIncome - stats.todayExpense;

      } else if (userRole === 'LOCAL_ADMIN') {
        stats.totalPlayers = await prisma.player.count({
          where: { createdBy: userId, isActive: true },
        });

        const { startDate, endDate } = calculateDateRange('today');
        stats.todayTransactions = await prisma.transaction.count({
          where: {
            submittedBy: userId,
            createdAt: { gte: startDate, lte: endDate },
          },
        });

        stats.pendingTransactions = await prisma.transaction.count({
          where: { submittedBy: userId, status: 'PENDING' },
        });

        const todayIncome = await prisma.transaction.aggregate({
          where: {
            submittedBy: userId,
            createdAt: { gte: startDate, lte: endDate },
            status: 'APPROVED',
            type: { in: ['WIN', 'DEPOSIT'] },
          },
          _sum: { amount: true },
        });

        stats.todayIncome = todayIncome._sum.amount || 0;

      } else if (userRole === 'DEVELOPER') {
        stats.totalGames = await prisma.game.count();
        stats.activeGames = await prisma.game.count({
          where: { isActive: true },
        });
        stats.totalEdits = await prisma.gameEditLog.count({
          where: { editedBy: userId },
        });
      }

      return {
        success: true,
        data: stats,
      };
    } catch (error) {
      console.error('Error getting dashboard stats:', error);
      return {
        success: false,
        message: 'Failed to get dashboard stats',
        error: error.message,
      };
    }
  }

  async getIncomeChartData(period = 'month', localAdminId = null) {
    try {
      const { startDate, endDate } = calculateDateRange(period);

      const whereClause = {
        createdAt: { gte: startDate, lte: endDate },
        status: 'APPROVED',
      };

      if (localAdminId) {
        whereClause.submittedBy = localAdminId;
      }

      const transactions = await prisma.transaction.findMany({
        where: whereClause,
        select: {
          createdAt: true,
          type: true,
          amount: true,
        },
        orderBy: { createdAt: 'asc' },
      });

      const chartData = {};
      transactions.forEach(transaction => {
        const date = transaction.createdAt.toISOString().split('T')[0];
        
        if (!chartData[date]) {
          chartData[date] = { date, income: 0, expense: 0, profit: 0 };
        }

        if (['WIN', 'DEPOSIT'].includes(transaction.type)) {
          chartData[date].income += parseFloat(transaction.amount);
        } else if (['LOSS', 'WITHDRAWAL'].includes(transaction.type)) {
          chartData[date].expense += parseFloat(transaction.amount);
        }

        chartData[date].profit = chartData[date].income - chartData[date].expense;
      });

      return {
        success: true,
        data: Object.values(chartData),
      };
    } catch (error) {
      console.error('Error getting income chart data:', error);
      return {
        success: false,
        message: 'Failed to get income chart data',
        error: error.message,
      };
    }
  }

  async getPlayerStatsChart(localAdminId = null) {
    try {
      const whereClause = localAdminId ? { createdBy: localAdminId } : {};

      const players = await prisma.player.findMany({
        where: whereClause,
        select: {
          id: true,
          username: true,
          totalGamesPlayed: true,
          totalWins: true,
          totalLosses: true,
          balance: true,
        },
        orderBy: { totalGamesPlayed: 'desc' },
        take: 10,
      });

      return {
        success: true,
        data: players,
      };
    } catch (error) {
      console.error('Error getting player stats chart:', error);
      return {
        success: false,
        message: 'Failed to get player stats chart',
        error: error.message,
      };
    }
  }

  async getLocalAdminPerformance() {
    try {
      const localAdmins = await prisma.user.findMany({
        where: { role: 'LOCAL_ADMIN', isActive: true },
        select: {
          id: true,
          username: true,
          fullName: true,
        },
      });

      const performance = await Promise.all(
        localAdmins.map(async (admin) => {
          const { startDate, endDate } = calculateDateRange('month');

          const totalPlayers = await prisma.player.count({
            where: { createdBy: admin.id },
          });

          const monthlyTransactions = await prisma.transaction.count({
            where: {
              submittedBy: admin.id,
              createdAt: { gte: startDate, lte: endDate },
            },
          });

          const monthlyIncome = await prisma.transaction.aggregate({
            where: {
              submittedBy: admin.id,
              createdAt: { gte: startDate, lte: endDate },
              status: 'APPROVED',
              type: { in: ['WIN', 'DEPOSIT'] },
            },
            _sum: { amount: true },
          });

          const monthlyExpense = await prisma.transaction.aggregate({
            where: {
              submittedBy: admin.id,
              createdAt: { gte: startDate, lte: endDate },
              status: 'APPROVED',
              type: { in: ['LOSS', 'WITHDRAWAL'] },
            },
            _sum: { amount: true },
          });

          return {
            adminId: admin.id,
            username: admin.username,
            fullName: admin.fullName,
            totalPlayers,
            monthlyTransactions,
            monthlyIncome: monthlyIncome._sum.amount || 0,
            monthlyExpense: monthlyExpense._sum.amount || 0,
            monthlyProfit: (monthlyIncome._sum.amount || 0) - (monthlyExpense._sum.amount || 0),
          };
        })
      );

      return {
        success: true,
        data: performance,
      };
    } catch (error) {
      console.error('Error getting local admin performance:', error);
      return {
        success: false,
        message: 'Failed to get local admin performance',
        error: error.message,
      };
    }
  }

  async generateMonthlyReport(month, year, localAdminId = null) {
    try {
      const startDate = new Date(year, month - 1, 1);
      const endDate = new Date(year, month, 0, 23, 59, 59);

      const whereClause = {
        createdAt: { gte: startDate, lte: endDate },
        status: 'APPROVED',
      };

      if (localAdminId) {
        whereClause.submittedBy = localAdminId;
      }

      const income = await prisma.transaction.aggregate({
        where: {
          ...whereClause,
          type: { in: ['WIN', 'DEPOSIT'] },
        },
        _sum: { amount: true },
        _count: true,
      });

      const expense = await prisma.transaction.aggregate({
        where: {
          ...whereClause,
          type: { in: ['LOSS', 'WITHDRAWAL'] },
        },
        _sum: { amount: true },
        _count: true,
      });

      const totalPlayers = localAdminId
        ? await prisma.player.count({ where: { createdBy: localAdminId } })
        : await prisma.player.count();

      const monthlyData = {
        month,
        year,
        localAdminId,
        totalIncome: income._sum.amount || 0,
        totalExpense: expense._sum.amount || 0,
        netProfit: (income._sum.amount || 0) - (expense._sum.amount || 0),
        totalTransactions: (income._count || 0) + (expense._count || 0),
        totalPlayers,
      };

      await prisma.monthlyIncome.upsert({
        where: {
          month_year_localAdminId: {
            month,
            year,
            localAdminId,
          },
        },
        update: monthlyData,
        create: monthlyData,
      });

      return {
        success: true,
        data: monthlyData,
      };
    } catch (error) {
      console.error('Error generating monthly report:', error);
      return {
        success: false,
        message: 'Failed to generate monthly report',
        error: error.message,
      };
    }
  }
}

export default new AnalyticsService();
