<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerFactory extends Factory
{
    public function definition(): array
    {
        return [
            // กำหนดให้ผู้เล่นสังกัดทีมใดทีมหนึ่ง (จะถูกระบุตอนเรียกใช้)
            'team_id' => Team::factory(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            // สุ่มตำแหน่งผู้เล่น
            'position' => $this->faker->randomElement(['QB', 'WR', 'RB', 'TE', 'DE', 'LB', 'CB', 'S']),
            // สุ่มค่าพลัง
            'strength' => $this->faker->numberBetween(40, 99),
            'speed' => $this->faker->numberBetween(40, 99),
        ];
    }
}