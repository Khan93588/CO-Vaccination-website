import express from 'express';
import { body } from 'express-validator';
import { validate } from '../middleware/validator.js';
import { authenticate, authorize } from '../middleware/auth.js';
import * as localAdminController from '../controllers/localAdminController.js';

const router = express.Router();

router.use(authenticate);
router.use(authorize('LOCAL_ADMIN'));

router.post(
  '/players',
  [
    body('username').trim().notEmpty().withMessage('Username is required'),
    body('email').optional().isEmail().withMessage('Invalid email address'),
    body('phone').optional().trim(),
    validate,
  ],
  localAdminController.createPlayer
);

router.get('/players', localAdminController.getMyPlayers);

router.get('/players/:playerId', localAdminController.getPlayerDetails);

router.put(
  '/players/:playerId',
  [
    body('username').optional().trim().notEmpty().withMessage('Username cannot be empty'),
    body('email').optional().isEmail().withMessage('Invalid email address'),
    body('phone').optional().trim(),
    body('isActive').optional().isBoolean().withMessage('isActive must be boolean'),
    validate,
  ],
  localAdminController.updatePlayer
);

router.post(
  '/transactions',
  [
    body('playerId').isInt().withMessage('Valid player ID is required'),
    body('type').isIn(['WIN', 'LOSS', 'DEPOSIT', 'WITHDRAWAL']).withMessage('Invalid transaction type'),
    body('amount').isFloat({ min: 0 }).withMessage('Amount must be a positive number'),
    body('description').optional().trim(),
    body('screenshotUrl').optional().trim(),
    body('gameSessionId').optional().isInt().withMessage('Valid game session ID is required'),
    validate,
  ],
  localAdminController.submitTransaction
);

router.get('/transactions', localAdminController.getMyTransactions);

router.post(
  '/daily-reports',
  [
    body('reportDate').isISO8601().withMessage('Valid date is required'),
    body('totalSales').isFloat({ min: 0 }).withMessage('Total sales must be a positive number'),
    body('totalWins').isFloat({ min: 0 }).withMessage('Total wins must be a positive number'),
    body('totalLosses').isFloat({ min: 0 }).withMessage('Total losses must be a positive number'),
    body('notes').optional().trim(),
    body('screenshotsUrls').optional().isArray().withMessage('Screenshots must be an array'),
    validate,
  ],
  localAdminController.submitDailyReport
);

router.get('/daily-reports', localAdminController.getMyDailyReports);

router.put(
  '/daily-reports/:reportId',
  [
    body('totalSales').optional().isFloat({ min: 0 }).withMessage('Total sales must be a positive number'),
    body('totalWins').optional().isFloat({ min: 0 }).withMessage('Total wins must be a positive number'),
    body('totalLosses').optional().isFloat({ min: 0 }).withMessage('Total losses must be a positive number'),
    body('notes').optional().trim(),
    body('screenshotsUrls').optional().isArray().withMessage('Screenshots must be an array'),
    validate,
  ],
  localAdminController.updateDailyReport
);

router.get('/dashboard/stats', localAdminController.getDashboardStats);

router.get('/dashboard/income-charts', localAdminController.getIncomeCharts);

router.post(
  '/track-game',
  [
    body('playerId').isInt().withMessage('Valid player ID is required'),
    body('gameId').isInt().withMessage('Valid game ID is required'),
    validate,
  ],
  localAdminController.trackPlayerGame
);

router.get('/verify-player-history', localAdminController.verifyPlayerHistory);

export default router;
