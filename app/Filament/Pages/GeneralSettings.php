<?php

namespace App\Filament\Pages;

use App\Enums\PolicyType;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Inerba\DbConfig\AbstractPageSettings;

class GeneralSettings extends AbstractPageSettings
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static ?string $title = 'General';

    // protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-wrench-screwdriver';
    // protected ?string $subheading = '';
    // protected static ?string $slug = 'general-settings';

    protected function settingName(): string
    {
        return 'general';
    }

    /**
     * Provide default values.
     *
     * @return array<string, mixed>
     */
    public function getDefaultData(): array
    {
        return [
            'company' => [
                'name' => 'Safwa Travel',
                'footer_text' => 'Making your sacred journey meaningful through thoughtful planning, dedicated assistance and comfortable travel arrangements.',
                'whatsapp' => '+92 300 1234567',
                'address' => 'Lahore, Pakistan',
                'phones' => ['+92 300 1234567'],
                'emails' => ['info@safwatravel.com'],
                'social_links' => [],
                'terms' => '',
            ],
            'mail' => [
                'host' => 'smtp.mailtrap.io',
                'port' => '2525',
                'encryption' => 'tls',
                'from_address' => 'noreply@yourdomain.com',
                'from_name' => 'System Admin',
            ],
            'umrah_categories' => [],
        ];
    }

    /**
     * Define the form schema for the settings page.
     *
     * @param  Schema  $schema  The schema instance.
     * @return Schema The modified schema with components.
     */
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings Groups')
                    ->tabs([

                        // ==========================================
                        // TAB 1: COMPANY DETAILS
                        // ==========================================
                        Tabs\Tab::make('Company Details')
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                Group::make()
                                    ->statePath('company')
                                    ->schema([
                                        Section::make('Identity')
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('Business Name')
                                                    ->required()
                                                    ->placeholder('e.g., Acme Corp'),
                                                Textarea::make('footer_text')
                                                    ->label('Footer Text')
                                                    ->required()
                                                    ->columnSpanFull()
                                                    ->placeholder('e.g., 2026 Travellox tours Travels '),

                                                Grid::make(2)->schema([
                                                    FileUpload::make('logo')
                                                        ->label('Main Logo')
                                                        ->image()
                                                        ->disk('public')
                                                        ->directory('settings')
                                                        ->visibility('public')
                                                        ->optimize('webp', 85)
                                                        ->maxImageWidth(600),

                                                    FileUpload::make('favicon')
                                                        ->label('Favicon')
                                                        ->image()
                                                        ->disk('public')
                                                        ->directory('settings')
                                                        ->visibility('public')
                                                        ->optimize('webp', 90)
                                                        ->maxImageWidth(180)
                                                        ->maxImageHeight(180),
                                                ]),
                                            ]),

                                        Section::make('Contact Information')
                                            ->schema([
                                                Grid::make(2)->schema([
                                                    TextInput::make('whatsapp')
                                                        ->label('WhatsApp Number')
                                                        ->tel()
                                                        ->placeholder('+1234567890'),

                                                    TextInput::make('address')
                                                        ->label('Physical Address')
                                                        ->placeholder('123 Main St, City, Country'),
                                                ]),

                                                Grid::make(2)->schema([
                                                    Repeater::make('phones')
                                                        ->label('Phone Numbers')
                                                        ->simple(
                                                            TextInput::make('phone')
                                                                ->tel()
                                                                ->required()
                                                        )
                                                        ->default(['']),

                                                    Repeater::make('emails')
                                                        ->label('Contact Emails')
                                                        ->simple(
                                                            TextInput::make('email')
                                                                ->email()
                                                                ->required()
                                                        )
                                                        ->addActionLabel('Add Email')
                                                        ->default(['']),
                                                ]),
                                            ]),

                                        Section::make('Social Links')
                                            ->description('Add the profile URLs you want to display across the website.')
                                            ->statePath('social_links')
                                            ->columns(2)
                                            ->schema(collect([
                                                'facebook' => 'Facebook',
                                                'instagram' => 'Instagram',
                                                'tiktok' => 'TikTok',
                                                'x' => 'X (Twitter)',
                                                'linkedin' => 'LinkedIn',
                                            ])->map(
                                                fn (string $label, string $platform): TextInput => TextInput::make($platform)
                                                    ->label($label)
                                                    ->type('url')
                                                    ->rule('url:http,https')
                                                    ->maxLength(2048)
                                            )->values()->all()),
                                    ]),
                            ]),
                        Tabs\Tab::make('Website Policies')
                            ->icon('heroicon-o-document-text')
                            ->schema(
                                collect(PolicyType::cases())
                                    ->map(
                                        fn (PolicyType $policy) => Section::make(
                                            $policy->title()
                                        )
                                            ->description($policy->description())
                                            ->icon($policy->icon())
                                            ->schema([
                                                RichEditor::make(
                                                    'policies.'.$policy->value
                                                )
                                                    ->label($policy->title())
                                                    ->toolbarButtons([
                                                        'bold',
                                                        'italic',
                                                        'underline',
                                                        'bulletList',
                                                        'orderedList',
                                                        'h2',
                                                        'h3',
                                                        'link',
                                                        'undo',
                                                        'redo',
                                                    ])
                                                    ->columnSpanFull(),
                                            ])
                                    )
                                    ->all()
                            ),
                        Tabs\Tab::make('Invoice Terms')
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                RichEditor::make('terms'),
                            ]),

                        // ==========================================
                        // TAB 2: EMAIL / SMTP DETAILS
                        // ==========================================
                        Tabs\Tab::make('Email Setup')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Group::make()
                                    ->statePath('mail')
                                    ->schema([
                                        Section::make('Server Configuration')
                                            ->schema([
                                                Grid::make(3)->schema([
                                                    TextInput::make('host')
                                                        ->label('SMTP Host')
                                                        ->placeholder('e.g., smtp.mailgun.org')
                                                        ->required(),

                                                    TextInput::make('port')
                                                        ->label('SMTP Port')
                                                        ->placeholder('587')
                                                        ->numeric()
                                                        ->required(),

                                                    TextInput::make('encryption')
                                                        ->label('Encryption')
                                                        ->placeholder('tls / ssl'),
                                                ]),

                                                Grid::make(2)->schema([
                                                    TextInput::make('username')
                                                        ->label('SMTP Username')
                                                        ->required(),

                                                    TextInput::make('password')
                                                        ->label('SMTP Password')
                                                        ->password()
                                                        ->revealable()
                                                        ->required(),
                                                ]),
                                            ]),

                                        Section::make('Sender Details')
                                            ->schema([
                                                Grid::make(2)->schema([
                                                    TextInput::make('from_address')
                                                        ->label('Global From Address')
                                                        ->email()
                                                        ->placeholder('hello@yourdomain.com')
                                                        ->required(),

                                                    TextInput::make('from_name')
                                                        ->label('Global From Name')
                                                        ->placeholder('Support Team')
                                                        ->required(),
                                                ]),
                                            ]),
                                    ]),
                            ]),

                        Tabs\Tab::make('Umrah Categories')
                            ->icon('heroicon-o-tag')
                            ->schema([
                                Section::make('Manage Umrah Categories')
                                    ->description('Add and manage categories displayed on your Umrah packages.')
                                    ->schema([
                                        Repeater::make('umrah_categories')
                                            ->label('Categories')
                                            ->table([
                                                TableColumn::make('Category Title')
                                                    ->markAsRequired(),

                                                TableColumn::make('Slug')
                                                    ->markAsRequired(),

                                                TableColumn::make('Featured'),
                                            ])
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Category Title')
                                                    ->placeholder('e.g. Premium Umrah')
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(
                                                        function ($state, callable $set, callable $get): void {
                                                            if (blank($get('slug'))) {
                                                                $set('slug', Str::slug($state ?? ''));
                                                            }
                                                        }
                                                    ),

                                                TextInput::make('slug')
                                                    ->label('Slug')
                                                    ->placeholder('premium-umrah')
                                                    ->required()
                                                    ->rules([
                                                        'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                                                    ]),

                                                Toggle::make('is_featured')
                                                    ->label('Featured')
                                                    ->default(false),
                                            ])
                                            ->defaultItems(0)
                                            ->addActionLabel('Add Umrah Category')
                                            ->reorderable()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }
}
