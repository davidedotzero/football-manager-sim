<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('players', function (Blueprint $table) {
            // หน้าที่เดียวของไฟล์นี้: ลบคอลัมน์เก่า
            $table->dropColumn(['strength', 'speed']);
        });
    }

    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            // สำหรับ rollback: เพิ่มคอลัมน์เก่ากลับเข้ามา
            $table->integer('strength')->default(50);
            $table->integer('speed')->default(50);
        });
    }
};