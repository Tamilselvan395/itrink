<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class LaunchSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static string|UnitEnum|null $navigationGroup = 'Store Settings';

    protected static ?string $navigationLabel = 'Launch Countdown';

    protected static ?string $title = 'Launch Countdown Settings';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.launch-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $setting = SiteSetting::current();

        $this->form->fill([
            'launch_mode_enabled' => $setting->launch_mode_enabled,
            'launch_at' => $setting->launch_at?->format('Y-m-d H:i:s') ?? '2027-01-01 00:00:00',
            'launch_title' => $setting->launch_title,
            'launch_subtitle' => $setting->launch_subtitle,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Store Launch Gate (Coming Soon Timer)')
                    ->description('When enabled, visitors see the countdown page until the scheduled Launch Date & Time, then the store opens automatically at 00:00.')
                    ->schema([
                        Toggle::make('launch_mode_enabled')
                            ->label('Launch Countdown Mode (ON / OFF)')
                            ->helperText('Turn OFF at any time to open the live store immediately.')
                            ->onColor('success')
                            ->offColor('danger')
                            ->inline(false),
                        DateTimePicker::make('launch_at')
                            ->label('Automatic Open Date & Time')
                            ->helperText('The site will open automatically when this date and time is reached (e.g., 2027-01-01 00:00:00).')
                            ->required()
                            ->seconds(false),
                        TextInput::make('launch_title')
                            ->label('Countdown Headline')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('launch_subtitle')
                            ->label('Countdown Subtitle')
                            ->rows(3),
                    ])
                    ->columns(1),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $setting = SiteSetting::current();
        $setting->update([
            'launch_mode_enabled' => (bool) ($state['launch_mode_enabled'] ?? false),
            'launch_at' => $state['launch_at'] ?? '2027-01-01 00:00:00',
            'launch_title' => trim((string) ($state['launch_title'] ?? 'Something Wholesome Is Sprouting')),
            'launch_subtitle' => $state['launch_subtitle'] ?? null,
        ]);

        Notification::make()
            ->title($setting->launch_mode_enabled ? 'Launch Countdown is ON' : 'Launch Countdown is OFF — Site is Live')
            ->success()
            ->send();
    }
}
