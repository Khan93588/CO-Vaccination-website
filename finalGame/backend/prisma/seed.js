import { PrismaClient } from '@prisma/client';
import bcrypt from 'bcryptjs';

const prisma = new PrismaClient();

async function main() {
  console.log('🌱 Starting database seeding...');

  const hashedPassword = await bcrypt.hash('admin123', 10);

  const superAdmin = await prisma.user.upsert({
    where: { username: 'superadmin' },
    update: {},
    create: {
      username: 'superadmin',
      email: 'superadmin@gaming.com',
      password: hashedPassword,
      fullName: 'Super Administrator',
      role: 'SUPER_ADMIN',
    },
  });

  console.log('✅ Super Admin created:', {
    username: superAdmin.username,
    email: superAdmin.email,
    role: superAdmin.role,
  });

  const developer = await prisma.user.upsert({
    where: { username: 'developer' },
    update: {},
    create: {
      username: 'developer',
      email: 'developer@gaming.com',
      password: hashedPassword,
      fullName: 'Game Developer',
      role: 'DEVELOPER',
      createdById: superAdmin.id,
    },
  });

  console.log('✅ Developer created:', {
    username: developer.username,
    email: developer.email,
    role: developer.role,
  });

  const sampleGames = [
    {
      name: 'Poker Master',
      category: 'Card Games',
      gameUrl: 'https://example.com/poker',
      imageUrl: 'https://example.com/images/poker.jpg',
      description: 'Classic poker game with multiplayer support',
    },
    {
      name: 'Slot Machine Deluxe',
      category: 'Slots',
      gameUrl: 'https://example.com/slots',
      imageUrl: 'https://example.com/images/slots.jpg',
      description: 'Exciting slot machine with big jackpots',
    },
    {
      name: 'Roulette Royale',
      category: 'Table Games',
      gameUrl: 'https://example.com/roulette',
      imageUrl: 'https://example.com/images/roulette.jpg',
      description: 'European and American roulette variants',
    },
  ];

  for (const gameData of sampleGames) {
    const game = await prisma.game.upsert({
      where: { name: gameData.name },
      update: {},
      create: gameData,
    });

    await prisma.gameEditLog.create({
      data: {
        gameId: game.id,
        editedBy: developer.id,
        fieldChanged: 'CREATED',
        newValue: 'Game created during seeding',
      },
    });

    console.log('✅ Game created:', game.name);
  }

  console.log('\n🎉 Database seeding completed successfully!');
  console.log('\n📝 Default Credentials:');
  console.log('   Super Admin:');
  console.log('   - Username: superadmin');
  console.log('   - Password: admin123');
  console.log('\n   Developer:');
  console.log('   - Username: developer');
  console.log('   - Password: admin123');
}

main()
  .catch((e) => {
    console.error('❌ Error during seeding:', e);
    process.exit(1);
  })
  .finally(async () => {
    await prisma.$disconnect();
  });
