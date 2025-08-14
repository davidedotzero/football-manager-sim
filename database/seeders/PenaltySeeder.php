<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenaltySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('penalties')->insert([
            ['foul_code' => 'FS', 'foul_name' => 'False Start', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'DOG', 'foul_name' => 'Delay of Game', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'OFF', 'foul_name' => 'Defensive Offside', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'ENC', 'foul_name' => 'Encroachment', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'NZI', 'foul_name' => 'Neutral Zone Infraction', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'IFP', 'foul_name' => 'Illegal Formation', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'ILM', 'foul_name' => 'Illegal Motion', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'ILS', 'foul_name' => 'Illegal Shift', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'DH', 'foul_name' => 'Defensive Holding', 'penalty_yards' => 5, 'is_automatic_first_down' => true, 'is_loss_of_down' => false],
            ['foul_code' => 'RITK', 'foul_name' => 'Running into the Kicker', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'TMM', 'foul_name' => 'Too Many Men on the Field', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'OH', 'foul_name' => 'Offensive Holding', 'penalty_yards' => 10, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'OPI', 'foul_name' => 'Offensive Pass Interference', 'penalty_yards' => 10, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'IBB', 'foul_name' => 'Illegal Block in the Back', 'penalty_yards' => 10, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'TRP', 'foul_name' => 'Tripping', 'penalty_yards' => 10, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'RTP', 'foul_name' => 'Roughing the Passer', 'penalty_yards' => 15, 'is_automatic_first_down' => true, 'is_loss_of_down' => false],
            ['foul_code' => 'RTK', 'foul_name' => 'Roughing the Kicker', 'penalty_yards' => 15, 'is_automatic_first_down' => true, 'is_loss_of_down' => false],
            ['foul_code' => 'FM', 'foul_name' => 'Facemask (Personal Foul)', 'penalty_yards' => 15, 'is_automatic_first_down' => true, 'is_loss_of_down' => false],
            ['foul_code' => 'HC', 'foul_name' => 'Horse Collar Tackle', 'penalty_yards' => 15, 'is_automatic_first_down' => true, 'is_loss_of_down' => false],
            ['foul_code' => 'UNR', 'foul_name' => 'Unnecessary Roughness', 'penalty_yards' => 15, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'UNS', 'foul_name' => 'Unsportsmanlike Conduct', 'penalty_yards' => 15, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'CLP', 'foul_name' => 'Clipping', 'penalty_yards' => 15, 'is_automatic_first_down' => false, 'is_loss_of_down' => false],
            ['foul_code' => 'IG', 'foul_name' => 'Intentional Grounding', 'penalty_yards' => 10, 'is_automatic_first_down' => false, 'is_loss_of_down' => true],
            // ❗ หมายเหตุ: แก้ไข Foul_Code จาก IFP เป็น IFWD เพื่อไม่ให้ซ้ำกัน
            ['foul_code' => 'IFWD', 'foul_name' => 'Illegal Forward Pass', 'penalty_yards' => 5, 'is_automatic_first_down' => false, 'is_loss_of_down' => true],
            // ❗ หมายเหตุ: Spot Foul จะมีค่า penalty_yards เป็น null
            ['foul_code' => 'DPI', 'foul_name' => 'Defensive Pass Interference', 'penalty_yards' => null, 'is_automatic_first_down' => true, 'is_loss_of_down' => false],
        ]);
    }
}