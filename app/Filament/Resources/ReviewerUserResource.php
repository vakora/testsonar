<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewerUserResource\Pages\CreateReviewerUser;
use App\Filament\Resources\ReviewerUserResource\Pages\EditReviewerUser;
use App\Filament\Resources\ReviewerUserResource\Pages;
use App\Models\Conference;
use App\Models\User;
use App\Models\Role;
use App\Models\ProductGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;

class ReviewerUserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $slug = 'reviewer-users';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('roles', function (Builder $query) {
                $query->where('slug', 'review');
            });
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('revieweruser.fields.user_header'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('superadmin.fields.name'))
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('user_title')
                            ->label(__('superadmin.fields.user_title'))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label(__('superadmin.fields.email'))
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('mobile')
                            ->label(__('adminuser.fields.mobile'))
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->label(__('superadmin.fields.password'))
                            ->password()
                            ->dehydrateStateUsing(fn($state) => Hash::make($state))
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->maxLength(255),

                        // Parent field for selecting supervisor
                        Forms\Components\Select::make('parent_id')
                            ->label(__('revieweruser.fields.supervisor'))
                            ->placeholder(__('revieweruser.fields.select_supervisor'))
                            ->options(function () {
                                return User::whereHas('roles', function (Builder $query) {
                                    $query->where('slug', 'superadmin');
                                })->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->helperText(__('revieweruser.fields.supervisor_help'))
                            ->columnSpanFull(),

                        // Product Groups field for categorization
                        Forms\Components\Select::make('product_groups')
                            ->label(__('revieweruser.fields.product_groups'))
                            ->placeholder(__('revieweruser.fields.select_product_groups'))
                            ->relationship('productGroups', 'name')
                            ->options(function () {
                                return ProductGroup::with('parent')
                                    ->get()
                                    ->mapWithKeys(function ($group) {
                                        $name = $group->parent
                                            ? $group->parent->name . ' > ' . $group->name
                                            : $group->name;
                                        return [$group->id => $name];
                                    });
                            })
                            ->searchable()
                            ->preload()
                            ->helperText(__('revieweruser.fields.product_groups_help'))
                            ->columnSpanFull(),

                        Forms\Components\Select::make('reviewing_conferences')
                            ->label(__('superadmin.fields.reviewing_conferences'))
                            ->multiple()
                            ->columnSpanFull()
                            ->relationship('reviewingConferences', 'name')
                            ->options(function (Forms\Get $get, ?User $record) {
                                // If no user is selected yet, or user is not a reviewer, return empty array
                                if (!$record || !$record->isReviewer()) {
                                    return [];
                                }

                                // For reviewers, only show conferences from their state
                                $query = Conference::query();

                                // For superadmins, show all conferences
                                if (auth()->user()->isSuperAdmin()) {
                                    return $query->pluck('name', 'id');
                                }

                                // For admins/others, only show conferences from their state
                                return $query->where('state_id', $record->state_id)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            // Only show this field for users with reviewer role
                            ->visible(function (?User $record) {
                                return $record && $record->isAdminOrSuperAdmin();
                            })
                            ->helperText(__('superadmin.fields.reviewing_conferences_desc'))
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('revieweruser.fields.name'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(__('revieweruser.fields.email'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('mobile')
                    ->label(__('revieweruser.fields.mobile'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent.name')
                    ->label(__('revieweruser.fields.supervisor'))
                    ->sortable()
                    ->searchable()
                    ->placeholder(__('revieweruser.fields.no_supervisor')),
                Tables\Columns\TextColumn::make('productGroups.name')
                    ->label(__('revieweruser.fields.product_groups'))
                    ->badge()
                    ->separator(',')
                    ->searchable()
                    ->placeholder(__('revieweruser.fields.no_product_groups')),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('revieweruser.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('parent_id')
                    ->label(__('revieweruser.fields.supervisor'))
                    ->native(false)
                    ->options(function () {
                        return User::whereHas('roles', function (Builder $query) {
                            $query->where('slug', 'superadmin');
                        })->pluck('name', 'id');
                    })
                    ->placeholder(__('revieweruser.fields.all_supervisors')),

                Tables\Filters\SelectFilter::make('product_groups')
                    ->label(__('revieweruser.fields.product_group'))
                    ->relationship('productGroups', 'name')
                    ->native(false)
                    ->options(function () {
                        return ProductGroup::with('parent')
                            ->get()
                            ->mapWithKeys(function ($group) {
                                $name = $group->parent
                                    ? $group->parent->name . ' > ' . $group->name
                                    : $group->name;
                                return [$group->id => $name];
                            });
                    })
                    ->searchable()
                    ->preload()
                    ->placeholder(__('revieweruser.fields.all_product_groups')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function (Tables\Actions\DeleteAction $action, User $record) {
                        // Check if user has subordinates (children)
                        if ($record->children()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title(__('revieweruser.notifications.cannot_delete_title'))
                                ->body(__('revieweruser.notifications.has_subordinates'))
                                ->send();

                            $action->cancel();
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function (Tables\Actions\DeleteBulkAction $action, $records) {
                            // Check if any user has subordinates
                            $usersWithSubordinates = $records->filter(function ($record) {
                                return $record->children()->exists();
                            });

                            if ($usersWithSubordinates->count() > 0) {
                                $names = $usersWithSubordinates->pluck('name')->join(', ');

                                Notification::make()
                                    ->danger()
                                    ->title(__('revieweruser.notifications.cannot_delete_bulk_title'))
                                    ->body(__('revieweruser.notifications.users_have_subordinates', ['names' => $names]))
                                    ->send();

                                $action->cancel();
                            }
                        }),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviewerUser::route('/'),
            'create' => Pages\CreateReviewerUser::route('/create'),
            'edit' => Pages\EditReviewerUser::route('/{record}/edit'),
        ];
    }

    // Only show this resource to super admins
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function getNavigationLabel(): string
    {
        return __('revieweruser.labels.label');
    }

    public static function getModelLabel(): string
    {
        return __('revieweruser.labels.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('revieweruser.labels.plural');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.user_group');
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() || auth()->user()?->isReviewer();
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-reviewer');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-reviewer');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-reviewer');
    }
}
