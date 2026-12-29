<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Services\OrderNotificationService;
use BackedEnum;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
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

class GeneralSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Store Settings';

    protected static ?string $navigationLabel = 'General Settings';

    protected static ?string $title = 'General Store Settings';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.general-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'site_name' => Setting::get('site_name', 'Health Mix'),
            'site_logo' => Setting::get('site_logo'),
            'announcement_text' => Setting::get('announcement_text', 'Free Delivery on prepaid orders above ₹499 | Use Code: HEALTH10 for 10% OFF'),
            'fssai_license' => Setting::get('fssai_license', '12423999000123'),
            'gstin' => Setting::get('gstin', ''),
            'pan_number' => Setting::get('pan_number', ''),
            'website_url' => Setting::get('website_url', 'www.itrink.com'),
            'contact_phone' => Setting::get('contact_phone', '+91 98765 43210'),
            'contact_email' => Setting::get('contact_email', 'care@healthmix.com'),
            'whatsapp_number' => Setting::get('whatsapp_number', '+91 98765 43210'),
            'contact_hours' => Setting::get('contact_hours', 'Mon–Sat, 9:00 AM – 6:00 PM IST'),
            'contact_address' => Setting::get('contact_address', 'Plot 42, Organic Agro Valley, Coimbatore, Tamil Nadu, 641001, India'),
            'google_map_url' => Setting::get('google_map_url', ''),
            'google_map_embed_url' => Setting::get('google_map_embed_url', ''),
            'social_instagram' => Setting::get('social_instagram', 'https://instagram.com'),
            'social_facebook' => Setting::get('social_facebook', 'https://facebook.com'),
            'social_youtube' => Setting::get('social_youtube', 'https://youtube.com'),
            'standard_shipping_fee' => Setting::get('standard_shipping_fee', 50.00),
            'free_shipping_threshold' => Setting::get('free_shipping_threshold', 499.00),
            'admin_order_emails' => Setting::get('admin_order_emails', ''),
            'notify_admin_on_new_order' => filter_var(Setting::get('notify_admin_on_new_order', '1'), FILTER_VALIDATE_BOOLEAN),
            'notify_admin_on_status_change' => filter_var(Setting::get('notify_admin_on_status_change', '1'), FILTER_VALIDATE_BOOLEAN),
            'notify_customer_on_new_order' => filter_var(Setting::get('notify_customer_on_new_order', '1'), FILTER_VALIDATE_BOOLEAN),
            'notify_customer_on_status_change' => filter_var(Setting::get('notify_customer_on_status_change', '1'), FILTER_VALIDATE_BOOLEAN),
            'customer_notify_statuses' => app(OrderNotificationService::class)->getConfiguredStatuses('customer_notify_statuses'),
            'admin_notify_statuses' => app(OrderNotificationService::class)->getConfiguredStatuses('admin_notify_statuses'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Brand & Storefront')
                    ->description('Configure your store name, logo, and announcement bar.')
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Store Name')
                            ->required()
                            ->maxLength(120),
                        FileUpload::make('site_logo')
                            ->label('Store Logo')
                            ->helperText('Upload a PNG or SVG logo. Leave empty to use the default logo.')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('brand')
                            ->imagePreviewHeight('80'),
                        TextInput::make('announcement_text')
                            ->label('Top Announcement Bar Text')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('fssai_license')
                            ->label('FSSAI License Number')
                            ->maxLength(80),
                        TextInput::make('gstin')
                            ->label('GSTIN / UIN')
                            ->maxLength(40),
                        TextInput::make('pan_number')
                            ->label("Company's PAN")
                            ->maxLength(30),
                        TextInput::make('website_url')
                            ->label('Website URL')
                            ->maxLength(120),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Contact & Address')
                    ->description('Shown in the website footer, launch page, and Contact Us page.')
                    ->schema([
                        TextInput::make('contact_phone')
                            ->label('Phone Number')
                            ->tel()
                            ->required()
                            ->maxLength(40),
                        TextInput::make('contact_email')
                            ->label('Support Email')
                            ->email()
                            ->required()
                            ->maxLength(120),
                        TextInput::make('whatsapp_number')
                            ->label('WhatsApp Number')
                            ->tel()
                            ->maxLength(40),
                        TextInput::make('contact_hours')
                            ->label('Business Hours')
                            ->maxLength(120),
                        Textarea::make('contact_address')
                            ->label('Store / Facility Address')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Google Map & Location')
                    ->description('Add your Google Maps link and Embed URL to display a map on the Contact Us page.')
                    ->schema([
                        TextInput::make('google_map_url')
                            ->label('Google Maps Share Link')
                            ->url()
                            ->placeholder('https://maps.google.com/?q=Coimbatore'),
                        TextInput::make('google_map_embed_url')
                            ->label('Google Maps Embed URL (iframe src)')
                            ->url()
                            ->placeholder('https://www.google.com/maps/embed?pb=...')
                            ->helperText('In Google Maps click Share → Embed a map → copy only the src="https://..." URL.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Social Media Links')
                    ->description('Shown in the website footer.')
                    ->schema([
                        TextInput::make('social_instagram')
                            ->label('Instagram URL')
                            ->url()
                            ->placeholder('https://instagram.com/yourhandle'),
                        TextInput::make('social_facebook')
                            ->label('Facebook URL')
                            ->url()
                            ->placeholder('https://facebook.com/yourpage'),
                        TextInput::make('social_youtube')
                            ->label('YouTube URL')
                            ->url()
                            ->placeholder('https://youtube.com/@yourchannel'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Shipping & Delivery Charges')
                    ->description('Configure the standard delivery charge and free shipping threshold used at checkout.')
                    ->schema([
                        TextInput::make('standard_shipping_fee')
                            ->label('Standard Delivery Charge')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('₹')
                            ->required()
                            ->helperText('Charged when the order subtotal (after discount) is below the free shipping threshold.'),
                        TextInput::make('free_shipping_threshold')
                            ->label('Free Shipping Minimum Order')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('₹')
                            ->required()
                            ->helperText('Orders equal to or above this amount get free delivery (set 0 for always free).'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Order Notifications')
                    ->description('Manage multiple admin notification emails and which order stages trigger customer & admin emails.')
                    ->schema([
                        TagsInput::make('admin_order_emails')
                            ->label('Admin Notification Email IDs')
                            ->placeholder('Type an email and press Enter')
                            ->separator(',')
                            ->nestedRecursiveRules(['email'])
                            ->helperText('Add one or more admin email addresses. Leave empty to fall back to Support Email.')
                            ->columnSpanFull(),
                        Toggle::make('notify_admin_on_new_order')
                            ->label('Notify Admin on New Order')
                            ->default(true),
                        Toggle::make('notify_admin_on_status_change')
                            ->label('Notify Admin on Status Change')
                            ->default(true),
                        Toggle::make('notify_customer_on_new_order')
                            ->label('Send Order Confirmation to Customer')
                            ->default(true),
                        Toggle::make('notify_customer_on_status_change')
                            ->label('Send Status Updates to Customer')
                            ->default(true),
                        CheckboxList::make('customer_notify_statuses')
                            ->label('Customer Statuses to Notify')
                            ->options(OrderNotificationService::ALL_STATUSES)
                            ->columns(4)
                            ->columnSpanFull(),
                        CheckboxList::make('admin_notify_statuses')
                            ->label('Admin Statuses to Notify')
                            ->options(OrderNotificationService::ALL_STATUSES)
                            ->columns(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $fields = [
            'site_name' => 'general',
            'site_logo' => 'general',
            'announcement_text' => 'general',
            'fssai_license' => 'general',
            'gstin' => 'general',
            'pan_number' => 'general',
            'website_url' => 'general',
            'contact_phone' => 'contact',
            'contact_email' => 'contact',
            'whatsapp_number' => 'contact',
            'contact_hours' => 'contact',
            'contact_address' => 'contact',
            'google_map_url' => 'location',
            'google_map_embed_url' => 'location',
            'social_instagram' => 'social',
            'social_facebook' => 'social',
            'social_youtube' => 'social',
            'standard_shipping_fee' => 'shipping',
            'free_shipping_threshold' => 'shipping',
            'admin_order_emails' => 'notifications',
            'notify_admin_on_new_order' => 'notifications',
            'notify_admin_on_status_change' => 'notifications',
            'notify_customer_on_new_order' => 'notifications',
            'notify_customer_on_status_change' => 'notifications',
            'customer_notify_statuses' => 'notifications',
            'admin_notify_statuses' => 'notifications',
        ];

        foreach ($fields as $key => $group) {
            $value = $state[$key] ?? null;

            if (in_array($key, ['customer_notify_statuses', 'admin_notify_statuses'], true)) {
                $value = json_encode(array_values(is_array($value) ? $value : []));
            } elseif (in_array($key, ['notify_admin_on_new_order', 'notify_admin_on_status_change', 'notify_customer_on_new_order', 'notify_customer_on_status_change'], true)) {
                $value = $value ? '1' : '0';
            } elseif ($key === 'admin_order_emails' && is_array($value)) {
                $value = implode(',', $value);
            }

            Setting::set($key, $value, $group);
        }

        Notification::make()
            ->title('General store settings saved')
            ->success()
            ->send();
    }
}
