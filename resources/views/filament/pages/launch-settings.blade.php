<x-filament-panels::page>
    @php
        $setting = \App\Models\SiteSetting::current();
        $isCountdownActive = $setting->shouldShowCountdown();
    @endphp

    <div class="space-y-6">
        <div style="border-radius: 12px; padding: 14px 18px; border: 1px solid {{ $isCountdownActive ? 'rgba(245, 158, 11, 0.35)' : 'rgba(34, 197, 94, 0.35)' }}; background: {{ $isCountdownActive ? 'rgba(245, 158, 11, 0.10)' : 'rgba(34, 197, 94, 0.10)' }}; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
            <div>
                <div style="font-size: 14px; font-weight: 700; color: {{ $isCountdownActive ? '#fbbf24' : '#4ade80' }};">
                    {{ $isCountdownActive ? 'Countdown Active — Store Opens Automatically at ' . ($setting->launch_at?->format('j M Y, g:i A') ?? 'Launch Time') : 'Store is Currently Live & Open to Visitors' }}
                </div>
                <div style="font-size: 12px; color: #a1a1aa; margin-top: 2px;">
                    Toggle the switch below and click Save Changes to turn the launch countdown ON or OFF.
                </div>
            </div>
        </div>

        <form wire:submit="save" class="space-y-6">
            {{ $this->form }}

            <div class="flex justify-start">
                <x-filament::button type="submit" size="lg">
                    Save Launch Settings
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
