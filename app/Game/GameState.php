<?php

namespace App\Game;

use App\Models\Team;

class GameState
{
    /**
     * สร้าง instance ของสภาวะเกม
     *
     * @param Team $homeTeam The home team object.
     * @param Team $awayTeam The away team object.
     * @param Team|null $possession The team currently on offense.
     * @param int $quarter The current quarter (1-4).
     * @param int $down The current down (1-4).
     * @param int $distance The yards to go for a first down.
     * @param int $ballOn The yard line the ball is on.
     * @param int $gameClock The number of seconds remaining in the quarter.
     */
    public function __construct(
        public Team $homeTeam,
        public Team $awayTeam,
        public ?Team $possession = null,
        public int $quarter = 1,
        public int $down = 1,
        public int $distance = 10,
        public int $ballOn = 25, // เริ่มต้นที่เส้น 25 หลา
        public int $gameClock = 900, // 15 นาที * 60 วินาที
    ) {
        // ถ้าไม่ได้ระบุว่าใครครองบอล ให้ทีมเหย้าเริ่มบุกก่อน
        $this->possession = $this->possession ?? $this->homeTeam;
    }

    // ในอนาคต เราสามารถเพิ่มเมธอดช่วยเหลือได้ที่นี่
    // เช่น public function advanceToNextQuarter() { ... }
    /**
     * อัปเดตสภาวะของเกมตามผลลัพธ์ของ Play ที่เพิ่งเกิดขึ้น
     */
    public function advancePlay(array $playResult): void
    {
        // 1. อัปเดตตำแหน่งลูกและระยะที่ต้องทำ
        $this->ballOn += $playResult['yards_gained'];
        $this->distance -= $playResult['yards_gained'];

        // 2. ตรวจสอบว่าได้ First Down หรือไม่
        if ($this->distance <= 0) {
            $this->down = 1;
            $this->distance = 10;
        } else {
            $this->down++;
        }

        // 3. จัดการเรื่องการเสียการครองบอล (Turnover)
        // เสียการครองบอลเมื่อเกิด Turnover หรือเล่นครบ 4 down แล้ว
        if ($playResult['turnover'] || $this->down > 4) {
            $this->possession = ($this->possession->id === $this->homeTeam->id)
                ? $this->awayTeam
                : $this->homeTeam;

            $this->down = 1;
            $this->distance = 10;
            // หมายเหตุ: ในเกมจริง ตำแหน่งลูกต้องสลับฝั่ง ในที่นี้เราจะทำให้ง่ายไปก่อน
        }

        // 4. อัปเดตนาฬิกา
        $this->gameClock -= $playResult['time_elapsed'];
    }
}