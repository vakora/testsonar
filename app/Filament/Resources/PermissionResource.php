<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermissionResource\Pages;
use App\Models\Permission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;
    protected static ?string $navigationIcon = 'heroicon-o-key';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('system.fields.permision_name'))
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('slug')
                            ->label(__('system.fields.permision_slug'))
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('module')
                            ->label(__('system.fields.permision_module'))
                            ->native(false)
                            ->options([
                                'pages' => __('system.labels.role_group_pages'),
                                'companies' => __('system.labels.role_group_companies'),
                                'users' => __('system.labels.role_group_users'),
                                'system' => __('system.labels.role_group_system'),
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->label(__('system.fields.permision_desc'))
                            ->maxLength(255),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('system.fields.permision_name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label(__('system.fields.permision_slug'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('module')
                    ->label(__('system.fields.permision_module'))
                    ->formatStateUsing(fn(string $state) => match ($state) {
                        'pages' => __('system.labels.role_group_pages'),
                        'companies' => __('system.labels.role_group_companies'),
                        'users' => __('system.labels.role_group_users'),
                        'system' => __('system.labels.role_group_system'),
                        default => 'pages',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('system.fields.created_at'))
                    ->jalaliDate()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('module')
                    ->label(__('system.fields.permision_module'))
                    ->native(false)
                    ->options([
                        'pages' => __('system.labels.role_group_pages'),
                        'companies' => __('system.labels.role_group_companies'),
                        'users' => __('system.labels.role_group_users'),
                        'system' => __('system.labels.role_group_system'),
                    ])
            ])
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPermissions::route('/'),
            'create' => Pages\CreatePermission::route('/create'),
            'edit' => Pages\EditPermission::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin();
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.system_group');
    }
    public static function getNavigationLabel(): string
    {
        return __('system.labels.permission_plural');
    }
    public static function getModelLabel(): string
    {
        return __('system.labels.permission_singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('system.labels.permission_plural_model');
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
