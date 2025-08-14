<?php

namespace App\Livewire;

use App\Models\Team;
use App\Services\GameSimulationService;
use Illuminate\Support\Collection;
use Livewire\Component;

class ShowDashboard extends Component
{
    // ประกาศ public property เพื่อให้ view นำไปใช้ได้
    public ?Team $team;
    public Collection $players;
    public ?array $gameResult = null;

    /**
     * เมธอด mount() จะทำงานแค่ครั้งเดียวตอน component ถูกโหลดขึ้นมา
     */
    public function mount(): void
    {
        // ดึงข้อมูลทีมของผู้ใช้ที่ล็อกอินอยู่
        $this->team = auth()->user()->team;

        // ถ้าผู้ใช้มีทีม ให้ดึงข้อมูลผู้เล่นมาด้วย
        // ถ้าไม่มี ให้ players เป็น collection ว่างๆ
        $this->players = $this->team ? $this->team->players : collect();
    }

    public function playGame(GameSimulationService $simulationService): void
    {
        $this->reset('gameResult');
        $opponent = Team::where('id', '!=', $this->team->id)->inRandomOrder()->first();
        if ($opponent) {
            // เรียกใช้ service เพื่อจำลองเกมระหว่างทีมของผู้ใช้และทีมฝ่ายตรงข้าม
            $this->gameResult = $simulationService->simulate($this->team, $opponent);
        } else {
            // ถ้าไม่มีทีมฝ่ายตรงข้าม ให้แสดงข้อความแจ้งเตือน
            session()->flash('error', 'ไม่มีทีมฝ่ายตรงข้ามให้เล่น');
        }
    }

    public function render()
    {
        return view('livewire.show-dashboard');
    }
}