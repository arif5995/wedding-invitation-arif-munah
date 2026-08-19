<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wedding extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'groom_name',
        'bride_name',
        'groom_parents',
        'bride_parents',
        'wedding_date',
        'cover_image',
        'hero_image',
        'description',
        'music_url',
    ];

    protected $casts = [
        'wedding_date' => 'date',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class)->orderBy('sort_order');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class)->orderBy('sort_order');
    }

    public function loveStories(): HasMany
    {
        return $this->hasMany(LoveStory::class)->orderBy('sort_order');
    }

    public function weddingGifts(): HasMany
    {
        return $this->hasMany(WeddingGift::class)->orderBy('sort_order');
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class)->latest();
    }
};