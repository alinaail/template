<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'icon',
        'color',
        'link_text',
        'link_url',
        'is_active',
        'announcement_date',
    ];

    protected $casts = [
        'announcement_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active announcements
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get announcements ordered by date (newest first)
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('announcement_date', 'desc');
    }
}
