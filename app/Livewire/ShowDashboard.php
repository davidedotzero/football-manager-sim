<?php

namespace App\Livewire;

use App\Models\Team;
use Illuminate\Support\Collection;
use Livewire\Component;

class ShowDashboard extends Component
{
    // ประกาศ public property เพื่อให้ view นำไปใช้ได้
    public ?Team $team;
    public Collection $players;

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

    public function render()
    {
        return view('livewire.show-dashboard');
    }
}