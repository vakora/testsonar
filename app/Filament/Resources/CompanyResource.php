<?php

namespace App\Filament\Resources;

use AmidEsfahani\FilamentTinyEditor\TinyEditor;
use App\Filament\Exports\CompanyExportV2;
use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers\ReviewLogsRelationManager;
use App\Filament\Resources\CompanyResource\RelationManagers\TransferHistoriesRelationManager;
use App\Jobs\CustomCompanyExportJob;
use App\Models\Company;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationGroup;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\QueryBuilder;
use Illuminate\Support\Str;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use Filament\Tables\Filters\QueryBuilder\Constraints\RelationshipConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\SelectConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\TextConstraint;
use Filament\Tables\Filters\QueryBuilder\Constraints\RelationshipConstraint\Operators\IsRelatedToOperator;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Log;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Collection;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;


    protected static ?string $recordTitleAttribute = 'company_name';



    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // SuperAdmin can see all companies
        if ($user->isSuperAdmin()) {
            return $query;
        }

        // Admin can see companies in their state's conferences
        if ($user->isAdmin()) {
            return $query->whereHas('conference', function ($q) use ($user) {
                $q->where('state_id', $user->state_id);
            });
        }

        // Reviewer can only see companies in their assigned conferences
        if ($user->isReviewer()) {
            return $query->where(function ($q) use ($user) {
                $q->whereIn(
                    'conference_id',
                    $user->reviewingConferences()->pluck('conferences.id')
                )->orWhere('supervisor_id', $user->id); // Rule 4: Show companies assigned to this reviewer
            });
        }



        // BrokerUser can only see companies in their assigned conferences
        if ($user->isBrokerUser()) {
            $qes = $query->where(function ($q) use ($user) {
                $q->where('supervisor_id', $user->id); // Rule 4: Show companies assigned to this reviewer
            });
            return $qes;
        }


        return $query;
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
                    ->visible(fn() => auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                    ->options(function () {
                        $user = auth()->user();

                        if ($user->isSuperAdmin()) {
                            return \App\Models\Conference::pluck('name', 'id');
                        }

                        if ($user->isAdmin()) {
                            return \App\Models\Conference::where('state_id', $user->state_id)
                                ->pluck('name', 'id');
                        }

                        return [];
                    }),
                Forms\Components\Section::make(__('company.fields.basic_info'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->label(__('company.fields.name'))
                            ->required()
                            ->maxLength(255)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(string $operation, $state, Forms\Set $set) =>
                            $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        Forms\Components\TextInput::make('national_code')
                            ->label(__('company.fields.national_code'))
                            ->required()
                            ->maxLength(255)
                            ->unique(Company::class, 'national_code', ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'شناسه ملی قبلاً ثبت شده است.',
                            ])
                            ->required(),


                        Forms\Components\FileUpload::make('logo')
                            ->label(__('company.fields.logo'))
                            ->image()
                            ->directory('companies/logos')
                            ->required()
                            ->visibility('public')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('250')
                            ->imageResizeTargetHeight('250'),
                        Forms\Components\TextInput::make('ceo_tel')
                            ->label(__('company.fields.ceo_tel'))
                            ->tel()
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
                            ->rtl() // Set RTL or use ->direction('auto|rtl|ltr')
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
                Tables\Columns\TextColumn::make('conference.name')
                    ->label(__('conference.labels.singular'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('company_name')
                    ->label(__('company.table.company_name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('productGroup.name')
                    ->label(__('company.table.product_group'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('state.name')
                    ->label(__('company.table.state'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('company.table.status'))
                    ->formatStateUsing(fn(string $state): string => __("company.status_labels.{$state}"))
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'reviewing' => 'info',
                        default => 'gray',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('rank')->label('rank')->label(__('company.table.rank')),

                Tables\Columns\TextColumn::make('supervisor.name')
                    ->label(__('company.table.reviewer'))
                    ->default('بدون ارزیاب')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('certificate_score')
                    ->label(__('company.table.certificate_score'))
                    ->getStateUsing(function (Company $record) {
                        // Use DB directly without causing duplicate joins
                        return DB::table('company_certificate_indicators')
                            ->where('company_id', $record->id)
                            ->sum('total_score');
                    })
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->orderByRaw(
                            '(SELECT COALESCE(SUM(total_score), 0) FROM company_certificate_indicators
                            WHERE company_certificate_indicators.company_id = companies.id) ' . $direction
                        );
                    })
                    ->numeric(
                        decimalPlaces: 0,
                        decimalSeparator: '.',
                        thousandsSeparator: ','
                    )
                    ->alignCenter(),


                Tables\Columns\TextColumn::make('award_score')
                    ->label('امتیاز تندیس')
                    ->getStateUsing(function (Company $record) {
                        // Use DB directly without causing duplicate joins
                        return DB::table('company_award_indicator')
                            ->where('company_id', $record->id)
                            ->sum('total_score');
                    })
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->orderByRaw(
                            '(SELECT COALESCE(SUM(total_score), 0) FROM company_award_indicator
                            WHERE company_award_indicator.company_id = companies.id) ' . $direction
                        );
                    })
                    ->numeric(
                        decimalPlaces: 0,
                        decimalSeparator: '.',
                        thousandsSeparator: ','
                    )
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                QueryBuilder::make()
                    ->constraints([

                        RelationshipConstraint::make('productGroup')
                            ->label('گروه محصول')
                            ->icon('heroicon-m-rectangle-stack')
                            ->emptyable() // This provides "Is filled" and "Is not filled" options
                            ->selectable(
                                IsRelatedToOperator::make()
                                    ->titleAttribute('name')
                                    ->searchable()
                                    ->multiple()
                                    ->getSearchResultsUsing(function (string $search = null) {
                                        return \App\Models\ProductGroup::query()
                                            ->when($search, function ($query) use ($search) {
                                                $query->where('name', 'like', "%{$search}%");
                                            })
                                            ->limit(50)
                                            ->pluck('name', 'id');
                                    })
                                    ->getOptionLabelUsing(function ($value): string {
                                        return \App\Models\ProductGroup::find($value)?->name ?? $value;
                                    }),
                            ),

                        // 2. Filter by Supervisor
                        RelationshipConstraint::make('supervisor')
                            ->label('ناظر')
                            ->icon('heroicon-m-user-circle')
                            ->emptyable() // This provides "Is filled" and "Is not filled" options
                            ->selectable(
                                IsRelatedToOperator::make()
                                    ->titleAttribute('name')
                                    ->searchable()
                                    ->multiple()
                                    ->getSearchResultsUsing(function (string $search = null) {
                                        $user = auth()->user();
                                        $query = \App\Models\User::query();

                                        if ($user->isSuperAdmin()) {
                                            // SuperAdmin can see all supervisors
                                            $query->whereHas('roles', function ($q) {
                                                $q->whereIn('slug', ['superadmin', 'review']);
                                            });
                                        } elseif ($user->isAdmin()) {
                                            // Admin can see reviewers in their state
                                            $query->whereHas('roles', function ($q) {
                                                $q->where('slug', 'review');
                                            })->where('state_id', $user->state_id);
                                        } elseif ($user->isReviewer()) {
                                            // Reviewer can see themselves and their colleagues
                                            $query->whereHas('roles', function ($q) {
                                                $q->where('slug', 'review');
                                            })->where('parent_id', $user->parent_id);
                                        }

                                        return $query->when($search, function ($q) use ($search) {
                                            $q->where('name', 'like', "%{$search}%");
                                        })
                                            ->limit(50)
                                            ->pluck('name', 'id');
                                    })
                                    ->getOptionLabelUsing(function ($value): string {
                                        return \App\Models\User::find($value)?->name ?? $value;
                                    }),
                            ),

                        // 3. Filter by Conference
                        RelationshipConstraint::make('conference')
                            ->label('همایش')
                            ->icon('heroicon-m-academic-cap')
                            ->emptyable() // This provides "Is filled" and "Is not filled" options
                            ->selectable(
                                IsRelatedToOperator::make()
                                    ->titleAttribute('name')
                                    ->searchable()
                                    ->multiple()
                                    ->getSearchResultsUsing(function (string $search = null) {
                                        $user = auth()->user();
                                        $query = \App\Models\Conference::query();

                                        if ($user->isSuperAdmin()) {
                                            // SuperAdmin can see all conferences
                                            // No additional filtering needed
                                        } elseif ($user->isAdmin()) {
                                            // Admin can see conferences in their state
                                            $query->where('state_id', $user->state_id);
                                        } elseif ($user->isReviewer()) {
                                            // Reviewer can see their assigned conferences
                                            $conferenceIds = $user->reviewingConferences()->pluck('conferences.id');
                                            $query->whereIn('id', $conferenceIds);
                                        }

                                        return $query->when($search, function ($q) use ($search) {
                                            $q->where('name', 'like', "%{$search}%");
                                        })
                                            ->limit(50)
                                            ->pluck('name', 'id');
                                    })
                                    ->getOptionLabelUsing(function ($value): string {
                                        return \App\Models\Conference::find($value)?->name ?? $value;
                                    }),
                            ),

                        // 4. Filter by Status
                        SelectConstraint::make('status')
                            ->label('وضعیت شرکت')
                            ->icon('heroicon-m-flag')
                            ->options([
                                'pending' => 'در انتظار تایید',
                                'approved' => 'تأیید شده',
                                'review' => 'در انتظار بررسی',
                                'rejected' => 'رد شده',
                            ])
                            ->searchable()
                            ->multiple(),


                        // 7. Filter by Company Name
                        TextConstraint::make('company_name')
                            ->label('نام شرکت')
                            ->icon('heroicon-m-building-office-2'),


                        // 11. Filter by State (if you have state relationship)
                        RelationshipConstraint::make('state')
                            ->label('استان')
                            ->icon('heroicon-m-map-pin')
                            ->emptyable()
                            ->selectable(
                                IsRelatedToOperator::make()
                                    ->titleAttribute('name')
                                    ->searchable()
                                    ->multiple()
                                    ->getSearchResultsUsing(function (string $search = null) {
                                        return \App\Models\State::query()
                                            ->when($search, function ($query) use ($search) {
                                                $query->where('name', 'like', "%{$search}%");
                                            })
                                            ->limit(50)
                                            ->pluck('name', 'id');
                                    })
                                    ->getOptionLabelUsing(function ($value): string {
                                        return \App\Models\State::find($value)?->name ?? $value;
                                    }),
                            ),

                        // 12. Filter by City (if you have city relationship)




                    ])->visible(function (Company $record) {
                        $user = auth()->user();

                        // For reviewer role users, ensure they can only transfer companies assigned to them
                        if ($user->isSuperAdmin()) {
                            return true;
                        }
                        return false;
                    }),
            ])

            ->filtersFormWidth(MaxWidth::FourExtraLarge)
            ->filtersLayout(FiltersLayout::AboveContentCollapsible)
            ->persistFiltersInSession()
            ->filtersTriggerAction(
                fn(Action $action) => $action
                    ->button()
                    ->label('جستجوی شرکتها'),
            )
            ->actions([
                ActionGroup::make([
                    Tables\Actions\Action::make('generate_report')
                        ->label('گزارش پرونده')
                        ->icon('heroicon-o-document-text')
                        ->action(function (Company $record) {
                            // Logic to generate the report
                            return static::generateCompanyReport($record);
                        })
                        ->requiresConfirmation()
                        ->color('success'),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\ViewAction::make(),

                    Tables\Actions\DeleteAction::make()->hidden()->iconButton(),

                    Tables\Actions\Action::make('addNote')
                        ->label(__('company.fields.addNote'))
                        ->icon('heroicon-o-chat-bubble-bottom-center-text')
                        ->form([
                            Forms\Components\Textarea::make('notes')
                                ->label(__('company.fields.review_notes'))
                                ->placeholder('Add notes about this company review')
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->action(function (Company $record, array $data): void {
                            $record->addReviewLog(
                                actionType: 'note',
                                notes: $data['notes']
                            );

                            Notification::make()
                                ->title('Review note added successfully')
                                ->success()
                                ->send();
                        }),
                    Tables\Actions\Action::make('transferReview')
                        ->label(__('company.fields.transfer_review'))
                        ->icon('heroicon-o-arrows-right-left')
                        ->visible(function (Company $record) {
                            $user = auth()->user();

                            // Only SuperAdmin can make the first transfer
                            if ($record->transferHistories()->count() === 0 && !$user->isSuperAdmin()) {
                                return false;
                            }

                            // For reviewer role users, ensure they can only transfer companies assigned to them
                            if ($user->isReviewer() && $record->supervisor_id !== $user->id) {
                                return false;
                            }

                            // For Broker role users, ensure they can only transfer companies assigned to them
                            if ($user->isBrokerUser()) {
                                return true;
                            }

                            return true;
                        })
                        ->form(function (Company $record) {
                            $user = auth()->user();
                            $userOptions = [];

                            if ($user->isSuperAdmin()) {
                                // SuperAdmin can transfer to other superadmins or broker users

                                // 1. Group: کاربران ارشد (SuperAdmins)
                                $superAdmins = User::where('id', '!=', $user->id)
                                    ->whereHas('roles', function ($query) {
                                        $query->where('slug', 'superadmin');
                                    })
                                    ->get()
                                    ->mapWithKeys(function ($user) {
                                        return [$user->id => "{$user->name} - {$user->user_title}"];
                                    })
                                    ->toArray();

                                if (!empty($superAdmins)) {
                                    $userOptions['کاربران ارشد'] = $superAdmins;
                                }

                                // 2. Group: کارگزاران (Brokers)
                                $brokers = User::where('id', '!=', $user->id)
                                    ->whereHas('roles', function ($query) {
                                        $query->where('slug', 'broker');
                                    })
                                    ->get()
                                    ->mapWithKeys(function ($user) {
                                        return [$user->id => "{$user->name} - {$user->user_title}"];
                                    })
                                    ->toArray();

                                if (!empty($brokers)) {
                                    $userOptions['کارگزاران'] = $brokers;
                                }

                                // 3. Group: ارزیابان - grouped by parent (supervisor) and product group
                                $reviewers = User::where('id', '!=', $user->id)
                                    ->whereHas('roles', function ($query) {
                                        $query->where('slug', 'review');
                                    })
                                    ->with(['parent', 'productGroups'])
                                    ->get();

                                // Group reviewers by their parent (supervisor) and product groups
                                $groupedReviewers = $reviewers->groupBy(function ($reviewer) {
                                    $parentName = $reviewer->parent ? $reviewer->parent->name : 'بدون سرپرست';

                                    $productGroupNames = $reviewer->productGroups->map(function ($productGroup) {
                                        return $productGroup->getFullNameAttribute();
                                    })->implode(', ');

                                    $productGroupNames = $productGroupNames ?: 'بدون گروه محصول';

                                    return "ارزیابان - {$parentName} - {$productGroupNames}";
                                });

                                foreach ($groupedReviewers as $groupName => $reviewers) {
                                    $reviewerOptions = $reviewers->mapWithKeys(function ($reviewer) {
                                        return [$reviewer->id => "{$reviewer->name} - {$reviewer->user_title}"];
                                    })->toArray();

                                    if (!empty($reviewerOptions)) {
                                        $userOptions[$groupName] = $reviewerOptions;
                                    }
                                }
                            } elseif ($user->isReviewer()) {
                                // NEW LOGIC: Find the ORIGINAL SuperAdmin who started the transfer chain
                                $originalSuperAdmin = self::findOriginalSuperAdminForCompany($record);

                                // Rule 1: Add the ORIGINAL SuperAdmin who started the transfer chain
                                if ($originalSuperAdmin) {
                                    $userOptions['کاربر ارشد اصلی'] = [
                                        $originalSuperAdmin->id => "{$originalSuperAdmin->name} - {$originalSuperAdmin->user_title} (انتقال دهنده اصلی)"
                                    ];
                                }

                                // Rule 2: Get reviewers in the same product group(s) under the SAME original SuperAdmin
                                $userProductGroupIds = $user->productGroups->pluck('id')->toArray();

                                if (!empty($userProductGroupIds) && $originalSuperAdmin) {
                                    // Get other reviewers who:
                                    // 1. Are not the current user
                                    // 2. Are under the same original SuperAdmin
                                    // 3. Share at least one product group with the current user
                                    // 4. Are currently in the transfer chain for this company OR are siblings
                                    $eligibleReviewers = User::where('id', '!=', $user->id)
                                        ->whereHas('roles', function ($query) {
                                            $query->where('slug', 'review');
                                        })
                                        ->where('parent_id', $originalSuperAdmin->id) // Same original supervisor
                                        ->whereHas('productGroups', function ($query) use ($userProductGroupIds) {
                                            $query->whereIn('product_group_id', $userProductGroupIds);
                                        })
                                        ->with(['productGroups'])
                                        ->get();

                                    // ADDITIONAL RULE: Include reviewers who are in the transfer chain
                                    $reviewersInTransferChain = self::getReviewersInTransferChain($record, $originalSuperAdmin);

                                    // Merge eligible reviewers with those in transfer chain
                                    $allEligibleReviewers = $eligibleReviewers->merge($reviewersInTransferChain)->unique('id');

                                    if ($allEligibleReviewers->isNotEmpty()) {
                                        // Group reviewers by their status and product groups
                                        $groupedReviewers = $allEligibleReviewers->groupBy(function ($reviewer) use ($record) {
                                            $productGroupNames = $reviewer->productGroups->map(function ($productGroup) {
                                                return $productGroup->getFullNameAttribute();
                                            })->implode(', ');

                                            // Check if this reviewer is in the transfer chain
                                            $isInChain = $record->transferHistories()
                                                ->where(function ($query) use ($reviewer) {
                                                    $query->where('from_user_id', $reviewer->id)
                                                        ->orWhere('to_user_id', $reviewer->id);
                                                })->exists();

                                            $status = $isInChain ? 'ارزیابان در زنجیره' : 'ارزیابان همکار';

                                            return "{$status} - {$productGroupNames}";
                                        });

                                        foreach ($groupedReviewers as $groupName => $reviewers) {
                                            $reviewerOptions = $reviewers->mapWithKeys(function ($reviewer) {
                                                return [$reviewer->id => "{$reviewer->name} - {$reviewer->user_title}"];
                                            })->toArray();

                                            if (!empty($reviewerOptions)) {
                                                $userOptions[$groupName] = $reviewerOptions;
                                            }
                                        }
                                    }
                                }
                            }

                            return [
                                Select::make('admin_id')
                                    ->native(false)
                                    ->searchable(true)
                                    ->label(__('company.fields.transfer_to_admin'))
                                    ->options($userOptions)
                                    ->required()
                                    ->placeholder(
                                        $user->isReviewer() && empty($userOptions) ?
                                            'هیچ گزینه انتقال مجاز موجود نیست' :
                                            'انتخاب کاربر برای انتقال'
                                    )
                                    ->helperText(
                                        $user->isReviewer() ?
                                            'می‌توانید به کاربر ارشد اصلی، ارزیابان همکار در همان گروه محصول، یا ارزیابان در زنجیره انتقال دهید' :
                                            'از کاربران موجود انتخاب کنید'
                                    ),
                                Textarea::make('notes')
                                    ->label(__('company.fields.transfer_admin_notes'))
                                    ->placeholder('درج پیام برای ناظر')
                                    ->required()
                            ];
                        })

                        ->action(function (Company $record, array $data): void {
                            // Store the current supervisor information for logging
                            $oldSupervisorId = $record->supervisor_id;
                            $targetUser = User::find($data['admin_id']);
                            $currentUser = auth()->user();
                            $oldSupervisorName = $record->supervisor ? $record->supervisor->name : 'تخصیص داده نشده';

                            if (!$targetUser) {
                                Notification::make()
                                    ->title(__('company.messages.transfer_failed'))
                                    ->body(__('company.messages.user_not_found'))
                                    ->danger()
                                    ->send();
                                return;
                            }

                            DB::beginTransaction();

                            try {
                                // Create transfer history
                                $record->transferHistories()->create([
                                    'from_user_id' => $currentUser->id,
                                    'to_user_id' => $targetUser->id,
                                    'notes' => $data['notes'] ?? null,
                                    'transferred_at' => now(),
                                ]);

                                // Update the company supervisor
                                $record->update([
                                    'supervisor_id' => $data['admin_id'],
                                    'status' => 'review',
                                ]);

                                // Determine the correct panel for the target user
                                $panelId = 'admin'; // Default to admin panel
                                if ($targetUser->hasRole('reviewer')) {
                                    $panelId = 'user'; // User panel for reviewers
                                }

                                // Create notification for the target user with correct route
                                $notification = Notification::make()
                                    ->title(__('notifications.company_transferred.title'))
                                    ->icon('heroicon-o-building-office-2')
                                    ->body(__('notifications.company_transferred.body', [
                                        'company_name' => $record->company_name,
                                        'from_user' => $currentUser->name,
                                        'notes' => $data['notes'] ? ': ' . $data['notes'] : ''
                                    ]))
                                    ->actions([
                                        \Filament\Notifications\Actions\Action::make('view')
                                            ->label(__('notifications.view_company'))
                                            ->button()
                                            ->visible(function (Company $record) {
                                                $user = auth()->user();

                                                // Only SuperAdmin can make the first transfer
                                                if ($user->isSuperAdmin()) {
                                                    return false;
                                                }

                                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                                if ($user->isReviewer()) {
                                                    return true;
                                                }

                                                // For Broker role users, ensure they can only transfer companies assigned to them
                                                if ($user->isBrokerUser()) {
                                                    return true;
                                                }

                                                return true;
                                            })
                                            ->url(route("filament.{$panelId}.resources.companies.view", ['record' => $record->id]))
                                            ->markAsRead(),
                                        \Filament\Notifications\Actions\Action::make('dismiss')
                                            ->label(__('notifications.dismiss'))
                                            ->close()
                                    ])
                                    ->getDatabaseMessage();

                                // Send notification to target user's database
                                $targetUser->notifications()->create([
                                    'id' => \Illuminate\Support\Str::uuid(),
                                    'type' => 'App\Notifications\CompanyTransferredNotification',
                                    'data' => $notification,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                DB::commit();

                                // Success notification for current user
                                Notification::make()
                                    ->title(__('company.messages.transfer_successful'))
                                    ->body(__('company.messages.company_transferred_to', [
                                        'user_name' => $targetUser->name,
                                        'company_name' => $record->company_name
                                    ]))
                                    ->success()
                                    ->actions([
                                        \Filament\Notifications\Actions\Action::make('view_company')
                                            ->label(__('company.actions.view_company'))
                                            ->url(static::getUrl('view', ['record' => $record]))
                                            ->button(),
                                    ])
                                    ->send();
                            } catch (\Exception $e) {
                                DB::rollBack();

                                \Log::error('Company transfer failed', [
                                    'company_id' => $record->id,
                                    'from_user_id' => $currentUser->id,
                                    'to_user_id' => $targetUser->id,
                                    'error' => $e->getMessage()
                                ]);

                                Notification::make()
                                    ->title(__('company.messages.transfer_failed'))
                                    ->body(__('company.messages.transfer_error'))
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Tables\Actions\Action::make('updateStatus')
                        ->label('تغییر وضعیت درخواست')
                        ->icon('heroicon-o-flag')
                        ->visible(function (Company $record) {
                            $user = auth()->user();

                            // For reviewer role users, ensure they can only transfer companies assigned to them
                            if ($user->isReviewer() && $record->supervisor_id !== $user->id) {
                                return true;
                            }

                            // For Broker role users, ensure they can only transfer companies assigned to them
                            if ($user->isBrokerUser()) {
                                return false;
                            }

                            return true;
                        })
                        ->form([
                            Forms\Components\Select::make('status')
                                ->label('وضعیت درخواست')
                                ->native(false)
                                ->options([
                                    'pending' => 'در انتظار تایید',
                                    'approved' => 'تأیید شده',
                                    'review' => 'در انتظار بررسی',
                                    'rejected' => 'رد شده',
                                ])
                                ->required(),
                            Forms\Components\Textarea::make('notes')
                                ->label('توضیحات')
                                ->placeholder('جزییات تغییر وضعیت شرکت را درج نمایید.')
                                ->required()
                        ])
                        ->action(function (Company $record, array $data): void {
                            $oldStatus = $record->status;
                            // Update the company status
                            $record->update([
                                'status' => $data['status'],
                            ]);

                            // Create history record
                            $record->addReviewLog(
                                actionType: 'status_change',
                                notes: $data['notes'],
                                oldValue: $oldStatus ?? 'New',
                                newValue: $data['status']
                            );

                            Notification::make()
                                ->title('تغییر وضعیت درخواست با موفقیت انجام شد')
                                ->success()
                                ->send();
                        }),



                ])

            ])
            ->headerActions([
                Tables\Actions\ExportAction::make()
                    ->exporter(CompanyExportV2::class)
                    ->label('دریافت خروجی شرکت‌ها')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->columnMapping(false)
                    ->formats([
                        \Filament\Actions\Exports\Enums\ExportFormat::Xlsx,
                        \Filament\Actions\Exports\Enums\ExportFormat::Csv,
                    ])
                    ->fileName(fn() => 'companies-export-' . now()->format('Y-m-d-H-i-s'))
                    ->maxRows(50000)
                    ->chunkSize(1000)
                    ->fileDisk('public')
                    ->before(function () {
                        Log::info('CompanyExport: Export initiated by user', [
                            'user_id' => auth()->id(),
                            'timestamp' => now()
                        ]);
                    })
                    ->after(function () {
                        Log::info('CompanyExport: Export action completed', [
                            'user_id' => auth()->id(),
                            'timestamp' => now()
                        ]);
                    })
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])->button(),
            ]);
    }


    /**
     * Handle custom export action - Simplified version
     */
    protected static function handleCustomExport(array $data): void
    {
        try {
            $user = auth()->user();

            // Validate required data
            if (empty($data['export_columns']) || !is_array($data['export_columns'])) {
                Notification::make()
                    ->title('خطا در تنظیمات خروجی')
                    ->body('لطفاً حداقل یک ستون برای خروجی انتخاب کنید.')
                    ->danger()
                    ->send();
                return;
            }

            // Build the basic query
            $query = static::getEloquentQuery();

            // Get total count
            $totalRows = $query->count();

            if ($totalRows === 0) {
                Notification::make()
                    ->title('هیچ داده‌ای برای خروجی یافت نشد')
                    ->warning()
                    ->send();
                return;
            }

            // Create file name
            $format = $data['export_format'] ?? 'xlsx';
            $fileName = 'companies_export_' . now()->format('Y_m_d_H_i_s') . '.' . $format;

            // Simple SQL query - get all visible companies
            $selectedColumns = $data['export_columns'];

            // Build SQL query manually to avoid issues
            $queryBuilder = static::getEloquentQuery();
            $sql = $queryBuilder->toSql();
            $bindings = $queryBuilder->getBindings();

            // Create export record
            $export = Export::create([
                'completed_at' => null,
                'file_disk' => config('filament.default_filesystem_disk', 'local'),
                'file_name' => $fileName,
                'exporter' => CustomCompanyExportJob::class,
                'processed_rows' => 0,
                'total_rows' => $totalRows,
                'successful_rows' => 0,
                'user_id' => $user->id,
            ]);

            // Dispatch export job with simple parameters
            CustomCompanyExportJob::dispatch(
                $export->id,
                $user->id,
                $sql,
                $bindings,
                $fileName,
                $selectedColumns,
                $format
            );

            Notification::make()
                ->title('خروجی در حال پردازش است')
                ->body("فایل {$fileName} در حال آماده‌سازی است. این فرآیند ممکن است چند دقیقه طول بکشد.")
                ->success()
                ->persistent()
                ->send();
        } catch (\Exception $e) {
            Log::error('Export failed in CompanyResource - Simplified', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'data' => $data,
            ]);

            Notification::make()
                ->title('خطا در ایجاد خروجی')
                ->body('لطفاً دوباره تلاش کنید: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * Find the original SuperAdmin who started the transfer chain for this company
     */
    private static function findOriginalSuperAdminForCompany(Company $company): ?User
    {
        // Get the EARLIEST transfer in the company's history (the first transfer)
        $firstTransfer = $company->transferHistories()
            ->with(['fromUser.roles'])
            ->orderBy('transferred_at', 'asc') // Get the EARLIEST transfer
            ->first();

        if ($firstTransfer && $firstTransfer->fromUser->isSuperAdmin()) {
            return $firstTransfer->fromUser;
        }

        // Fallback: If no transfer history, check current supervisor
        if ($company->supervisor && $company->supervisor->isSuperAdmin()) {
            return $company->supervisor;
        }

        return null;
    }

    /**
     * Get all reviewers who have been in the transfer chain for this company
     */
    private static function getReviewersInTransferChain(Company $company, User $originalSuperAdmin): Collection
    {
        // Get all transfers for this company
        $allTransfers = $company->transferHistories()
            ->with(['fromUser.roles', 'toUser.roles', 'fromUser.productGroups', 'toUser.productGroups'])
            ->orderBy('transferred_at', 'asc')
            ->get();

        $reviewersInChain = collect();

        foreach ($allTransfers as $transfer) {
            // Add the 'from' user if they're a reviewer under the original SuperAdmin
            if (
                $transfer->fromUser->isReviewer() &&
                $transfer->fromUser->parent_id === $originalSuperAdmin->id
            ) {
                $reviewersInChain->push($transfer->fromUser);
            }

            // Add the 'to' user if they're a reviewer under the original SuperAdmin
            if (
                $transfer->toUser->isReviewer() &&
                $transfer->toUser->parent_id === $originalSuperAdmin->id
            ) {
                $reviewersInChain->push($transfer->toUser);
            }
        }

        return $reviewersInChain->unique('id');
    }


    /**
     * Apply filters to query (customize based on your actual filters)
     */
    protected static function applyFiltersToQuery(Builder $query, array $filters): Builder
    {
        // Example filter applications - customize based on your actual filters
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['conference_id'])) {
            $query->where('conference_id', $filters['conference_id']);
        }

        if (!empty($filters['created_from'])) {
            $query->where('created_at', '>=', $filters['created_from']);
        }

        if (!empty($filters['created_until'])) {
            $query->where('created_at', '<=', $filters['created_until']);
        }

        // Add more filter applications as needed

        return $query;
    }


    public static function getRelations(): array
    {
        return [
            RelationGroup::make('دارایی هایی مرتبط', [
                ReviewLogsRelationManager::class,
                TransferHistoriesRelationManager::class,
            ]),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
            'view' => Pages\ViewCompany::route('/{record}'),
        ];
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.company_group');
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

    /**
     * Get the navigation badge for this resource.
     */
    public static function getNavigationBadge(): ?string
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery();

        // Apply filtering based on user role
        if ($user->isReviewer()) {
            $query->where(function ($q) use ($user) {
                $q->whereIn(
                    'conference_id',
                    $user->reviewingConferences()->pluck('conferences.id')
                )->orWhere('supervisor_id', $user->id); // Include companies assigned to this reviewer
            });
        } elseif ($user->isAdmin()) {
            $query->whereHas('conference', function ($q) use ($user) {
                $q->where('state_id', $user->state_id);
            });
        } elseif ($user->isBrokerUser()) {
            $query->whereHas('conference', function ($q) use ($user) {
                $q->where('supervisor_id', $user->id);
            });
        }

        return (string) $query->count();
    }


    public static function getBadge(): ?string
    {
        $user = auth()->user();

        // For superadmin, show total count of all companies
        if ($user->isSuperAdmin()) {
            return (string) static::getModel()::count();
        }

        // For admin, show count of companies in their state's conferences
        if ($user->isAdmin()) {
            return (string) static::getModel()::whereHas('conference', function ($query) use ($user) {
                $query->where('state_id', $user->state_id);
            })->count();
        }

        // For reviewer, show count of companies in their assigned conferences only
        if ($user->isReviewer()) {
            return (string) static::getModel()::whereIn(
                'conference_id',
                $user->reviewingConferences()->pluck('conferences.id')
            )->count();
        }

        return null;
    }

    public static function canView(Model $record): bool
    {
        $user = auth()->user();

        // SuperAdmin can view all companies
        if ($user->isSuperAdmin()) {
            return true;
        }
        // SuperAdmin can view all companies
        if ($user->isBrokerUser()) {
            return true;
        }

        // Admin can view companies in their state's conferences
        if ($user->isAdmin()) {
            return $record->conference && $record->conference->state_id === $user->state_id;
        }


        // Reviewer can view companies in their assigned conferences
        // or companies they supervise
        if ($user->isReviewer()) {
            // Check if reviewer is the supervisor
            $isSupervisor = $record->supervisor_id === $user->id;

            return $isSupervisor;
        }

        return false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('edit-super-admin');
    }


    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-super-admin');
    }

    /**
     * Hide this resource from broker users in navigation by default
     * Broker users will access companies through a separate interface
     */
    public static function shouldRegisterNavigation(): bool
    {

        return true;
    }


    /**
     * Control which users can access this resource
     */
    public static function canViewAny(): bool
    {
        return true;
    }

    // Define the report generation logic
    public static function generateCompanyReport(Company $company)
    {
        // Eager load relationships (same as before)
        $company = $company->load([
            'productGroup' => function ($query) {
                $query->select('id', 'name');
            },
            'state' => function ($query) {
                $query->select('id', 'name');
            },
            'conference' => function ($query) {
                $query->select('id', 'name');
            },
            'user' => function ($query) {
                $query->select('id', 'name');
            },
            'supervisor' => function ($query) {
                $query->select('id', 'name');
            },
        ]);

        $companyData = $company->toArray();
        $awardIndicators = $company->awardIndicators()
            ->withPivot(['total_score', 'question_answers', 'notes'])
            ->get()
            ->map(function ($indicator) {
                return [
                    'title' => $indicator->title,
                    'description' => $indicator->description,
                    'status' => $indicator->status,
                    'total_score' => $indicator->pivot->total_score,
                    'question_answers' => $indicator->pivot->question_answers,
                    'notes' => $indicator->pivot->notes,
                ];
            })->toArray();
        $certificateIndicators = $company->certificateIndicators()
            ->withPivot(['total_score', 'question_answers', 'notes'])
            ->get()
            ->map(function ($indicator) {
                return [
                    'title' => $indicator->title,
                    'description' => $indicator->description,
                    'status' => $indicator->status,
                    'total_score' => $indicator->pivot->total_score,
                    'question_answers' => $indicator->pivot->question_answers,
                    'notes' => $indicator->pivot->notes,
                ];
            })->toArray();
        $reportData = [
            'company' => $companyData,
            'award_indicators' => $awardIndicators,
            'certificate_indicators' => $certificateIndicators,
        ];

        // Generate PDF with mpdf
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'Vazirmatn',
            'fontDir' => [public_path('fonts/')],
            'fontdata' => [
                'vazirmatn' => [
                    'R' => 'Vazir-Medium.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75,
                ],
            ],
            'default_font_size' => 14,
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);
        $mpdf->WriteHTML(view('reports.company', $reportData)->render());
        return response()->streamDownload(function () use ($mpdf, $company) {
            $mpdf->Output('company-report-' . $company->slug . '.pdf', 'I');
        }, 'company-report-' . $company->slug . '.pdf');
    }
}
