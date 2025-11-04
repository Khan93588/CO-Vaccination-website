import express from 'express';
import { body } from 'express-validator';
import { validate } from '../middleware/validator.js';
import { authenticate, authorize } from '../middleware/auth.js';
import * as superAdminController from '../controllers/superAdminController.js';

const router = express.Router();

router.use(authenticate);
router.use(authorize('SUPER_ADMIN'));

router.post(
  '/local-admins',
  [
    body('username').trim().isLength({ min: 3 }).withMessage('Username must be at least 3 characters'),
    body('email').isEmail().withMessage('Invalid email address'),
    body('password').isLength({ min: 6 }).withMessage('Password must be at least 6 characters'),
    body('fullName').trim().notEmpty().withMessage('Full name is required'),
    validate,
  ],
  superAdminController.createLocalAdmin
);

router.get('/local-admins', superAdminController.getAllLocalAdmins);

router.patch('/users/:userId/toggle-status', superAdminController.toggleUserStatus);

router.get('/pending-approvals', superAdminController.getPendingApprovals);

router.patch('/transactions/:transactionId/approve', superAdminController.approveTransaction);

router.patch(
  '/transactions/:transactionId/reject',
  [
    body('reason').trim().notEmpty().withMessage('Rejection reason is required'),
    validate,
  ],
  superAdminController.rejectTransaction
);

router.get('/approval-history', superAdminController.getApprovalHistory);

router.get('/daily-reports', superAdminController.getDailyReports);

router.patch('/daily-reports/:reportId/approve', superAdminController.approveDailyReport);

router.patch(
  '/daily-reports/:reportId/reject',
  [
    body('reason').trim().notEmpty().withMessage('Rejection reason is required'),
    validate,
  ],
  superAdminController.rejectDailyReport
);

router.get('/dashboard/stats', superAdminController.getDashboardStats);

router.get('/dashboard/income-charts', superAdminController.getIncomeCharts);

router.get('/dashboard/local-admin-performance', superAdminController.getLocalAdminPerformance);

router.get('/players', superAdminController.getAllPlayersData);

export default router;
