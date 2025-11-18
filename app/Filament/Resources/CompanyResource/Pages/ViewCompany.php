<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use App\Filament\Resources\CompanyResource\RelationManagers\ReviewLogsRelationManager;
use App\Filament\Resources\CompanyResource\RelationManagers\TransferHistoriesRelationManager;
use App\Models\AwardIndicator;
use App\Models\CertificateIndicator;
use App\Models\Company;
use App\Models\CompanyEvaluationResponse;
use App\Models\CompanyEvaluationSetting;
use App\Models\User;
use App\Notifications\CompanyTransferredNotification;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Resources\Pages\ViewRecord;

use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Tabs;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Notifications\Notification;
use Filament\Support\Components\ViewComponent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;

class ViewCompany extends ViewRecord
{
    protected static string $resource = CompanyResource::class;




    protected function getHeaderActions(): array
    {


        return [
            // Your existing actions
            Actions\Action::make('addNote')
                ->label(__('company.fields.addNote'))
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->form([
                    Textarea::make('notes')
                        ->label(__('company.fields.review_notes'))
                        ->required()
                        ->columnSpanFull(),
                ])
                ->action(function (array $data): void {
                    $company = $this->getRecord();

                    $company->addReviewLog(
                        actionType: 'note',
                        notes: $data['notes']
                    );

                    Notification::make()
                        ->title('درج توضیحات انجام شد')
                        ->success()
                        ->send();
                }),

            Actions\Action::make('transferReview')
                ->label(__('company.fields.transfer_review'))
                ->icon('heroicon-o-arrows-right-left')
                ->color('warning')
                ->visible(function (Company $record) {
                    $user = auth()->user();

                    // Rule 1: Only SuperAdmin can make the first transfer
                    if ($record->transferHistories()->count() === 0 && !$user->isSuperAdmin()) {
                        return false;
                    }

                    // For reviewer role users, ensure they can only transfer companies assigned to them
                    if ($user->isReviewer() && $record->supervisor_id !== $user->id) {
                        return false;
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
                            ->with(['parent', 'productGroups']) // Load parent and productGroups relationships
                            ->get();

                        // Group reviewers by their parent (supervisor) and product groups
                        $groupedReviewers = $reviewers->groupBy(function ($reviewer) {
                            $parentName = $reviewer->parent ? $reviewer->parent->name : 'بدون سرپرست';

                            // Get all product groups for this reviewer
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
                        // NEW RULES FOR REVIEWERS:
                        // 1. Can only transfer to their parent superadmin
                        // 2. Can only transfer to other reviewers in the same product group (excluding other superadmin's children)
                        // Rule 1: Add parent superadmin if exists
                        if ($user->parent && $user->parent->isSuperAdmin()) {
                            $userOptions['کاربر ارشد سرپرست'] = [
                                $user->parent->id => "{$user->parent->name} - {$user->parent->user_title}"
                            ];
                        }

                        // Rule 2: Get reviewers in the same product group(s) who also have the same parent
                        $userProductGroupIds = $user->productGroups->pluck('id')->toArray();

                        if (!empty($userProductGroupIds)) {
                            // Get other reviewers who:
                            // 1. Are not the current user
                            // 2. Have the same parent (same superadmin)
                            // 3. Share at least one product group with the current user
                            $reviewersInSameGroups = User::where('id', '!=', $user->id)
                                ->whereHas('roles', function ($query) {
                                    $query->where('slug', 'review');
                                })
                                ->where('parent_id', $user->parent_id) // Same parent superadmin
                                ->whereHas('productGroups', function ($query) use ($userProductGroupIds) {
                                    $query->whereIn('product_group_id', $userProductGroupIds);
                                })
                                ->with(['productGroups'])
                                ->get();

                            if ($reviewersInSameGroups->isNotEmpty()) {
                                // Group reviewers by their product groups
                                $groupedReviewers = $reviewersInSameGroups->groupBy(function ($reviewer) {
                                    $productGroupNames = $reviewer->productGroups->map(function ($productGroup) {
                                        return $productGroup->getFullNameAttribute();
                                    })->implode(', ');

                                    return "ارزیابان همکار - {$productGroupNames}";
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
                                    'هیچ ارزیاب در گروه محصول این شرکت موجود نیست' :
                                    'انتخاب کاربر برای انتقال'
                            )
                            ->helperText(
                                $user->isReviewer() ?
                                    'فقط ارزیابان در همان گروه محصول (' . ($record->productGroup?->getFullNameAttribute() ?? 'بدون گروه') . ') نمایش داده می‌شوند' :
                                    'از کاربران موجود انتخاب کنید'
                            ),
                        Textarea::make('notes')
                            ->label(__('company.fields.transfer_admin_notes'))
                            ->placeholder('درج پیام برای ناظر')
                            ->required()
                    ];
                })
                ->action(function (Company $record, array $data): void {
                    $oldSupervisorId = $record->supervisor_id;
                    $oldSupervisorName = $record->supervisor ? $record->supervisor->name : 'تخصیص داده نشده';

                    // Get the current user making the transfer
                    $currentUser = auth()->user();
                    $currentUserId = $currentUser->id;

                    // Get the target user (who will receive the company)
                    $targetUser = User::find($data['admin_id']);

                    //set status for review when company is registered and transfered
                    if ($record->status == 'pending') {
                        $record->status = 'review';
                    }

                    // Update the company supervisor
                    $record->update([
                        'supervisor_id' => $data['admin_id'],
                    ]);

                    // Create history record with current user as the source
                    $record->transferHistories()->create([
                        'from_user_id' => $currentUserId, // The user making the transfer
                        'to_user_id' => $data['admin_id'],
                        'notes' => $data['notes'],
                    ]);

                    // Also add to review logs for consistency
                    $record->addReviewLog(
                        actionType: 'transfer',
                        notes: $data['notes'],
                        oldValue: $oldSupervisorName,
                        newValue: $targetUser->name,
                        relatedUserId: $data['admin_id']
                    );

                    // Create and send notification to the target user
                    $companyTransferredNotification = new CompanyTransferredNotification(
                        company: $record,
                        fromUser: $currentUser,
                        notes: $data['notes']
                    );

                    // Get the notification data for database storage
                    $notificationData = $companyTransferredNotification->toDatabase($targetUser);

                    // Create the Filament notification for real-time display
                    $notification = Notification::make()
                        ->title(__('company.fields.transfer_notif'))
                        ->icon('heroicon-o-chat-bubble-left')
                        ->body("یک پیام جدید دارید: {$data['notes']}")
                        ->actions([
                            \Filament\Notifications\Actions\Action::make('view')
                                ->label('نمایش')
                                ->button()
                                ->url(route('filament.admin.resources.companies.view', ['record' => $record->id]))
                                ->markAsRead()
                        ]);

                    // Send the real-time notification to the target user
                    $notification->sendToDatabase($targetUser);

                    // Create database notification record using the target user
                    $targetUser->notifications()->create([
                        'id' => \Illuminate\Support\Str::uuid(),
                        'type' => CompanyTransferredNotification::class,
                        'data' => $notificationData,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // Also send via Laravel's notification system
                    $targetUser->notify($companyTransferredNotification);

                    // Success notification for the current user
                    Notification::make()
                        ->title('انتقال پرونده شرکت با موفقیت انجام شد')
                        ->body("پرونده شرکت '{$record->company_name}' به {$targetUser->name} منتقل شد")
                        ->success()
                        ->persistent()
                        ->send();
                }),


            Actions\Action::make('updateStatus')
                ->label('تغییر وضعیت')
                ->icon('heroicon-o-flag')
                ->color('success')
                ->form([
                    Select::make('status')
                        ->label('وضعیت')
                        ->native(false)
                        ->options([
                            'pending' => 'در انتظار تایید',
                            'approved' => 'تأیید شده',
                            'review' => 'در انتظار بررسی',
                            'rejected' => 'رد شده',
                        ])
                        ->required(),
                    Textarea::make('notes')
                        ->label('توضیحات')
                        ->placeholder('درج توضیحات مورد نظر ')
                        ->required()
                ])
                ->action(function (array $data): void {
                    $company = $this->getRecord();
                    $oldStatus = $company->status;

                    // Update the company status
                    $company->update([
                        'status' => $data['status'],
                    ]);



                    // Create history record
                    $company->addReviewLog(
                        actionType: 'status_change',
                        notes: $data['notes'],
                        oldValue: $oldStatus ?? 'New',
                        newValue: $data['status']
                    );

                    Notification::make()
                        ->title('وضعیت شرکت با موفقیت تغییر یافت')
                        ->success()
                        ->send();
                })->visible(fn(): bool => auth()->user()->isSuperAdmin()),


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
                                TextEntry::make('code')
                                    ->label('شماره پرونده')
                                    ->copyable(),

                            ]),

                        //tab for certificate indicators


                        Tabs\Tab::make('certificate_indicators')
                            ->label('شاخصهای گواهینامه')
                            ->icon('heroicon-m-clipboard-document-check')
                            ->visible(function (Company $record) {
                                $user = auth()->user();
                                if ($user->isSuperAdmin()) {
                                    return true;
                                }
                                if ($user->isAdmin()) {
                                    return true;
                                }

                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isReviewer() && $record->status != 'pending') {
                                    return true;
                                }
                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isCompanyUser() && $record->status != 'pending') {
                                    return true;
                                }

                                return false;
                            })
                            ->schema([
                                ViewEntry::make('certificate_indicators')
                                    ->label('')
                                    ->view('filament.resources.company-resource.pages.certificate-indicators-tab', [
                                        'company' => $this->getRecord(),
                                    ])
                                    ->columnSpanFull()
                            ]),

                        // tab for award indicators
                        Tabs\Tab::make('award_indicators')
                            ->label('شاخصهای تندیس')
                            ->icon('heroicon-m-trophy')
                            ->visible(function (Company $record) {
                                $user = auth()->user();
                                if ($user->isSuperAdmin()) {
                                    return true;
                                }
                                if ($user->isAdmin()) {
                                    return true;
                                }

                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isReviewer() && $record->status != 'pending') {
                                    return true;
                                }
                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isCompanyUser() && $record->status != 'pending') {
                                    return true;
                                }

                                return false;
                            })
                            ->schema([
                                ViewEntry::make('award_indicators')
                                    ->label('')
                                    ->view('filament.resources.company-resource.pages.award-indicators-tab', [
                                        'company' => $this->getRecord(),
                                    ])
                                    ->columnSpanFull()
                            ]),

                        // tab for award indicators
                        Tabs\Tab::make('documents')
                            ->label('اسناد شرکت')
                            ->visible(function (Company $record) {
                                $user = auth()->user();
                                if ($user->isSuperAdmin()) {
                                    return true;
                                }
                                if ($user->isAdmin()) {
                                    return true;
                                }

                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isReviewer() && $record->status != 'pending') {
                                    return true;
                                }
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
                        Tabs\Tab::make('company_evaluation')
                            ->label('اسناد ارزیابی کارگزار')
                            ->visible(function (Company $record) {
                                $user = auth()->user();
                                if ($user->isSuperAdmin()) {
                                    return true;
                                }
                                if ($user->isSuperAdmin()) {
                                    return true;
                                }
                                if ($user->isAdmin()) {
                                    return true;
                                }

                                if ($user->isBrokerUser() && $record->status != 'pending') {
                                    return true;
                                }
                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isReviewer() && $record->status != 'pending') {
                                    return true;
                                }
                                // For reviewer role users, ensure they can only transfer companies assigned to them
                                if ($user->isCompanyUser() && $record->status != 'pending') {
                                    return true;
                                }

                                return false;
                            })
                            ->icon('heroicon-m-document-text')
                            ->schema([
                                ViewEntry::make('evaluation_form')
                                    ->label('')
                                    //->view('C:\laragon\www\cppo\resources\views\livewire\company-evaluation-form.blade.php', [
                                    ->view('filament.resources.company-resource.pages.company-evaluation-form', [
                                        'company' => $this->getRecord(),
                                    ])
                                    ->columnSpanFull()
                            ]),

                        // Admin/SuperAdmin can view all evaluation responses
                        Tabs\Tab::make('مشاهده اسناد کارگزار')
                            ->icon('heroicon-o-eye')
                            ->visible(fn() => Auth::user()->isSuperAdmin() || Auth::user()->isAdmin())
                            ->schema([
                                Section::make('پاسخ‌های ارزیابی')
                                    ->schema($this->getEvaluationResponsesSchema())
                                    ->columns(1),
                            ]),
                    ]),


            ]);
    }


    protected function saveAwardAnswers(array $data, Company $company, Collection $indicators): void
    {
        // Start a database transaction
        DB::beginTransaction();

        try {
            $totalScore = 0;

            foreach ($indicators as $indicator) {
                $indicatorScore = 0;
                $questions = $indicator->questions;

                foreach ($questions as $question) {
                    $fieldName = "award_question_{$question->id}";

                    if (isset($data[$fieldName])) {
                        $optionId = $data[$fieldName];
                        $option = $question->options()->findOrFail($optionId);
                        $score = $option->score * $question->weight;

                        // Save or update the answer
                        $company->awardAnswers()->updateOrCreate(
                            ['award_question_id' => $question->id],
                            [
                                'award_question_option_id' => $optionId,
                                'score' => $score,
                                'answered_by' => Filament::auth()->id()
                            ]
                        );

                        $indicatorScore += $score;
                    }
                }

                // Save indicator score
                $company->awardIndicators()->syncWithoutDetaching([
                    $indicator->id => [
                        'total_score' => $indicatorScore,
                        'completed_at' => now(),
                        'notes' => $data["award_indicator_{$indicator->id}_notes"] ?? null
                    ]
                ]);

                $totalScore += $indicatorScore;
            }

            // Update company's award score
            $company->award_score = $totalScore;
            $company->save();

            // Log the review action
            $company->addReviewLog(
                'award_evaluation',
                'ارزیابی شاخص‌های تندیس انجام شد.',
                (string) $company->award_score,
                (string) $totalScore
            );

            // Commit the transaction
            DB::commit();

            Notification::make()
                ->title('پاسخ‌های تندیس با موفقیت ذخیره شدند')
                ->success()
                ->send();
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            Notification::make()
                ->title('خطا در ذخیره پاسخ‌ها')
                ->danger()
                ->body($e->getMessage())
                ->send();
        }
    }



    public function getRelationManagers(): array
    {
        return [
            // Your existing relation managers
            TransferHistoriesRelationManager::class,
            ReviewLogsRelationManager::class,
        ];
    }



    // Add this action to your getActions method
    protected function getActions(): array
    {
        return [
            // ... your existing actions

            Actions\Action::make('editIndicatorAnswer')
                ->label('ویرایش امتیازات شاخص')
                ->form(function (array $data) {
                    $indicatorId = $data['indicator_id'] ?? null;
                    if (!$indicatorId) {
                        return [
                            \Filament\Forms\Components\Placeholder::make('error')
                                ->content('شاخص مورد نظر یافت نشد')
                                ->extraAttributes(['class' => 'text-danger-500']),
                        ];
                    }

                    $indicator = CertificateIndicator::find($indicatorId);
                    if (!$indicator) {
                        return [
                            \Filament\Forms\Components\Placeholder::make('error')
                                ->content('شاخص مورد نظر یافت نشد')
                                ->extraAttributes(['class' => 'text-danger-500']),
                        ];
                    }

                    $formComponents = [
                        \Filament\Forms\Components\Hidden::make('indicator_id')
                            ->default($indicatorId),
                    ];

                    // If there are questions for this indicator
                    if ($indicator->questions && $indicator->questions->count() > 0) {
                        // Create a repeater for questions
                        $formComponents[] = \Filament\Forms\Components\Repeater::make('questions')
                            ->label('سوالات')
                            ->schema([
                                \Filament\Forms\Components\Select::make('question_id')
                                    ->label('انتخاب سوال')
                                    ->options($indicator->questions->pluck('question_text', 'id'))
                                    ->reactive()
                                    ->required(),
                                \Filament\Forms\Components\Select::make('option_id')
                                    ->label('انتخاب گزینه')
                                    ->options(function (callable $get) use ($indicator) {
                                        $questionId = $get('question_id');
                                        if (!$questionId) return [];

                                        $question = $indicator->questions->firstWhere('id', $questionId);
                                        if (!$question || !$question->options) return [];

                                        return $question->options->pluck('option_text', 'id')->toArray();
                                    })
                                    ->required(),
                            ])
                            ->itemLabel(function (array $state) use ($indicator) {
                                $questionId = $state['question_id'] ?? null;
                                if (!$questionId) return 'سوال جدید';

                                $question = $indicator->questions->firstWhere('id', $questionId);
                                return $question ? $question->question_text : 'سوال';
                            })
                            ->columns(2);
                    }

                    // Manual score override
                    $formComponents[] = \Filament\Forms\Components\TextInput::make('manual_score')
                        ->label('امتیاز دستی (اختیاری)')
                        ->helperText('اگر می‌خواهید به جای محاسبه خودکار، امتیاز را به صورت دستی وارد کنید')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue($indicator->max_score);

                    // Notes field
                    $formComponents[] = \Filament\Forms\Components\Textarea::make('notes')
                        ->label('یادداشت‌ها')
                        ->placeholder('توضیحات اختیاری در مورد ارزیابی')
                        ->maxLength(200)
                        ->helperText('حداکثر 200 کاراکتر');

                    return $formComponents;
                })
                ->action(function (array $data, Company $record) {
                    try {
                        $indicatorId = $data['indicator_id'];
                        $indicator = CertificateIndicator::find($indicatorId);

                        if (!$indicator) {
                            Notification::make()
                                ->title('شاخص مورد نظر یافت نشد')
                                ->danger()
                                ->send();
                            return;
                        }

                        // Initialize total score
                        $totalScore = 0;
                        $questionAnswers = [];

                        // If manual score is provided, use it
                        if (!empty($data['manual_score'])) {
                            $totalScore = floatval($data['manual_score']);
                        } else {
                            // Calculate total score from selected questions
                            if (isset($data['questions']) && is_array($data['questions'])) {
                                // Process each selected question and its option
                                foreach ($data['questions'] as $item) {
                                    if (isset($item['question_id']) && isset($item['option_id'])) {
                                        // Get the question and its weight
                                        $question = DB::table('certificate_questions')
                                            ->where('id', $item['question_id'])
                                            ->first();

                                        // Get the selected option and its score
                                        $option = DB::table('certificate_question_options')
                                            ->where('id', $item['option_id'])
                                            ->first();

                                        if ($question && $option) {
                                            // Calculate weighted score
                                            $questionScore = ($option->score * $question->weight) / 100;
                                            $totalScore += $questionScore;

                                            // Store answer for reference
                                            $questionAnswers[] = [
                                                'question_id' => $question->id,
                                                'option_id' => $option->id,
                                                'score' => $questionScore
                                            ];
                                        }
                                    }
                                }
                            }
                        }

                        // Prepare a compact notes field that won't exceed database limits
                        $notesText = $data['notes'] ?? '';

                        // Update the indicator for the company
                        // Update the indicator for the company
                        $pivotData = [
                            'total_score' => $totalScore,
                            'notes' => $notesText,
                            'question_answers' => json_encode($questionAnswers),
                        ];

                        // Update the relationship
                        $record->certificateIndicators()->updateExistingPivot($indicatorId, $pivotData);

                        Notification::make()
                            ->title('امتیازات شاخص گواهینامه با موفقیت بروزرسانی شد')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('خطا در بروزرسانی امتیازات')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
                ->modalWidth('lg')
                ->hidden(),
        ];
    }





    protected function getCertificateIndicatorsSchema(): array
    {
        $company = $this->record;
        $indicators = \App\Models\CertificateIndicator::orderBy('title')->get();

        $schema = [];

        foreach ($indicators as $indicator) {
            $existingData = $company->certificateIndicators()
                ->where('certificate_indicator_id', $indicator->id)
                ->first();

            $existingAnswers = [];
            if ($existingData) {
                $existingAnswers = json_decode($existingData->pivot->question_answers ?? '{}', true);
            }

            $schema[] = Section::make($indicator->title)
                ->description($indicator->description)
                ->collapsible()
                ->schema([
                    \Filament\Forms\Components\Actions::make([
                        \Filament\Forms\Components\Actions\Action::make('removeIndicator' . $indicator->id)
                            ->label('حذف این شاخص')
                            ->button()
                            ->size('sm')
                            ->color('danger')
                            ->icon('heroicon-o-trash')
                            ->visible(fn() => $existingData !== null)
                            ->requiresConfirmation()
                            ->action(function () use ($indicator) {
                                $this->record->certificateIndicators()->detach($indicator->id);
                                $this->notify('success', 'شاخص با موفقیت حذف شد');
                            }),
                    ]),

                    ...$this->getIndicatorQuestionsSchema($indicator, $existingAnswers),

                    Textarea::make('notes.' . $indicator->id)
                        ->label('یادداشت ها')
                        ->default($existingData?->pivot->notes)
                        ->placeholder('یادداشت های این شاخص را وارد کنید')
                ])
                ->columnSpan('full');
        }

        return $schema;
    }

    protected function getIndicatorQuestionsSchema($indicator, $existingAnswers): array
    {
        $schema = [];

        $questions = \App\Models\CertificateQuestion::where('certificate_indicator_id', $indicator->id)
            ->orderBy('order')
            ->get();

        foreach ($questions as $question) {
            $options = \App\Models\CertificateQuestionOption::where('certificate_question_id', $question->id)
                ->orderBy('order')
                ->get()
                ->pluck('title', 'id')
                ->toArray();

            $existingAnswer = $existingAnswers[$question->id] ?? null;

            $schema[] = Select::make('answers.' . $question->id)
                ->label($question->title . ' (' . $question->max_score . ' امتیاز)')
                ->options($options)
                ->default($existingAnswer)
                ->columnSpan('full');
        }

        return $schema;
    }

    public function saveCertificateIndicators(array $data)
    {
        try {
            $company = $this->record;

            // Group answers by indicator
            $indicatorAnswers = [];
            foreach ($data['answers'] ?? [] as $questionId => $optionId) {
                if (!$optionId) continue;

                $question = \App\Models\CertificateQuestion::find($questionId);
                if ($question) {
                    $indicatorId = $question->certificate_indicator_id;
                    if (!isset($indicatorAnswers[$indicatorId])) {
                        $indicatorAnswers[$indicatorId] = [
                            'answers' => [],
                            'total_score' => 0,
                            'notes' => $data['notes'][$indicatorId] ?? ''
                        ];
                    }

                    $indicatorAnswers[$indicatorId]['answers'][$questionId] = $optionId;

                    // Add to total score
                    $option = \App\Models\CertificateQuestionOption::find($optionId);
                    if ($option) {
                        $indicatorAnswers[$indicatorId]['total_score'] += $option->score;
                    }
                }
            }

            // Save each indicator
            foreach ($indicatorAnswers as $indicatorId => $indicatorData) {
                $company->certificateIndicators()->syncWithoutDetaching([
                    $indicatorId => [
                        'total_score' => $indicatorData['total_score'],
                        'question_answers' => json_encode($indicatorData['answers']),
                        'notes' => $indicatorData['notes'],
                    ]
                ]);
            }

            $this->notify('success', 'تمام شاخص‌ها با موفقیت ذخیره شدند');
        } catch (\Exception $e) {
            $this->notify('danger', 'خطا در ذخیره شاخص‌ها: ' . $e->getMessage());
        }
    }


    protected function getEvaluationFormSchema(): array
    {
        $company = $this->getRecord();
        $evaluationSettings = CompanyEvaluationSetting::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($evaluationSettings->isEmpty()) {
            return [
                TextEntry::make('no_evaluation_fields')
                    ->label('')
                    ->state('هیچ فیلد ارزیابی تعریف نشده است.')
                    ->color('warning'),
            ];
        }

        $schema = [];

        foreach ($evaluationSettings as $setting) {
            $existingResponse = $company->getEvaluationResponseForSetting($setting->id);

            $schema[] = Section::make($setting->field_title)
                ->description($setting->description)
                ->schema([
                    // Show existing file if uploaded
                    ...$existingResponse ? [
                        TextEntry::make("response_file_{$response->id}")
                            ->label('فایل آپلود شده')
                            ->state(function () use ($response) {
                                if (!$response->file_path) {
                                    return 'فایلی آپلود نشده';
                                }
                                return $response->file_name ?? basename($response->file_path);
                            })
                            ->url(function () use ($response) {
                                if (!$response->file_path) {
                                    return null;
                                }

                                // Check if file exists before generating URL
                                if (Storage::disk('public')->exists($response->file_path)) {
                                    return Storage::disk('public')->url($response->file_path);
                                }

                                return null;
                            })
                            ->openUrlInNewTab()
                            ->icon(function () use ($response) {
                                if (!$response->file_path) {
                                    return 'heroicon-o-x-circle';
                                }

                                if (Storage::disk('public')->exists($response->file_path)) {
                                    return 'heroicon-o-document';
                                }

                                return 'heroicon-o-exclamation-triangle';
                            })
                            ->color(function () use ($response) {
                                if (!$response->file_path) {
                                    return 'gray';
                                }

                                if (Storage::disk('public')->exists($response->file_path)) {
                                    return 'primary';
                                }

                                return 'warning';
                            })
                            ->visible(fn() => !empty($response->file_path)),

                        TextEntry::make("file_info_{$setting->id}")
                            ->label('اطلاعات فایل')
                            ->state(function () use ($existingResponse) {
                                return "حجم: {$existingResponse->file_size_formatted} | " .
                                    "تاریخ آپلود: " . $existingResponse->created_at->format('Y/m/d H:i');
                            })
                            ->color('gray'),
                    ] : [],

                    // File upload field
                    FileUpload::make("evaluation_file_{$setting->id}")
                        ->label($existingResponse ? 'جایگزینی فایل' : 'آپلود فایل')
                        ->directory('company-evaluations')
                        ->visibility('private')
                        ->acceptedFileTypes($setting->allowed_extensions ?
                            array_map(fn($ext) => ".$ext", $setting->allowed_extensions) : null)
                        ->maxSize($setting->max_file_size)
                        ->required($setting->is_required && !$existingResponse)
                        ->helperText($this->getFileUploadHelperText($setting))
                        ->afterStateUpdated(function ($state) use ($setting, $company) {
                            if ($state) {
                                $this->saveEvaluationResponse($company, $setting, $state);
                            }
                        }),

                    // Notes field
                    Textarea::make("evaluation_notes_{$setting->id}")
                        ->label('یادداشت')
                        ->placeholder('یادداشت اختیاری...')
                        ->rows(2)
                        ->default($existingResponse?->notes ?? '')
                        ->afterStateUpdated(function ($state) use ($setting, $company) {
                            $this->updateEvaluationNotes($company, $setting, $state);
                        }),
                ])
                ->collapsible()
                ->collapsed(!$setting->is_required);
        }

        return $schema;
    }

    protected function getEvaluationResponsesSchema(): array
    {
        $company = $this->getRecord();
        $schema = [];

        // Get all evaluation settings
        $evaluationSettings = CompanyEvaluationSetting::where('is_active', true)->get();

        foreach ($evaluationSettings as $setting) {
            // Get responses for this setting and company
            $responses = CompanyEvaluationResponse::where('company_id', $company->id)
                ->where('evaluation_setting_id', $setting->id)
                ->with(['user', 'uploader'])
                ->get();

            if ($responses->isNotEmpty()) {
                $responseEntries = [];

                foreach ($responses as $response) {
                    $responseEntries[] = Section::make("آپلود شده توسط: " . $response->uploader_name)
                        ->schema([
                            TextEntry::make('file_name')
                                ->label('نام فایل')
                                ->default($response->file_name ?: 'نامشخص')
                                ->copyable(),

                            TextEntry::make('file_size_formatted')
                                ->label('حجم فایل')
                                ->default($response->file_size_formatted),

                            TextEntry::make('uploaded_at')
                                ->label('تاریخ آپلود')
                                ->default($response->uploaded_at ? $response->uploaded_at->format('Y/m/d H:i') : 'نامشخص'),

                            ViewEntry::make('file_download')
                                ->label('دانلود فایل')
                                ->view('filament.components.file-download-link', [
                                    'response' => $response
                                ])
                                ->visible(fn() => $response->fileExists()),
                        ])
                        ->columns(2)
                        ->collapsible();
                }

                $schema[] = Section::make($setting->field_title)
                    ->description($setting->description)
                    ->schema($responseEntries)
                    ->collapsible()
                    ->persistCollapsed();
            } else {
                $schema[] = Section::make($setting->field_title)
                    ->description($setting->description)
                    ->schema([
                        TextEntry::make('no_files')
                            ->label('')
                            ->default('هیچ فایلی آپلود نشده است')
                            ->color('gray'),
                    ])
                    ->collapsible()
                    ->persistCollapsed();
            }
        }

        return $schema;
    }

    protected function getFileUploadHelperText(CompanyEvaluationSetting $setting): string
    {
        $text = [];

        if ($setting->allowed_extensions) {
            $text[] = "فرمت‌های مجاز: " . implode(', ', $setting->allowed_extensions);
        }

        $text[] = "حداکثر حجم: " . $setting->getMaxFileSizeFormatted();

        if ($setting->is_required) {
            $text[] = "این فیلد اجباری است";
        }

        return implode(' | ', $text);
    }

    protected function saveEvaluationResponse(Company $company, CompanyEvaluationSetting $setting, $uploadedFile): void
    {
        try {
            // Get file information
            $originalName = $uploadedFile->getClientOriginalName();
            $fileSize = $uploadedFile->getSize();
            $mimeType = $uploadedFile->getMimeType();

            // Store the file
            $filePath = $uploadedFile->store('company-evaluations', 'public');

            // Update or create response
            CompanyEvaluationResponse::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'evaluation_setting_id' => $setting->id,
                ],
                [
                    'file_path' => $filePath,
                    'original_filename' => $originalName,
                    'file_size' => $fileSize,
                    'mime_type' => $mimeType,
                    'uploaded_by' => Auth::id(),
                ]
            );

            Notification::make()
                ->title('فایل با موفقیت آپلود شد')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('خطا در آپلود فایل')
                ->body('لطفاً دوباره تلاش کنید.')
                ->danger()
                ->send();
        }
    }

    protected function updateEvaluationNotes(Company $company, CompanyEvaluationSetting $setting, ?string $notes): void
    {
        $response = CompanyEvaluationResponse::where('company_id', $company->id)
            ->where('evaluation_setting_id', $setting->id)
            ->first();

        if ($response) {
            $response->update(['notes' => $notes]);

            Notification::make()
                ->title('یادداشت به‌روزرسانی شد')
                ->success()
                ->send();
        }
    }
}
