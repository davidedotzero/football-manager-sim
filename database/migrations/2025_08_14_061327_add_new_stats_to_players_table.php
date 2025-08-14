<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('players', function (Blueprint $table) {
            // เราจะใช้ tinyInteger (0-255) ซึ่งเหมาะกับค่าพลัง 0-100 และ unsigned เพื่อไม่ให้ติดลบ
            $table->tinyInteger('jersey_number')->unsigned()->default(0)->after('position');

            // ---- Group 1: Physical Attributes ----
            $table->tinyInteger('overall')->unsigned()->default(0)->after('jersey_number');
            $table->tinyInteger('age')->unsigned()->nullable(); // อายุอาจไม่มีข้อมูลได้
            $table->tinyInteger('speed')->unsigned()->default(0);
            $table->tinyInteger('strength')->unsigned()->default(0);
            $table->tinyInteger('agility')->unsigned()->default(0);
            $table->tinyInteger('stamina')->unsigned()->default(0);
            $table->tinyInteger('injury_resistance')->unsigned()->default(0);

            // ---- Group 2: Mental Attributes ----
            $table->tinyInteger('discipline')->unsigned()->default(0)->after('injury_resistance');
            $table->tinyInteger('awareness')->unsigned()->default(0);

            // ---- Group 3: Offensive Skills ----
            $table->tinyInteger('throwing_power')->unsigned()->default(0)->after('awareness');
            $table->tinyInteger('throwing_accuracy')->unsigned()->default(0);
            $table->tinyInteger('carrying')->unsigned()->default(0);
            $table->tinyInteger('catching')->unsigned()->default(0);
            $table->tinyInteger('route_running')->unsigned()->default(0);
            $table->tinyInteger('run_block')->unsigned()->default(0);
            $table->tinyInteger('pass_block')->unsigned()->default(0);

            // ---- Group 4: Defensive Skills ----
            $table->tinyInteger('tackling')->unsigned()->default(0)->after('pass_block');
            $table->tinyInteger('man_coverage')->unsigned()->default(0);
            $table->tinyInteger('zone_coverage')->unsigned()->default(0);
            $table->tinyInteger('pass_rush')->unsigned()->default(0);
            $table->tinyInteger('block_shedding')->unsigned()->default(0);

            // ---- Group 5: Special Teams Skills ----
            $table->tinyInteger('kick_power')->unsigned()->default(0)->after('block_shedding');
            $table->tinyInteger('kick_accuracy')->unsigned()->default(0);
            $table->tinyInteger('punt_power')->unsigned()->default(0);
            $table->tinyInteger('punt_accuracy')->unsigned()->default(0);
            $table->tinyInteger('kick_return')->unsigned()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            // คำสั่งสำหรับ rollback โดยการลบคอลัมน์ที่เพิ่มเข้าไปทั้งหมด
            $table->dropColumn([
                // Group 1
                'overall', 'age', 'speed', 'strength', 'agility', 'stamina', 'injury_resistance',
                // Group 2
                'discipline', 'awareness',
                // Group 3
                'throwing_power', 'throwing_accuracy', 'carrying', 'catching', 'route_running', 'run_block', 'pass_block',
                // Group 4
                'tackling', 'man_coverage', 'zone_coverage', 'pass_rush', 'block_shedding',
                // Group 5
                'kick_power', 'kick_accuracy', 'punt_power', 'punt_accuracy', 'kick_return'
            ]);
        });
    }
};