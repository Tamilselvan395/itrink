<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class SiteSetting extends Model
{
    protected $fillable = [
        'launch_mode_enabled',
        'launch_at',
        'launch_title',
        'launch_subtitle',
    ];

    protected function casts(): array
    {
        return [
            'launch_mode_enabled' => 'boolean',
            'launch_at' => 'datetime',
        ];
    }

    /**
     * Fetch the singleton site settings row (creating defaults if missing).
     */
    public static function current(): self
    {
        $setting = static::query()->first();

        if ($setting !== null) {
            return $setting;
        }

        return static::create([
            'launch_mode_enabled' => false,
            'launch_at' => Carbon::create(2027, 1, 1, 0, 0, 0),
            'launch_title' => 'Something Wholesome Is Sprouting',
            'launch_subtitle' => 'Our traditional 18-grain sprouted Health Mix store officially opens on January 1, 2027 at 12:00 AM.',
        ]);
    }

    /**
     * Determine whether the storefront should currently display the countdown page.
     */
    public function shouldShowCountdown(): bool
    {
        if (! $this->launch_mode_enabled) {
            return false;
        }

        if ($this->launch_at === null) {
            return true;
        }

        return now()->lt($this->launch_at);
    }
}
