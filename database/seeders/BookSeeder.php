<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            ['title' => 'Harry Potter', 'year' => 1997, 'author_id' => 3],
            ['title' => 'Animal Farm', 'year' => 1945, 'author_id' => 4],
            ['title' => 'Laskar Pelangi', 'year' => 2005, 'author_id' => 2],
            ['title' => 'Rembulan Tenggelam di Wajahmu', 'year' => 2009, 'author_id' => 1],
            ['title' => 'The Old Man and The Sea', 'year' => 1952, 'author_id' => 5],
        ]);
    }
}
