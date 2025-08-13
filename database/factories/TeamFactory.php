<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            // สร้าง User ใหม่สำหรับทุกๆ ทีมโดยอัตโนมัติ
            'user_id' => User::factory(),
            // สร้างชื่อทีมแบบเท่ๆ
            'name' => $this->faker->city . ' ' . $this->faker->randomElement(['Titans', 'Eagles', 'Stallions', 'Vipers']),
            'city' => $this->faker->city,
        ];
    }
}