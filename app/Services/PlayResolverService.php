<?php

namespace App\Services;

use App\Game\GameState;

class PlayResolverService
{
    /**
     * คำนวณผลลัพธ์ของ 1 Play ตามสภาวะเกมและแผนการเล่น
     */
    public function resolvePlay(GameState $state, string $offensePlay, string $defensePlay): array
    {
        // ในตอนนี้ เราจะจำลองแค่แผน 'Outside Run' เพื่อให้เห็นภาพ

        // 1. ดึงผู้เล่นและค่าพลังที่เกี่ยวข้อง
        $offenseTeam = $state->possession;
        $defenseTeam = ($state->homeTeam->id === $offenseTeam->id) ? $state->awayTeam : $state->homeTeam;

        // ค่าพลังทีมบุก: หาจาก RB (สมมติ)
        $rbAssignment = $offenseTeam->offenseSquad()->where('position', 'RB')->where('depth', 1)->first();
        $runningBack = $rbAssignment?->player;
        // คำนวณค่าพลังเฉลี่ยของ RB จาก carrying และ speed
        $avgOffenseStat = ($runningBack->carrying + $runningBack->speed) / 2;

        // ค่าพลังทีมรับ: หาจากค่า tackling เฉลี่ยของทุกคนในทีมรับ
        $avgDefenseStat = $defenseTeam->players->avg('tackling');

        // 2. คำนวณผลลัพธ์ตามตรรกะใน Google Sheet
        $statDifference = $avgOffenseStat - $avgDefenseStat;
        $randomRoll = rand(-10, 10);
        $baseResult = $statDifference + $randomRoll;

        // 3. แปลงผลลัพธ์เป็นระยะและเหตุการณ์
        $yardsGained = 0;
        $summaryText = '';

        if ($baseResult > 15) { // บุกสำเร็จมาก
            $yardsGained = rand(10, 25);
            $summaryText = "{$runningBack->last_name} breaks free for a huge gain of {$yardsGained} yards!";
        } elseif ($baseResult > 0) { // บุกสำเร็จ
            $yardsGained = rand(1, 9);
            $summaryText = "{$runningBack->last_name} finds a hole and gains {$yardsGained} yards.";
        } else { // บุกไม่สำเร็จ
            $yardsGained = rand(-2, 0);
            $summaryText = "The defense swarms {$runningBack->last_name}! " . ($yardsGained < 0 ? 'Loss of ' . abs($yardsGained) . ' yards.' : 'No gain.');
        }

        $timeElapsed = rand(5, 45); // สุ่มเวลาที่ใช้ใน Play นี้

        // 4. คืนค่าผลลัพธ์ในรูปแบบ Array ที่มีโครงสร้างชัดเจน
        return [
            'yards_gained' => $yardsGained,
            'time_elapsed' => $timeElapsed,
            'turnover' => $yardsGained <= -5, // Logic Turnover แบบง่ายๆ ไปก่อน
            'summary_text' => $summaryText,
        ];
    }
}