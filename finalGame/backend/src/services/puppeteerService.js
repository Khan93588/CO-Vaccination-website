import puppeteer from 'puppeteer';
import { config } from '../config/env.js';
import prisma from '../config/database.js';

class PuppeteerService {
  constructor() {
    this.browser = null;
  }

  async initBrowser() {
    if (!this.browser) {
      this.browser = await puppeteer.launch({
        headless: config.puppeteer.headless,
        args: ['--no-sandbox', '--disable-setuid-sandbox'],
      });
    }
    return this.browser;
  }

  async closeBrowser() {
    if (this.browser) {
      await this.browser.close();
      this.browser = null;
    }
  }

  async trackGameSession(gameUrl, playerId, gameId) {
    let page = null;
    try {
      const browser = await this.initBrowser();
      page = await browser.newPage();

      await page.setViewport({ width: 1920, height: 1080 });

      const sessionId = `SESSION_${Date.now()}_${playerId}`;
      const startTime = new Date();

      await page.goto(gameUrl, {
        waitUntil: 'networkidle2',
        timeout: config.puppeteer.timeout,
      });

      const gameSession = await prisma.gameSession.create({
        data: {
          playerId,
          gameId,
          sessionId,
          startTime,
        },
      });

      const sessionData = {
        sessionId: gameSession.id,
        url: gameUrl,
        page,
      };

      return {
        success: true,
        sessionId: gameSession.id,
        message: 'Game session tracking started',
        data: sessionData,
      };
    } catch (error) {
      console.error('Error tracking game session:', error);
      if (page) await page.close();
      return {
        success: false,
        message: 'Failed to track game session',
        error: error.message,
      };
    }
  }

  async captureGameResult(sessionId, page) {
    try {
      const screenshotPath = `./uploads/screenshots/session_${sessionId}_${Date.now()}.png`;
      await page.screenshot({ path: screenshotPath, fullPage: true });

      const gameData = await page.evaluate(() => {
        const data = {
          title: document.title,
          url: window.location.href,
          timestamp: new Date().toISOString(),
        };

        const winElements = document.querySelectorAll('[class*="win"], [id*="win"], [class*="victory"]');
        const lossElements = document.querySelectorAll('[class*="loss"], [class*="lose"], [class*="defeat"]');
        
        if (winElements.length > 0) {
          data.result = 'WIN';
        } else if (lossElements.length > 0) {
          data.result = 'LOSS';
        }

        const amountElements = document.querySelectorAll('[class*="amount"], [class*="balance"], [class*="prize"]');
        if (amountElements.length > 0) {
          data.amounts = Array.from(amountElements).map(el => el.textContent.trim());
        }

        return data;
      });

      return {
        success: true,
        screenshotPath,
        gameData,
      };
    } catch (error) {
      console.error('Error capturing game result:', error);
      return {
        success: false,
        error: error.message,
      };
    }
  }

  async endGameSession(sessionId, result, betAmount, winAmount, lossAmount) {
    try {
      const endTime = new Date();
      
      const updatedSession = await prisma.gameSession.update({
        where: { id: sessionId },
        data: {
          endTime,
          result,
          betAmount,
          winAmount,
          lossAmount,
          isVerified: true,
          verifiedAt: endTime,
        },
      });

      await prisma.player.update({
        where: { id: updatedSession.playerId },
        data: {
          totalGamesPlayed: { increment: 1 },
          ...(result === 'WIN' && { totalWins: { increment: 1 } }),
          ...(result === 'LOSS' && { totalLosses: { increment: 1 } }),
        },
      });

      return {
        success: true,
        message: 'Game session ended successfully',
        data: updatedSession,
      };
    } catch (error) {
      console.error('Error ending game session:', error);
      return {
        success: false,
        message: 'Failed to end game session',
        error: error.message,
      };
    }
  }

  async verifyPlayerGameHistory(playerId, gameId, startDate, endDate) {
    try {
      const sessions = await prisma.gameSession.findMany({
        where: {
          playerId,
          gameId,
          startTime: {
            gte: startDate,
            lte: endDate,
          },
        },
        include: {
          game: {
            select: {
              name: true,
              category: true,
            },
          },
        },
        orderBy: {
          startTime: 'desc',
        },
      });

      const summary = {
        totalGames: sessions.length,
        totalWins: sessions.filter(s => s.result === 'WIN').length,
        totalLosses: sessions.filter(s => s.result === 'LOSS').length,
        totalBetAmount: sessions.reduce((sum, s) => sum + (parseFloat(s.betAmount) || 0), 0),
        totalWinAmount: sessions.reduce((sum, s) => sum + (parseFloat(s.winAmount) || 0), 0),
        totalLossAmount: sessions.reduce((sum, s) => sum + (parseFloat(s.lossAmount) || 0), 0),
      };

      return {
        success: true,
        data: {
          sessions,
          summary,
        },
      };
    } catch (error) {
      console.error('Error verifying player game history:', error);
      return {
        success: false,
        message: 'Failed to verify player game history',
        error: error.message,
      };
    }
  }

  async monitorGameAPI(gameUrl, selectors = {}) {
    let page = null;
    try {
      const browser = await this.initBrowser();
      page = await browser.newPage();

      await page.setRequestInterception(true);
      const apiCalls = [];

      page.on('request', (request) => {
        if (request.resourceType() === 'xhr' || request.resourceType() === 'fetch') {
          apiCalls.push({
            url: request.url(),
            method: request.method(),
            headers: request.headers(),
            postData: request.postData(),
          });
        }
        request.continue();
      });

      page.on('response', async (response) => {
        if (response.request().resourceType() === 'xhr' || response.request().resourceType() === 'fetch') {
          try {
            const data = await response.json();
            apiCalls.push({
              url: response.url(),
              status: response.status(),
              data,
            });
          } catch (e) {
            // Not JSON response
          }
        }
      });

      await page.goto(gameUrl, {
        waitUntil: 'networkidle2',
        timeout: config.puppeteer.timeout,
      });

      await page.waitForTimeout(5000);

      await page.close();

      return {
        success: true,
        apiCalls,
        message: 'Game API monitoring completed',
      };
    } catch (error) {
      console.error('Error monitoring game API:', error);
      if (page) await page.close();
      return {
        success: false,
        message: 'Failed to monitor game API',
        error: error.message,
      };
    }
  }
}

export default new PuppeteerService();
