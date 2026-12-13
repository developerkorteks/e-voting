<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Token extends Model
{
    protected $fillable = [
        'room_id',
        'key',
        'label',
        'status',
        'used_at',
        'receipt_hash',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
