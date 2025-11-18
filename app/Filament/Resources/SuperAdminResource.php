<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuperAdminResource\Pages;
use App\Models\User;
use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Model;

class SuperAdminResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $slug = 'super-admin-users';


    public static function getEloquentQuery(): Builder
    {
        // Get the admin role ID (assuming you have a role with name 'Admin')
        $adminRoleId = Role::where('slug', 'superadmin')->first()?->id;

        return parent::getEloquentQuery()
            ->whereHas('roles', function (Builder $query) use ($adminRoleId) {
                $query->where('roles.id', $adminRoleId);
            });
    }

    public static function form(Form $form): Form
    {
        return $form

            ->schema([
                Section::make(__('adminuser.fields.header'))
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


                    ])
                    ->columns(2) // optional layout



            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('superadmin.fields.name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(__('superadmin.fields.email'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('user_title')
                    ->label(__('user.fields.user_title')),
                Tables\Columns\TextColumn::make('mobile')
                    ->label(__('adminuser.fields.mobile'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('superadmin.fields.created_at'))
                    ->dateTime()
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('superadmin.fields.updated_at'))
                    ->dateTime()
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListSuperAdmin::route('/'),
            'create' => Pages\CreateSuperAdmin::route('/create'),
            'edit' => Pages\EditSuperAdmin::route('/{record}/edit'),
        ];
    }
    public static function getNavigationLabel(): string
    {
        return __('superadmin.labels.plural');
    }
    public static function getModelLabel(): string
    {
        return __('superadmin.labels.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('superadmin.labels.plural');
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.user_group');
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin();
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-super-admin');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-super-admin');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-super-admin');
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
        return $user && ($user->isSuperAdmin());
    }
}
