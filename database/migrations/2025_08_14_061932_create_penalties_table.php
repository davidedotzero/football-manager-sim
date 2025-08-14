<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penalties', function (Blueprint $table) {
            $table->string('foul_code', 10)->primary();
            $table->string('foul_name');
            $table->tinyInteger('penalty_yards')->nullable();
            $table->boolean('is_automatic_first_down')->default(false);
            $table->boolean('is_loss_of_down')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penalties');
    }
};