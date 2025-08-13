<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class GameDataSeeder extends Seeder
{
    public function run(): void
    {
        // สร้าง 5 Users, แต่ละ User มี 1 Team, และแต่ละ Team มี 25 Players
        User::factory(5)
            ->has(Team::factory()->has(Player::factory()->count(25)))
            ->create();
    }
}