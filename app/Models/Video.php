<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'description',
        'thumbnail_image',
        'video_source',
        'video_url',
        'duration',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getEmbedUrlAttribute(): string
    {
        if ($this->video_source === 'youtube') {
            // Extracts YouTube video ID if full URL provided
            if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/', $this->video_url, $matches)) {
                return 'https://www.youtube-nocookie.com/embed/' . $matches[1] . '?autoplay=1&rel=0';
            }
            return $this->video_url;
        }

        if ($this->video_source === 'vimeo') {
            if (preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|video\/|)(\d+)/', $this->video_url, $matches)) {
                return 'https://player.vimeo.com/video/' . $matches[2] . '?autoplay=1';
            }
            return $this->video_url;
        }

        return asset($this->video_url);
    }
}
