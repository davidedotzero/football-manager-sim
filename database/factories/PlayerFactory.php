<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Player>
 */
class PlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // ข้อมูลพื้นฐาน (อาจมี team_id หรืออื่นๆ ขึ้นอยู่กับโครงสร้างของคุณ)
        $positions = ['QB', 'WR', 'RB', 'TE', 'C', 'G', 'T', 'DE', 'DT', 'LB', 'CB', 'S', 'K', 'P'];

        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'position' => $this->faker->randomElement($positions),
            'jersey_number' => $this->faker->numberBetween(1, 99),

            // ---- Group 1: Physical Attributes ----
            'overall' => $this->faker->numberBetween(65, 99), // Overall ควรมีค่าเริ่มต้นสูงหน่อย
            'age' => $this->faker->numberBetween(21, 38),
            'speed' => $this->faker->numberBetween(50, 99),
            'strength' => $this->faker->numberBetween(40, 99),
            'agility' => $this->faker->numberBetween(50, 99),
            'stamina' => $this->faker->numberBetween(60, 99),
            'injury_resistance' => $this->faker->numberBetween(70, 99),

            // ---- Group 2: Mental Attributes ----
            'discipline' => $this->faker->numberBetween(40, 99),
            'awareness' => $this->faker->numberBetween(50, 99),

            // ---- Group 3: Offensive Skills ----
            'throwing_power' => $this->faker->numberBetween(30, 99),
            'throwing_accuracy' => $this->faker->numberBetween(30, 99),
            'carrying' => $this->faker->numberBetween(40, 99),
            'catching' => $this->faker->numberBetween(40, 99),
            'route_running' => $this->faker->numberBetween(30, 99),
            'run_block' => $this->faker->numberBetween(30, 85),
            'pass_block' => $this->faker->numberBetween(30, 85),

            // ---- Group 4: Defensive Skills ----
            'tackling' => $this->faker->numberBetween(30, 99),
            'man_coverage' => $this->faker->numberBetween(30, 99),
            'zone_coverage' => $this->faker->numberBetween(30, 99),
            'pass_rush' => $this->faker->numberBetween(30, 99),
            'block_shedding' => $this->faker->numberBetween(30, 99),

            // ---- Group 5: Special Teams Skills ----
            'kick_power' => $this->faker->numberBetween(20, 99),
            'kick_accuracy' => $this->faker->numberBetween(20, 99),
            'punt_power' => $this->faker->numberBetween(20, 99),
            'punt_accuracy' => $this->faker->numberBetween(20, 99),
            'kick_return' => $this->faker->numberBetween(30, 99),
        ];
    }
}