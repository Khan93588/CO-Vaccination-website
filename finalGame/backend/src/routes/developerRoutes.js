import express from 'express';
import { body } from 'express-validator';
import { validate } from '../middleware/validator.js';
import { authenticate, authorize } from '../middleware/auth.js';
import * as developerController from '../controllers/developerController.js';

const router = express.Router();

router.use(authenticate);
router.use(authorize('DEVELOPER', 'SUPER_ADMIN'));

router.get('/games', developerController.getAllGames);

router.get('/games/:gameId', developerController.getGameById);

router.post(
  '/games',
  [
    body('name').trim().notEmpty().withMessage('Game name is required'),
    body('category').trim().notEmpty().withMessage('Category is required'),
    body('gameUrl').trim().isURL().withMessage('Valid game URL is required'),
    body('imageUrl').optional().trim().isURL().withMessage('Valid image URL is required'),
    body('description').optional().trim(),
    validate,
  ],
  developerController.createGame
);

router.put(
  '/games/:gameId',
  [
    body('name').optional().trim().notEmpty().withMessage('Game name cannot be empty'),
    body('category').optional().trim().notEmpty().withMessage('Category cannot be empty'),
    body('gameUrl').optional().trim().isURL().withMessage('Valid game URL is required'),
    body('imageUrl').optional().trim(),
    body('description').optional().trim(),
    body('isActive').optional().isBoolean().withMessage('isActive must be boolean'),
    validate,
  ],
  developerController.updateGame
);

router.delete('/games/:gameId', developerController.deleteGame);

router.get('/games/:gameId/edit-history', developerController.getGameEditHistory);

router.get('/my-edits', developerController.getMyEditHistory);

router.get('/dashboard/stats', developerController.getDashboardStats);

router.get('/game-categories', developerController.getGameCategories);

export default router;
