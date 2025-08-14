<?php

namespace App\Services;

use App\Game\GameState;
use App\Models\Team;

class GameSimulationService
{
    /**
     * 1. ใช้ Dependency Injection เพื่อฉีด PlayResolverService เข้ามา
     */
    public function __construct(protected PlayResolverService $playResolver)
    {
    }

    public function simulate(Team $teamA, Team $teamB): array
    {
        // 2. สร้างสภาวะเริ่มต้นของเกม
        $gameState = new GameState(homeTeam: $teamA, awayTeam: $teamB);
        $playLog = [];
        $score = [$teamA->id => 0, $teamB->id => 0];

        // 3. เริ่ม Game Loop หลัก
        while ($gameState->quarter <= 4 && $gameState->gameClock > 0) {
            // ในตอนนี้เราจะสมมติแผนการเล่นไปก่อน
            $offensePlay = 'Outside Run';
            $defensePlay = '4-3 Cover 2';

            // 4. เรียกใช้ Play Resolver เพื่อคำนวณผลของ Play นี้
            $playResult = $this->playResolver->resolvePlay($gameState, $offensePlay, $defensePlay);

            // 5. บันทึก Log การเล่น
            $logEntry = "Q{$gameState->quarter} | Down {$gameState->down} & {$gameState->distance} | Ball on {$gameState->ballOn} | {$playResult['summary_text']}";
            // สร้าง key สำหรับควอเตอร์ปัจจุบัน
            $currentQuarterKey = "Q{$gameState->quarter}";

            // ถ้ายังไม่มี key นี้ใน log ให้สร้างเป็น array ว่างๆ ก่อน
            if (!isset($playLog[$currentQuarterKey])) {
                $playLog[$currentQuarterKey] = [];
            }

            // เพิ่ม log เข้าไปใน array ของควอเตอร์ที่ถูกต้อง
            $playLog[$currentQuarterKey][] = $playResult['summary_text']; // เราจะเก็บแค่ summary text ก็พอ

            // 6. อัปเดต GameState ด้วยผลลัพธ์ที่ได้
            $gameState->advancePlay($playResult);
        }

        // 7. สรุปผลการแข่งขัน (ในตอนนี้ยังเป็นค่าสมมติ)
        // ในอนาคต เราจะต้องอัปเดต score ภายใน Loop
        $winner = $score[$teamA->id] >= $score[$teamB->id] ? $teamA : $teamB;

        return [
            'final_score' => "{$score[$teamA->id]} - {$score[$teamB->id]}",
            'winner' => $winner,
            'play_log' => $playLog,
        ];
    }
}