<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;
use Illuminate\Support\Arr;

class Settings extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?int $navigationSort = 80;
    protected static ?string $title = 'Settings';
    protected static string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        try {
            $settings = Setting::getAllSettings();

            // Ensure social_links and home_sliders are arrays
            if (!isset($settings['social_links']) || !is_array($settings['social_links'])) {
                $settings['social_links'] = [];
            }

            if (!isset($settings['home_sliders']) || !is_array($settings['home_sliders'])) {
                $settings['home_sliders'] = [];
            }

            $this->form->fill($settings);
        } catch (\Exception $e) {
            // If there's an error, initialize with empty arrays
            $this->form->fill([
                'social_links' => [],
                'home_sliders' => [],
            ]);

            // You might want to log the error or display a notification
            Notification::make()
                ->title('Error loading settings')
                ->body('There was an error loading the settings. Default values have been loaded.')
                ->danger()
                ->send();
        }
    }

    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.system_settings');
    }

    public function __construct()
    {
        static::$title = __('settings.fields.header');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make(__('settings.fields.general'))
                    ->tabs([
                        Tabs\Tab::make(__('settings.fields.header'))
                            ->schema([
                                Section::make(__('settings.fields.general'))
                                    ->schema([
                                        Toggle::make('login_otp')
                                            ->label(__('settings.fields.sms_otp_login'))
                                            ->onIcon('heroicon-m-bolt')
                                            ->offIcon('heroicon-m-user')
                                    ])
                                    ->columns(2),
                            ]),
                        Tabs\Tab::make(__('settings.fields.site_info'))
                            ->schema([
                                Section::make(__('settings.fields.site_settings'))
                                    ->schema([
                                        TextInput::make('site_title')
                                            ->label(__('settings.fields.site_title'))
                                            ->required(),

                                        Textarea::make('site_description')
                                            ->label(__('settings.fields.site_description'))
                                            ->rows(3),

                                        FileUpload::make('site_logo')
                                            ->label(__('settings.fields.site_logo'))
                                            ->image()
                                            ->disk('public')
                                            ->directory('site')
                                            ->visibility('public')
                                            ->maxSize(1024)
                                    ])
                                    ->columns(1),
                            ]),
                        // Social Links
                        Tabs\Tab::make(__('settings.fields.social_links'))
                            ->schema([
                                Repeater::make('social_links')
                                    ->schema([
                                        TextInput::make('name')->label(__('settings.fields.social_name'))
                                            ->required(),
                                        TextInput::make('url')
                                            ->label(__('settings.fields.social_url'))
                                            ->url()
                                            ->required(),
                                        Select::make('icon_type')
                                            ->label(__('settings.fields.icon_type'))
                                            ->options([
                                                'upload' => __('settings.fields.upload_image'),
                                                'svg' => __('settings.fields.svg_code'),
                                            ])
                                            ->reactive()
                                            ->required(),
                                        FileUpload::make('icon_image')
                                            ->label(__('settings.fields.icon_image'))
                                            ->image()
                                            ->directory('social-icons')
                                            ->visible(fn($get) => $get('icon_type') === 'upload'),
                                        Textarea::make('svg_code')
                                            ->label(__('settings.fields.svg_code'))
                                            ->visible(fn($get) => $get('icon_type') === 'svg'),
                                    ])
                                    ->columns(1)
                                    ->collapsible()
                                    ->defaultItems(0)
                            ]),

                        // Home Slider Tab
                        Tabs\Tab::make(__('settings.fields.home_slider'))
                            ->schema([
                                Repeater::make('home_sliders')
                                    ->label(__('settings.fields.home_slider_tab'))
                                    ->schema([
                                        TextInput::make('title')
                                            ->label(__('settings.fields.slider_title'))
                                            ->required(),
                                        Textarea::make('description')
                                            ->label(__('settings.fields.slider_description'))
                                            ->rows(3),
                                        FileUpload::make('background_image')
                                            ->label(__('settings.fields.slider_background'))
                                            ->image()
                                            ->directory('slider-images')
                                            ->required(),
                                        TextInput::make('button_text')
                                            ->label(__('settings.fields.slider_button_text')),
                                        TextInput::make('button_url')
                                            ->label(__('settings.fields.slider_button_url'))
                                            ->url(),
                                        Toggle::make('active')
                                            ->label(__('settings.fields.slider_active'))
                                            ->default(true)
                                    ])->columns(2)
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->itemLabel(fn(array $state): ?string => $state['title'] ?? null)
                            ]),
                        Tabs\Tab::make(__('settings.fields.contact_information'))
                            ->schema([
                                Section::make(__('settings.fields.contact_section'))
                                    ->schema([
                                        TextInput::make('contact_tel')
                                            ->label(__('settings.fields.contact_tel'))
                                            ->tel(),
                                        TextInput::make('contact_fax')
                                            ->label(__('settings.fields.contact_fax'))
                                            ->tel(),
                                        Textarea::make('contact_address')
                                            ->label(__('settings.fields.contact_address'))
                                            ->rows(3),
                                    ]),

                                Section::make(__('settings.fields.location_coordinates'))
                                    ->schema([
                                        TextInput::make('contact_lat')
                                            ->label(__('settings.fields.contact_lat'))
                                            ->numeric(),
                                        TextInput::make('contact_lng')
                                            ->label(__('settings.fields.contact_lng'))
                                            ->numeric(),
                                    ]),

                                Section::make(__('settings.fields.email_info'))
                                    ->schema([
                                        Repeater::make('contact_emails')
                                            ->label(__('settings.fields.contact_emails'))
                                            ->schema([
                                                TextInput::make('email')
                                                    ->label(__('settings.fields.email'))
                                                    ->email()
                                                    ->required(),
                                                TextInput::make('label')
                                                    ->label(__('settings.fields.email_label'))
                                                    ->required(),
                                            ])
                                            ->defaultItems(1)
                                            ->itemLabel(fn(array $state): ?string => $state['label'] ?? null)
                                            ->columns(2),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            foreach ($data as $key => $value) {
                Setting::set($key, $value);
            }

            Notification::make()
                ->title('Settings saved successfully')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error saving settings')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public static function getNavigationLabel(): string
    {
        return __('system.navigation.settings_label');
    }

    public static function getModelLabel(): string
    {
        return __('system.navigation.settings_label1');
    }

    public static function getPluralModelLabel(): string
    {
        return __('system.navigation.settings_label2');
    }


    /**
     * Determine if the resource should register navigation
     *
     * @return bool
     */
    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();

        // Hide from broker users
        if ($user && $user->isBrokerUser()) {
            return false;
        }

        // Show to admins and superadmins
        return $user && ($user->isSuperAdmin() || $user->isAdmin());
    }
}
