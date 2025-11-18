<?php

namespace App\Filament\Company\Resources\CompanyResource\Pages;

use App\Filament\Company\Resources\CompanyResource as ResourcesCompanyResource;
use App\Filament\Resources\CompanyResource;
use App\Filament\Resources\CompanyResource\RelationManagers\ReviewLogsRelationManager;
use App\Filament\Resources\CompanyResource\RelationManagers\TransferHistoriesRelationManager;
use App\Models\CertificateIndicator;
use App\Models\Company;
use Filament\Facades\Filament;
use Filament\Infolists\Components\Fieldset;
use Filament\Resources\Pages\ViewRecord;

use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Tabs;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Notifications\Notification;

class ViewCompany extends ViewRecord
{
    protected static string $resource = ResourcesCompanyResource::class;




    protected function getHeaderActions(): array
    {


        return [
            // Your existing actions


        ];
    }

    public function infolist(infolist $infolist): infolist
    {

        $company = $this->getRecord();
        $productGroupId = $company->product_group_id;

        return $infolist
            ->schema([
                Tabs::make('company_info')
                    ->columnSpanFull()
                    ->tabs([
                        Tabs\Tab::make('company_info')
                            ->icon('heroicon-m-document')
                            ->label(__('company.table.view_company_info'))
                            ->schema([
                                Fieldset::make(__('company.fields.basic_info'))
                                    ->schema([
                                        TextEntry::make('company_name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->company_name) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.name')),
                                        TextEntry::make('ceo_name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->ceo_name) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.ceo_name')),
                                        TextEntry::make('ceo_tel')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->ceo_tel) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.ceo_tel')),
                                        TextEntry::make('ceo_fax')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->ceo_fax) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.ceo_fax')),
                                        TextEntry::make('bio')
                                            ->default(__('company.table.no_provide'))
                                            ->html()
                                            ->label(__('company.fields.bio')),
                                    ])->columns(4),
                                Fieldset::make(__('company.fields.address_info'))
                                    ->schema([
                                        TextEntry::make('state.name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->state) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.province')),
                                        TextEntry::make('address_factory')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->address_factory) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.address_factory')),
                                        TextEntry::make('address_office')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->address_office) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.address_office')),
                                        TextEntry::make('tel_factory')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->tel_factory) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.tel_factory')),
                                        TextEntry::make('fax')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->fax) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.fax')),
                                        TextEntry::make('website')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->website) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.website')),
                                        TextEntry::make('postal_code')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->postal_code) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.postal_code')),
                                    ])->columns(4),
                                Fieldset::make(__('company.fields.product_info'))
                                    ->schema([
                                        TextEntry::make('goods_name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->goods_name) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.goods_name')),
                                        TextEntry::make('brand_name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->brand_name) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.brand_name')),
                                        TextEntry::make('productGroup.name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->productGroup) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.product_group')),

                                    ])->columns(3),
                                Fieldset::make(__('company.fields.legal_info'))
                                    ->schema([
                                        TextEntry::make('licensing_authority')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->licensing_authority) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.licensing_authority')),
                                        TextEntry::make('operating_license_number')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->operating_license_number) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.operating_license_number')),
                                        TextEntry::make('hygiene_license_number')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->hygiene_license_number) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.hygiene_license_number')),
                                        TextEntry::make('registration_location')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->registration_location) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.registration_location')),
                                        TextEntry::make('registration_date')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->registration_date) ? 'danger' : 'gray';
                                            })
                                            ->jalaliDate()
                                            ->label(__('company.fields.registration_date')),
                                        TextEntry::make('staff_member')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->staff_member) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.staff_member')),
                                        TextEntry::make('distribution_type')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->distribution_type) ? 'danger' : 'gray';
                                            })

                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'distribution_type_companies' => __('company.fields.distribution_type_companies'),
                                                'distribution_type_self' => __('company.fields.distribution_type_self'),
                                                'distribution_type_agents' => __('company.fields.distribution_type_agents'),
                                                'distribution_type_retails' => __('company.fields.distribution_type_retails'),
                                                'distribution_type_others' => __('company.fields.distribution_type_others'),

                                                default => __('company.table.no_provide'),
                                            })
                                            ->label(__('company.fields.distribution_type')),

                                        TextEntry::make('distribution_type_others_names')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->distribution_type_others_names) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.distribution_type_others_names')),

                                    ])->columns(3),
                                Fieldset::make(__('company.fields.distribution_area_title'))
                                    ->schema([
                                        TextEntry::make('distribution_area')
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                '10_to_20' => __('company.fields.distribution_area_1'),
                                                '20_to_more' => __('company.fields.distribution_area_2'),

                                                default => __('company.table.no_provide'),
                                            })
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->distribution_area) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.distribution_area')),
                                        TextEntry::make('distribution_area_names')

                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->distribution_area_names) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.distribution_area_names')),


                                    ])->columns(2),
                                Fieldset::make(__('company.fields.stock_info'))
                                    ->schema([
                                        TextEntry::make('stock_private')
                                            ->suffix('%')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->stock_private) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.stock_private')),
                                        TextEntry::make('stock_cooperative')
                                            ->suffix('%')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->stock_cooperative) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.stock_cooperative')),
                                        TextEntry::make('stock_gov')
                                            ->suffix('%')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->stock_gov) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.stock_gov')),
                                        TextEntry::make('stock_other')
                                            ->suffix('%')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->stock_other) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.stock_other')),


                                    ])->columns(4),
                                Fieldset::make(__('company.fields.production_1402_label'))
                                    ->schema([
                                        TextEntry::make('production_1402_rate')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->production_1402_rate) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.production_1402_rate')),
                                        TextEntry::make('nominal_production_capacity')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->nominal_production_capacity) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.nominal_production_capacity')),
                                        TextEntry::make('export_volume')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->export_volume) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.export_volume')),
                                        TextEntry::make('export_value')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->export_value) ? 'danger' : 'gray';
                                            })
                                            ->suffix('ریال')
                                            ->label(__('company.fields.export_value')),
                                        TextEntry::make('income_forecast_year')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->income_forecast_year) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.income_forecast_year')),
                                        TextEntry::make('income_realization_rate')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->income_realization_rate) ? 'danger' : 'gray';
                                            })
                                            ->suffix(__('company.fields.income_realization_rate_suffix'))
                                            ->label(__('company.fields.income_realization_rate')),
                                        TextEntry::make('financial_loss')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->financial_loss) ? 'danger' : 'gray';
                                            })
                                            ->suffix(__('company.fields.financial_loss_suffix'))
                                            ->label(__('company.fields.financial_loss')),
                                        TextEntry::make('join_ngo')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->join_ngo) ? 'danger' : 'gray';
                                            })
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'yes' => __('company.fields.yes'),
                                                'no' => __('company.fields.no'),
                                                default => __('company.table.no_provide'),
                                            })
                                            ->label(__('company.fields.join_ngo')),
                                        TextEntry::make('join_ngo_name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->join_ngo_name) ? 'danger' : 'gray';
                                            })
                                            ->label(__('company.fields.join_ngo_name')),
                                        TextEntry::make('stock_exchange')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->stock_exchange) ? 'danger' : 'gray';
                                            })
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'status_ok' => __('company.fields.stock_status_ok'),
                                                'status_nok' => __('company.fields.stock_status_nok'),
                                                'status_unknown' => __('company.fields.stock_status_unknown'),

                                                default => __('company.table.no_provide'),
                                            })
                                            ->label(__('company.fields.stock_exchange')),


                                    ])->columns(3),
                                Fieldset::make(__('company.fields.after_sales_title'))
                                    ->schema([
                                        TextEntry::make('after_sales')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->stock_exchange) ? 'danger' : 'gray';
                                            })->label(__('company.fields.after_sales')),
                                        TextEntry::make('after_sales_units_names')
                                            ->label(__('company.fields.after_sales_units_names')),

                                        TextEntry::make('warranty_own')
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'warranty_type1' => __('company.fields.warranty_type1'),
                                                'warranty_type2' => __('company.fields.warranty_type2'),
                                                'warranty_type3' => __('company.fields.warranty_type3'),
                                                'warranty_type4' => __('company.fields.warranty_type4'),
                                                'warranty_type5' => __('company.fields.warranty_type5'),

                                                default => __('company.table.no_provide'),
                                            })
                                            ->label(__('company.fields.customer_warranty_type_header')),
                                        TextEntry::make('warranty_type_other')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->stock_exchange) ? 'danger' : 'gray';
                                            })->label(__('company.fields.warranty_type_other')),
                                    ])->columns(4),

                                Fieldset::make(__('company.fields.customer_feedback_type_section'))
                                    ->schema([
                                        TextEntry::make('customer_feedback_type')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->customer_feedback_type) ? 'danger' : 'gray';
                                            })
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'feedback_type1' => __('company.fields.feedback_type1'),
                                                'feedback_type2' => __('company.fields.feedback_type2'),
                                                'feedback_type3' => __('company.fields.feedback_type3'),
                                                'feedback_type4' => __('company.fields.feedback_type4'),
                                                default => __('company.table.no_provide'),
                                            })->label(__('company.fields.customer_feedback_type_title')),
                                        TextEntry::make('feedback_other_name')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->feedback_other_name) ? 'danger' : 'gray';
                                            })->label(__('company.fields.feedback_other_name')),

                                    ])->columns(4),
                                Fieldset::make(__('company.fields.interaction_customers_type_header'))
                                    ->schema([
                                        TextEntry::make('interaction_customers_type')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->interaction_customers_type) ? 'danger' : 'gray';
                                            })
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'feedback_type1' => __('company.fields.yes'),
                                                'feedback_type2' => __('company.fields.no'),
                                                default => __('company.table.no_provide'),
                                            })->label(__('company.fields.interaction_customers_type')),
                                        TextEntry::make('interaction_customers_year')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->interaction_customers_year) ? 'danger' : 'gray';
                                            })->label(__('company.fields.interaction_customers_year')),
                                        TextEntry::make('interaction_customers_info')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->interaction_customers_info) ? 'danger' : 'gray';
                                            })->label(__('company.fields.interaction_customers_info')),

                                        TextEntry::make('customer_feedback_validator')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->customer_feedback_validator) ? 'danger' : 'gray';
                                            })->label(__('company.fields.customer_feedback_validator')),

                                    ])->columns(4),


                                Fieldset::make(__('company.fields.customer_complaints_header'))
                                    ->schema([
                                        TextEntry::make('customer_complaints')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->customer_complaints) ? 'danger' : 'gray';
                                            })
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'customer_complaints1' => __('company.fields.customer_complaints1'),
                                                'customer_complaints2' => __('company.fields.customer_complaints2'),
                                                'customer_complaints3' => __('company.fields.customer_complaints3'),
                                                'customer_complaints4' => __('company.fields.customer_complaints4'),
                                                default => __('company.table.no_provide'),
                                            })->label(__('company.fields.customer_complaints')),
                                        TextEntry::make('customer_complaints_other')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->customer_complaints_other) ? 'danger' : 'gray';
                                            })->label(__('company.fields.customer_complaints_other')),
                                    ])->columns(4),
                                Fieldset::make(__('company.fields.price_changes_header'))
                                    ->schema([
                                        TextEntry::make('price_changes')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->price_changes) ? 'danger' : 'gray';
                                            })
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'yes' => __('company.fields.yes'),
                                                'no' => __('company.fields.no'),
                                                default => __('company.table.no_provide'),
                                            })->label(__('company.fields.price_changes_title')),
                                        TextEntry::make('price_changes_1402_rate')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->price_changes_1402_rate) ? 'danger' : 'gray';
                                            })->label(__('company.fields.price_changes_1402_rate')),

                                        TextEntry::make('price_changes_1403_rate')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->price_changes_1403_rate) ? 'danger' : 'gray';
                                            })->label(__('company.fields.price_changes_1403_rate')),

                                    ])->columns(4),


                                Fieldset::make(__('company.fields.certification_info'))
                                    ->schema([
                                        TextEntry::make('required_license')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->required_license) ? 'danger' : 'gray';
                                            })
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'yes' => __('company.fields.yes'),
                                                'no' => __('company.fields.no'),
                                                default => __('company.table.no_provide'),
                                            })->label(__('company.fields.required_license')),

                                        TextEntry::make('standard_certificate_number')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->standard_certificate_number) ? 'danger' : 'gray';
                                            })->label(__('company.fields.standard_certificate_number')),

                                        TextEntry::make('is_own_iso')
                                            ->default(__('company.table.no_provide'))
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'own' => __('company.fields.own'),
                                                'not_own' => __('company.fields.not_own'),
                                                default => __('company.table.no_provide'),
                                            })
                                            ->color(function ($state, $record) {
                                                return empty($record->is_own_iso) ? 'danger' : 'gray';
                                            })->label(__('company.fields.is_own_iso')),

                                        TextEntry::make('environmental_certificate')
                                            ->default(__('company.table.no_provide'))
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'own' => __('company.fields.own'),
                                                'not_own' => __('company.fields.not_own'),
                                                default => __('company.table.no_provide'),
                                            })
                                            ->color(function ($state, $record) {
                                                return empty($record->environmental_certificate) ? 'danger' : 'gray';
                                            })->label(__('company.fields.environmental_certificate')),

                                        TextEntry::make('quality_certificate')
                                            ->default(__('company.table.no_provide'))
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'own' => __('company.fields.own'),
                                                'not_own' => __('company.fields.not_own'),
                                                default => __('company.table.no_provide'),
                                            })
                                            ->color(function ($state, $record) {
                                                return empty($record->quality_certificate) ? 'danger' : 'gray';
                                            })->label(__('company.fields.quality_certificate')),

                                        TextEntry::make('others_certificate')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->others_certificate) ? 'danger' : 'gray';
                                            })->label(__('company.fields.others_certificate')),

                                    ])->columns(4),



                                Fieldset::make(__('company.fields.additional_info'))
                                    ->schema([

                                        TextEntry::make('invoice_sales_type')
                                            ->default(__('company.table.no_provide'))
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'invoice_type1' => __('company.fields.invoice_type1'),
                                                'invoice_type2' => __('company.fields.invoice_type2'),
                                                'invoice_type3' => __('company.fields.invoice_type3'),
                                                default => __('company.table.no_provide'),
                                            })
                                            ->color(function ($state, $record) {
                                                return empty($record->invoice_sales_type) ? 'danger' : 'gray';
                                            })->label(__('company.fields.invoice_sales_type')),


                                        TextEntry::make('refer_type')
                                            ->default(__('company.table.no_provide'))
                                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                                'none' => __('company.fields.no_entry'),
                                                'refer_type1' => __('company.fields.refer_type1'),
                                                'refer_type2' => __('company.fields.refer_type2'),
                                                'refer_type3' => __('company.fields.refer_type3'),
                                                'refer_type4' => __('company.fields.refer_type4'),
                                                'refer_type5' => __('company.fields.refer_type5'),
                                                default => __('company.table.no_provide'),
                                            })
                                            ->color(function ($state, $record) {
                                                return empty($record->refer_type) ? 'danger' : 'gray';
                                            })->label(__('company.fields.refer_type_label')),
                                        TextEntry::make('refer_type_other')
                                            ->default(__('company.table.no_provide'))
                                            ->color(function ($state, $record) {
                                                return empty($record->refer_type_other) ? 'danger' : 'gray';
                                            })->label(__('company.fields.refer_type_other')),

                                    ])->columns(3),
                            ]),

                        Tabs\Tab::make('review_info')
                            ->label(__('company.table.review_info'))
                            ->icon('heroicon-m-eye')
                            ->schema([

                                TextEntry::make('status')
                                    ->formatStateUsing(fn(string $state): string => __("company.status_labels.{$state}"))
                                    ->color(fn(string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'reviewing' => 'info',
                                        default => 'gray',
                                    })
                                    ->icon(fn(string $state): string => match ($state) {
                                        'pending' => 'heroicon-o-clock',
                                        'approved' => 'heroicon-o-check-circle',
                                        'reject' => 'heroicon-o-x-circle',
                                        'review' => 'heroicon-o-eye',
                                        default => 'heroicon-o-question-mark-circle',
                                    })
                                    ->label('وضعیت'),
                                TextEntry::make('supervisor.name')
                                    ->label('ارزیاب پرونده')
                                    ->color(
                                        fn($state, $record) =>
                                        empty($record->supervisor_id) ? 'danger' : 'primary'
                                    ),

                            ]),

                        //tab for certificate indicators


                        Tabs\Tab::make('documents')
                            ->label('اسناد شرکت')
                            ->visible(function (Company $record) {
                                $user = auth()->user();

                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isCompanyUser() && $record->status != 'pending') {
                                    return true;
                                }

                                return false;
                            })
                            ->icon('heroicon-m-document')
                            ->schema([
                                ViewEntry::make('documents')
                                    ->label('')
                                    ->view('filament.resources.company-resource.pages.company-documents-tab', [
                                        'company' => $this->getRecord(),
                                    ])

                                    ->columnSpanFull()
                            ]),
                    ])
            ]);
    }



    public function getRelationManagers(): array
    {
        return [
            // Your existing relation managers
            TransferHistoriesRelationManager::class,
            ReviewLogsRelationManager::class,
        ];
    }
}
