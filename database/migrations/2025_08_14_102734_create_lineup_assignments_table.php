<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lineup_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->foreignId('player_id')->constrained()->onDelete('cascade');
            $table->enum('unit', ['offense', 'defense', 'special_teams']); // ทีมบุก, รับ, หรือพิเศษ
            $table->string('position'); // ตำแหน่งในสนาม เช่น QB, WR, LT, K
            $table->integer('depth')->default(1); // ลำดับผู้เล่น (1=ตัวจริง, 2=ตัวสำรอง)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lineup_assignments');
    }
};