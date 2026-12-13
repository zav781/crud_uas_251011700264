<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    User::updateOrCreate(
        ['username' => 'admin'],
        [
            'name' => 'Muhammad Zhafkaviandra Bastyan',
            'email' => 'admin@unpam.ac.id',
            'password' => bcrypt('admin123'),
        ]
    );
}

}
