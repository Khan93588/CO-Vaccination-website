import express from 'express';
import cors from 'cors';
import { config } from './config/env.js';
import { connectDatabase, disconnectDatabase } from './config/database.js';
import { errorHandler, notFound } from './middleware/errorHandler.js';

import authRoutes from './routes/authRoutes.js';
import superAdminRoutes from './routes/superAdminRoutes.js';
import localAdminRoutes from './routes/localAdminRoutes.js';
import developerRoutes from './routes/developerRoutes.js';

const app = express();

app.use(cors({
  origin: config.frontendUrl,
  credentials: true,
}));

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.use('/uploads', express.static('uploads'));

app.get('/', (req, res) => {
  res.json({
    success: true,
    message: 'Gaming Admin Dashboard API',
    version: '1.0.0',
    endpoints: {
      auth: '/api/auth',
      superAdmin: '/api/super-admin',
      localAdmin: '/api/local-admin',
      developer: '/api/developer',
    },
  });
});

app.get('/api/health', (req, res) => {
  res.json({
    success: true,
    message: 'Server is running',
    timestamp: new Date().toISOString(),
  });
});

app.use('/api/auth', authRoutes);
app.use('/api/super-admin', superAdminRoutes);
app.use('/api/local-admin', localAdminRoutes);
app.use('/api/developer', developerRoutes);

app.use(notFound);
app.use(errorHandler);

const startServer = async () => {
  try {
    await connectDatabase();

    app.listen(config.port, () => {
      console.log(`
╔═══════════════════════════════════════════════════════════╗
║                                                           ║
║   🎮 Gaming Admin Dashboard API Server                   ║
║                                                           ║
║   Server running on: http://localhost:${config.port}              ║
║   Environment: ${config.nodeEnv}                            ║
║                                                           ║
║   API Endpoints:                                          ║
║   - Auth:        /api/auth                                ║
║   - Super Admin: /api/super-admin                         ║
║   - Local Admin: /api/local-admin                         ║
║   - Developer:   /api/developer                           ║
║                                                           ║
╚═══════════════════════════════════════════════════════════╝
      `);
    });
  } catch (error) {
    console.error('Failed to start server:', error);
    process.exit(1);
  }
};

process.on('SIGINT', async () => {
  console.log('\n🛑 Shutting down server...');
  await disconnectDatabase();
  process.exit(0);
});

process.on('SIGTERM', async () => {
  console.log('\n🛑 Shutting down server...');
  await disconnectDatabase();
  process.exit(0);
});

startServer();

export default app;
