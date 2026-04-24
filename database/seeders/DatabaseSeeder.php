<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Run in order: Categories -> Books -> Users -> Transactions
     */
    public function run(): void
    {
        $this->command->info('Seeding database...');

        // Seed categories first
        $this->call([
            CategorySeeder::class,
        ]);
        $this->command->info('Categories seeded successfully!');

        // Seed books (depends on categories)
        $this->call([
            BookSeeder::class,
        ]);
        $this->command->info('Books seeded successfully!');

        // Seed users (admin and members)
        $this->call([
            UserSeeder::class,
        ]);
        $this->command->info('Users seeded successfully!');

        // Seed transactions (depends on users and books)
        $this->call([
            TransactionSeeder::class,
        ]);
        $this->command->info('Transactions seeded successfully!');

        $this->command->info('Database seeding completed!');
    }
}

