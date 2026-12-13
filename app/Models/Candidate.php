<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidate extends Model
{
    protected $fillable = [
        'room_id',
        'candidate_number',
        'chairman',
        'vice_chairman',
        'faculty',
        'tagline',
        'photo',
        'vision',
        'missions',
        'votes_count',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
