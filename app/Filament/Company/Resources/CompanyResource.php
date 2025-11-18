<?php

namespace App\Filament\Company\Resources;

use App\Filament\Company\Resources\CompanyResource\Pages;
// ... rest of your imports

use App\Models\Company;
use App\Models\Conference;
use App\Models\ProductGroup;
use App\Models\State;
use AmidEsfahani\FilamentTinyEditor\TinyEditor;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;

use Filament\Forms\Components\View;
use Filament\Forms\Get;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office';


    // Add this method to ensure it shows in navigation
    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function getEloquentQuery(): Builder
    {
        // Users can only see their own companies
        return parent::getEloquentQuery()->where('user_id', Auth::id());
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('conference_id')
                    ->relationship('conference', 'name')
                    ->label("انتخاب همایش")
                    ->searchable()
                    ->preload()
                    ->columnSpanFull()
                    ->required()
                    ->options(function () {
                        return \App\Models\Conference::pluck('name', 'id');
                    }),
                Forms\Components\Section::make(__('company.fields.basic_info'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->label(__('company.fields.name'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(string $operation, $state, Forms\Set $set) =>
                            $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        Forms\Components\TextInput::make('national_code')
                            ->label(__('company.fields.national_code'))
                            ->numeric()
                            ->required()
                            ->maxLength(255)
                            ->unique(Company::class, 'national_code', ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'شناسه ملی قبلاً ثبت شده است.',
                            ])
                            ->required(),



                        Forms\Components\TextInput::make('ceo_tel')
                            ->label(__('company.fields.ceo_tel'))
                            ->tel()
                            ->required()
                            ->maxLength(20),

                        Forms\Components\TextInput::make('ceo_name')
                            ->label(__('company.fields.ceo_name'))
                            ->required()
                            ->maxLength(20),
                        Forms\Components\TextInput::make('ceo_fax')
                            ->label(__('company.fields.ceo_fax'))
                            ->required()
                            ->maxLength(20),
                        TinyEditor::make('bio')
                            ->required()
                            ->label(__('company.fields.bio'))
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsVisibility('public')
                            ->fileAttachmentsDirectory('uploads')
                            ->profile('full')
                            ->columnSpanFull()
                            ->rtl(), // Set RTL or use ->direction('auto|rtl|ltr')
                        Forms\Components\FileUpload::make('logo')
                            ->label(__('company.fields.logo'))
                            ->image()
                            ->directory('companies/logos')
                            ->required()
                            ->visibility('public')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('250')
                            ->columnSpanFull()
                            ->imageResizeTargetHeight('250'),

                    ])->columns(2),

                Forms\Components\Section::make(__('company.fields.address_info'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\Select::make('state_id')
                            ->label(__('company.fields.province'))
                            ->native(false)
                            ->required()
                            ->relationship('state', 'name'),
                        Forms\Components\Textarea::make('address_factory')
                            ->label(__('company.fields.address_factory'))
                            ->required()
                            ->maxLength(65535),
                        Forms\Components\Textarea::make('address_office')
                            ->required()
                            ->label(__('company.fields.address_office'))
                            ->maxLength(65535),
                        Forms\Components\TextInput::make('tel_factory')
                            ->required()
                            ->label(__('company.fields.tel_factory'))
                            ->maxLength(20),
                        Forms\Components\TextInput::make('tel_office')
                            ->required()
                            ->label(__('company.fields.tel_office'))
                            ->maxLength(20),
                        Forms\Components\TextInput::make('fax')
                            ->required()
                            ->label(__('company.fields.fax'))
                            ->maxLength(20),
                        Forms\Components\TextInput::make('website')
                            ->required()
                            ->label(__('company.fields.website'))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('postal_code')
                            ->required()
                            ->label(__('company.fields.postal_code'))
                            ->maxLength(10),
                    ])->columns(2),

                Forms\Components\Section::make(__('company.fields.product_info'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('goods_name')
                            ->required()
                            ->label(__('company.fields.goods_name'))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('brand_name')
                            ->required()
                            ->label(__('company.fields.brand_name'))
                            ->maxLength(255),
                        Forms\Components\Select::make('product_group_id')
                            ->required()
                            ->label(__('company.fields.product_group'))
                            ->native(false)
                            ->required()
                            ->relationship('productGroup', 'name'),

                    ])->columns(3),


                Forms\Components\Section::make(__('company.fields.legal_info'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('licensing_authority')
                            ->required()
                            ->label(__('company.fields.licensing_authority'))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('operating_license_number')
                            ->required()
                            ->label(__('company.fields.operating_license_number')),
                        Forms\Components\TextInput::make('hygiene_license_number')
                            ->required()
                            ->label(__('company.fields.hygiene_license_number')),
                        Forms\Components\TextInput::make('registration_location')
                            ->required()
                            ->label(__('company.fields.registration_location'))
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('registration_date')->jalali()
                            ->required()
                            ->label(__('company.fields.registration_date')),
                        Forms\Components\TextInput::make('staff_member')
                            ->required()
                            ->label(__('company.fields.staff_member'))
                            ->numeric(),

                        Fieldset::make(__('company.fields.distribution_type_title'))
                            ->schema([
                                Forms\Components\Radio::make('distribution_type')
                                    ->required()
                                    ->label(__('company.fields.distribution_type'))
                                    ->live()
                                    ->options([
                                        'distribution_type_companies' => __('company.fields.distribution_type_companies'),
                                        'distribution_type_self' => __('company.fields.distribution_type_self'),
                                        'distribution_type_agents' => __('company.fields.distribution_type_agents'),
                                        'distribution_type_retails' => __('company.fields.distribution_type_retails'),
                                        'distribution_type_others' => __('company.fields.distribution_type_others'),
                                    ])
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('distribution_type_others_names')
                                    ->required()
                                    ->label(__('company.fields.distribution_type_others_names'))
                                    ->visible(fn($get) => $get('distribution_type') === 'distribution_type_others')
                                    ->columnSpanFull()
                                    ->maxLength(255),
                            ]),
                        Fieldset::make(__('company.fields.distribution_area_title'))
                            ->schema([
                                Forms\Components\Radio::make('distribution_area')
                                    ->required()
                                    ->label(__('company.fields.distribution_area'))
                                    ->options([
                                        '10_to_20' => __('company.fields.distribution_area_1'),
                                        '20_to_more' => __('company.fields.distribution_area_2'),

                                    ])
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('distribution_area_names')
                                    ->required()
                                    ->label(__('company.fields.distribution_area_names'))
                                    ->columnSpanFull()
                                    ->maxLength(255),
                            ]),
                    ])->columns(2),

                Forms\Components\Section::make(__('company.fields.financial_info'))
                    ->collapsible()
                    ->schema([
                        Fieldset::make(__('company.fields.stock_info'))->schema([
                            Forms\Components\TextInput::make('stock_private')
                                ->label(__('company.fields.stock_private'))
                                ->required()
                                ->suffix(__('company.fields.financial_loss_suffix'))
                                ->minValue(0)
                                ->required()
                                ->maxValue(100)
                                ->numeric(),
                            Forms\Components\TextInput::make('stock_cooperative')
                                ->label(__('company.fields.stock_cooperative'))
                                ->suffix(__('company.fields.financial_loss_suffix'))
                                ->minValue(0)
                                ->maxValue(100)
                                ->required()
                                ->numeric(),
                            Forms\Components\TextInput::make('stock_gov')
                                ->label(__('company.fields.stock_gov'))
                                ->suffix(__('company.fields.financial_loss_suffix'))
                                ->minValue(0)
                                ->maxValue(100)
                                ->required()
                                ->numeric(),
                            Forms\Components\TextInput::make('stock_other')
                                ->label(__('company.fields.stock_other'))
                                ->suffix(__('company.fields.financial_loss_suffix'))
                                ->minValue(0)
                                ->required()
                                ->maxValue(100)
                                ->numeric(),
                        ])->columns(4),

                        Fieldset::make(__('company.fields.production_1402_label'))->schema([
                            Forms\Components\TextInput::make('production_1402_rate')
                                ->label(__('company.fields.production_1402_rate'))
                                ->helperText(__('company.fields.production_1402_rate_desc'))
                                ->suffix(__('company.fields.financial_milion_rial_suffix'))
                                ->required()
                                ->columnSpanFull()
                                ->numeric(),
                            Forms\Components\TextInput::make('nominal_production_capacity')
                                ->label(__('company.fields.nominal_production_capacity'))
                                ->required()
                                ->helperText(__('company.fields.nominal_production_capacity_desc'))
                                ->columnSpanFull()
                                ->numeric(),
                            Forms\Components\TextInput::make('export_volume')
                                ->required()
                                ->label(__('company.fields.export_volume'))
                                ->helperText(__('company.fields.export_volume_desc'))
                                ->numeric(),
                            Forms\Components\TextInput::make('export_value')
                                ->required()
                                ->helperText(__('company.fields.export_value_desc'))
                                ->label(__('company.fields.export_value'))
                                ->numeric(),
                            Fieldset::make('income_forecast_section')
                                ->label(__('company.fields.income_forecast_section'))
                                ->schema([
                                    Forms\Components\TextInput::make('income_forecast_year')
                                        ->label(__('company.fields.income_forecast_year'))
                                        ->required()
                                        ->helperText(__('company.fields.income_forecast_year_desc'))
                                        ->suffix('ریال')
                                        ->numeric(),
                                    Forms\Components\TextInput::make('income_realization_rate')
                                        ->label(__('company.fields.income_realization_rate'))
                                        ->required()
                                        ->suffix(__('company.fields.income_realization_rate_suffix'))
                                        ->minValue(1)
                                        ->maxValue(100)
                                        ->numeric(),
                                    Forms\Components\TextInput::make('financial_loss')
                                        ->label(__('company.fields.financial_loss'))
                                        ->required()
                                        ->suffix(__('company.fields.financial_loss_suffix'))
                                        ->minValue(1)
                                        ->maxValue(100)
                                        ->numeric(),
                                ]),

                        ])->columns(2),

                        Forms\Components\Radio::make('join_ngo')
                            ->label(__('company.fields.join_ngo'))
                            ->required()
                            ->live()
                            ->options([
                                'yes' => __('company.fields.yes'),
                                'no' => __('company.fields.no')
                            ])
                            ->columnSpanFull()
                            ->inline(),
                        Forms\Components\Textarea::make('join_ngo_name')
                            ->label(__('company.fields.join_ngo_name'))
                            ->required()
                            ->visible(fn($get) => $get('join_ngo') === 'yes')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Radio::make('stock_exchange')
                            ->label(__('company.fields.stock_exchange'))
                            ->required()
                            ->options([
                                'status_ok' => __('company.fields.stock_status_ok'),
                                'status_nok' => __('company.fields.stock_status_nok'),
                                'status_unknown' => __('company.fields.stock_status_unknown')
                            ])
                            ->columnSpanFull()
                            ->inline(),

                    ])->columns(2),

                Forms\Components\Section::make(__('company.fields.after_sales_title'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\Radio::make('after_sales')
                            ->label(__('company.fields.after_sales'))
                            ->required()
                            ->live()
                            ->options([
                                'yes' => __('company.fields.yes'),
                                'no' => __('company.fields.no'),
                            ])
                            ->columnSpanFull()
                            ->inline(),
                        Forms\Components\TextArea::make('after_sales_units_names')
                            ->visible(fn($get) => $get('after_sales') === 'yes')
                            ->required()
                            ->label(__('company.fields.after_sales_units_names'))
                            ->columnSpanFull(),

                        Fieldset::make('customer_warranty_type_header')
                            ->label(__('company.fields.customer_warranty_type_header'))
                            ->schema([
                                Forms\Components\Radio::make('warranty_own')
                                    ->label(__('company.fields.warranty_own_label'))
                                    ->required()
                                    ->live()
                                    ->options([
                                        'warranty_type1' => __('company.fields.warranty_type1'),
                                        'warranty_type2' => __('company.fields.warranty_type2'),
                                        'warranty_type3' => __('company.fields.warranty_type3'),
                                        'warranty_type4' => __('company.fields.warranty_type4'),
                                        'warranty_type5' => __('company.fields.warranty_type5'),
                                    ])->columnSpanFull(),

                                Forms\Components\TextInput::make('warranty_type_other')
                                    ->required()
                                    ->visible(fn($get) => $get('warranty_own') === 'warranty_type5')
                                    ->label(__('company.fields.warranty_type_other'))
                                    ->columnSpanFull()
                                    ->maxLength(255),

                            ])->columns(2),
                        Fieldset::make('customer_feedback_type_section')
                            ->label(__('company.fields.customer_feedback_type_section'))
                            ->schema([
                                Forms\Components\Radio::make('customer_feedback_type')
                                    ->required()
                                    ->label(__('company.fields.customer_feedback_type_title'))
                                    ->live()
                                    ->options([
                                        'feedback_type1' => __('company.fields.feedback_type1'),
                                        'feedback_type2' => __('company.fields.feedback_type2'),
                                        'feedback_type3' => __('company.fields.feedback_type3'),
                                        'feedback_type4' => __('company.fields.feedback_type4'),
                                    ])->columnSpanFull(),


                                Forms\Components\TextInput::make('feedback_other_name')
                                    ->required()
                                    ->visible(fn($get) => $get('customer_feedback_type') === 'feedback_type4')
                                    ->label(__('company.fields.feedback_other_name'))
                                    ->columnSpanFull()
                                    ->maxLength(255),
                            ]),
                        Fieldset::make('interaction_customers')
                            ->label(__('company.fields.interaction_customers_type_header'))
                            ->schema([
                                Forms\Components\Radio::make('interaction_customers_type')
                                    ->label(__('company.fields.interaction_customers_type'))
                                    ->required()
                                    ->live()
                                    ->options([
                                        'feedback_type1' => __('company.fields.yes'),
                                        'feedback_type2' => __('company.fields.no'),
                                    ])->columnSpanFull(),
                                Forms\Components\TextInput::make('interaction_customers_year')
                                    ->required()
                                    ->visible(fn($get) => $get('interaction_customers_type') === 'feedback_type1')
                                    ->label(__('company.fields.interaction_customers_year'))
                                    ->columnSpanFull()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('interaction_customers_info')
                                    ->required()
                                    ->visible(fn($get) => $get('interaction_customers_type') === 'feedback_type1')
                                    ->label(__('company.fields.interaction_customers_info'))
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('customer_feedback_validator')
                                    ->required()
                                    ->visible(fn($get) => $get('interaction_customers_type') === 'feedback_type1')
                                    ->label(__('company.fields.customer_feedback_validator'))
                                    ->columnSpanFull(),
                            ]),
                        Fieldset::make('customer_complaints_header')
                            ->label(__('company.fields.customer_complaints_header'))
                            ->schema([
                                Forms\Components\Radio::make('customer_complaints')
                                    ->label(__('company.fields.customer_complaints'))
                                    ->required()
                                    ->live()
                                    ->options([
                                        'customer_complaints1' => __('company.fields.customer_complaints1'),
                                        'customer_complaints2' => __('company.fields.customer_complaints2'),
                                        'customer_complaints3' => __('company.fields.customer_complaints3'),
                                        'customer_complaints4' => __('company.fields.customer_complaints4'),
                                    ])->columnSpanFull(),
                                Forms\Components\Textarea::make('customer_complaints_other')
                                    ->required()
                                    ->visible(fn($get) => $get('customer_complaints') === 'customer_complaints4')
                                    ->label(__('company.fields.customer_complaints_other'))
                                    ->columnSpanFull(),
                            ]),

                    ])->columns(2),

                Forms\Components\Section::make(__('company.fields.price_info'))
                    ->collapsible()
                    ->schema([
                        Fieldset::make('price_changes_header')
                            ->label(__('company.fields.price_changes_header'))
                            ->schema([
                                Forms\Components\Radio::make('price_changes')
                                    ->required()
                                    ->label(__('company.fields.price_changes_title'))
                                    ->live()
                                    ->options([
                                        'yes' => __('company.fields.yes'),
                                        'no' => __('company.fields.no'),
                                    ])->columnSpanFull(),
                                Forms\Components\TextInput::make('price_changes_1402_rate')
                                    ->required()
                                    ->visible(fn($get) => $get('price_changes') === 'yes')
                                    ->suffix(__('company.fields.financial_loss_suffix'))
                                    ->label(__('company.fields.price_changes_1402_rate'))
                                    ->minValue(1)
                                    ->maxValue(100)
                                    ->numeric()
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('price_changes_1403_rate')
                                    ->required()
                                    ->visible(fn($get) => $get('price_changes') === 'yes')
                                    ->label(__('company.fields.price_changes_1403_rate'))
                                    ->suffix(__('company.fields.financial_loss_suffix'))
                                    ->minValue(1)
                                    ->maxValue(100)
                                    ->numeric()
                                    ->columnSpanFull(),


                            ]),
                    ])->columns(2),

                Forms\Components\Section::make(__('company.fields.certification_info'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\Radio::make('required_license')
                            ->label(__('company.fields.required_license'))
                            ->required()
                            ->options([
                                'yes' => __('company.fields.yes'),
                                'no' => __('company.fields.no'),
                            ]),

                        Forms\Components\TextInput::make('standard_certificate_number')
                            ->required()
                            ->label(__('company.fields.standard_certificate_number')),
                        Forms\Components\DatePicker::make('standard_certificate_date')->jalali()

                            ->required()
                            ->required()
                            ->label(__('company.fields.standard_certificate_date')),

                        Forms\Components\Radio::make('is_own_iso')
                            ->required()
                            ->label(__('company.fields.is_own_iso'))
                            ->options([
                                'own' => __('company.fields.own'),
                                'not_own' => __('company.fields.not_own'),
                            ]),

                        Forms\Components\Radio::make('environmental_certificate')
                            ->label(__('company.fields.environmental_certificate'))
                            ->required()
                            ->options([
                                'own' => __('company.fields.own'),
                                'not_own' => __('company.fields.not_own'),
                            ]),

                        Forms\Components\Radio::make('quality_certificate')
                            ->label(__('company.fields.quality_certificate'))
                            ->required()
                            ->options([
                                'own' => __('company.fields.own'),
                                'not_own' => __('company.fields.not_own'),
                            ]),
                        Forms\Components\Textarea::make('others_certificate')
                            ->required()
                            ->label(__('company.fields.others_certificate')),


                    ]),

                Forms\Components\Section::make(__('company.fields.additional_info'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\Radio::make('invoice_sales_type')
                            ->required()
                            ->label(__('company.fields.invoice_sales_type'))
                            ->options([
                                'invoice_type1' => __('company.fields.invoice_type1'),
                                'invoice_type2' => __('company.fields.invoice_type2'),
                                'invoice_type3' => __('company.fields.invoice_type3'),
                            ]),
                        Forms\Components\Radio::make('refer_type')
                            ->required()
                            ->label(__('company.fields.refer_type_label'))
                            ->live()
                            ->options([
                                'refer_type1' => __('company.fields.refer_type1'),
                                'refer_type2' => __('company.fields.refer_type2'),
                                'refer_type3' => __('company.fields.refer_type3'),
                                'refer_type4' => __('company.fields.refer_type4'),
                                'refer_type5' => __('company.fields.refer_type5'),
                            ]),
                        Forms\Components\TextInput::make('refer_type_other')
                            ->required()
                            ->visible(fn($get) => $get('refer_type') === 'refer_type5')
                            ->maxLength(255)->label(__('company.fields.refer_type_other')),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('لوگو')
                    ->circular()
                    ->size(50),

                Tables\Columns\TextColumn::make('company_name')
                    ->label('نام شرکت')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('conference.name')
                    ->label('همایش')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('productGroup.name')
                    ->label('گروه محصول')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('state.name')
                    ->label('استان')
                    ->sortable(),

                Tables\Columns\TextColumn::make('mobile')
                    ->label('موبایل')
                    ->copyable()
                    ->copyMessage('شماره موبایل کپی شد'),

                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'review' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'در انتظار تایید',
                        'review' => 'در انتظار بررسی',
                        'approved' => 'تأیید شده',
                        'rejected' => 'رد شده',
                        default => 'نامشخص',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('conference_id')
                    ->label('همایش')
                    ->relationship('conference', 'name'),

                Tables\Filters\SelectFilter::make('product_group_id')
                    ->label('گروه محصول')
                    ->relationship('productGroup', 'name'),

                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'pending' => 'در انتظار تایید',
                        'approved' => 'تأیید شده',
                        'review' => 'در انتظار بررسی',
                        'rejected' => 'رد شده',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('مشاهده'),
                Tables\Actions\EditAction::make()
                    ->label('ویرایش')
                    ->visible(fn(Company $record) => $record->status !== 'approved'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->visible(fn(Company $record) => $record->status === 'pending'),
            ])
            ->bulkActions([])
            ->emptyStateHeading('هیچ شرکتی ثبت نشده')
            ->emptyStateDescription('برای شروع، اولین شرکت خود را ثبت کنید.')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('ثبت شرکت جدید')
                    ->icon('heroicon-o-plus'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'view' => Pages\ViewCompany::route('/{record}'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('user_id', Auth::id())->count();
    }



    public static function getNavigationLabel(): string
    {
        return __('company.labels.plural');
    }
    public static function getModelLabel(): string
    {
        return __('company.labels.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('company.labels.plural');
    }

    public static function canView($record): bool
    {
        $user = auth()->user();

        // Company users can only view their own companies
        return $record->user_id === $user->id;
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && $user->isCompanyUser();
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();
        return $record->user_id === $user->id;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}
