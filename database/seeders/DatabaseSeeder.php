<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    $faker = Faker::create();

    // USERS
    for ($i = 1; $i <= 50; $i++) {
        DB::table('users')->insert([
            'npm' => (int) ('5520122' . str_pad($i, 3, '0', STR_PAD_LEFT)),
            'username' => $faker->userName,
            'first_name' => $faker->firstName,
            'last_name' => $faker->lastName,
            'email' => $faker->unique()->safeEmail,
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // CATEGORIES
    for ($i = 1; $i <= 10; $i++) {
        DB::table('categories')->insert([
            'category' => $faker->word
        ]);
    }

    // BOOKSHELFS
    for ($i = 1; $i <= 10; $i++) {
        DB::table('bookshelfs')->insert([
            'code' => 'BS' . $i,
            'name' => 'Rak ' . $i
        ]);
    }

    // BOOKS
    for ($i = 1; $i <= 50; $i++) {
        DB::table('books')->insert([
            'title' => $faker->sentence(3),
            'author' => $faker->name,
            'year' => rand(2000, 2024),
            'publisher' => $faker->company,
            'city' => $faker->city,
            'bookshelf_id' => rand(1, 10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // LOANS
    for ($i = 1; $i <= 50; $i++) {
        DB::table('loans')->insert([
            'user_npm' => DB::table('users')->inRandomOrder()->first()->npm,
            'loan_at' => now(),
            'return_at' => now()->addDays(7),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // LOAN DETAIL
    for ($i = 1; $i <= 50; $i++) {
        DB::table('loan_details')->insert([
            'loan_id' => rand(1, 50),
            'book_id' => rand(1, 50),
            'is_return' => rand(0,1),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // RETURNS
    for ($i = 1; $i <= 50; $i++) {
        DB::table('returns')->insert([
            'loan_detail_id' => rand(1, 50),
            'charge' => rand(0,1),
            'amount' => rand(0, 50000),
        ]);
    }
}
}
