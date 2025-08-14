<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'city',
    ];

    /**
     * Get the user that owns the team.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the players for the team.
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    // ความสัมพันธ์กับ Lineup Assignments ทั้งหมด
    public function lineupAssignments(): HasMany
    {
        return $this->hasMany(LineupAssignment::class);
    }

    // เมธอดช่วยเหลือเพื่อดึงเฉพาะชุดทีมบุก
    public function offenseSquad()
    {
        return $this->lineupAssignments()->where('unit', 'offense')->orderBy('depth');
    }

    // เมธอดช่วยเหลือเพื่อดึงเฉพาะชุดทีมรับ
    public function defenseSquad()
    {
        return $this->lineupAssignments()->where('unit', 'defense')->orderBy('depth');
    }
}