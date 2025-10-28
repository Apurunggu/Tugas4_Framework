<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('authors')->insert([
            ['name' => 'Tere Liye', 'nationality' => 'Indonesia'],
            ['name' => 'Andrea Hirata', 'nationality' => 'Indonesia'],
            ['name' => 'J.K. Rowling', 'nationality' => 'UK'],
            ['name' => 'George Orwell', 'nationality' => 'UK'],
            ['name' => 'Ernest Hemingway', 'nationality' => 'USA'],
        ]);
    }
}
