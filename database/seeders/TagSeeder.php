<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tag::create(['name' => 'biologie']);
        Tag::create(['name' => 'math']);
        Tag::create(['name' => 'histoire']);
        Tag::create(['name' => 'physique']);
    }
}
