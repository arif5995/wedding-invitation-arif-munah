<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'wedding_id',
        'type',
        'title',
        'event_date',
        'start_time',
        'end_time',
        'venue',
        'address',
        'maps_url',
        'sort_order',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function wedding(): BelongsTo
    {
        return $this->belongsTo(Wedding::class);
    }
};