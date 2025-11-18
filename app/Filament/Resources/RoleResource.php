<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource\RelationManagers;
use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static array $protectedRoles = [
        'superadmin',
        'admin',
        'review',
        'user',
        // Add other critical roles here
    ];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('system.fields.role_name'))
                            ->required(),
                        Forms\Components\TextInput::make('slug')
                            ->label(__('system.fields.role_slug'))->disabled(function ($record) {
                                // Disable slug editing for protected roles
                                if ($record) {
                                    return in_array($record->slug, static::$protectedRoles);
                                }
                                return false;
                            })
                            ->helperText(function ($record) {
                                // Show help text explaining why slug editing is disabled
                                if ($record && in_array($record->slug, static::$protectedRoles)) {
                                    return __('نامک این نقش انتخابی بدلایل فنی امکان ویرایش ندارد.');
                                }
                                return null;
                            })
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->label(__('system.fields.role_description')),
                        Forms\Components\CheckboxList::make('permissions')
                            ->label(__('system.fields.role_permissions'))
                            ->relationship('permissions', 'name')
                            ->searchable()
                            ->bulkToggleable()
                            ->gridDirection('row')
                            ->columns(3),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('system.fields.role_name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label(__('system.fields.role_slug'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('system.fields.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->hidden(function (Role $record): bool {
                        // Define protected role slugs that cannot be deleted
                        $protectedRoles = [
                            'superadmin',
                            'admin',
                            'review',
                            'user',
                            'broker',
                            // Add other critical roles here
                        ];

                        return in_array($record->slug, $protectedRoles);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function (Tables\Actions\DeleteBulkAction $action): void {
                            // Get the records that are being deleted
                            $records = $action->getRecords();

                            // Define protected role slugs
                            $protectedRoles = [
                                'superadmin',
                                'admin',
                                'user',
                                'review',
                                // Add other critical roles here
                            ];

                            // Check if any of the selected records are protected roles
                            foreach ($records as $record) {
                                if (in_array($record->slug, $protectedRoles)) {
                                    // If any protected role is included, abort the action
                                    $action->cancel();
                                    $action->notification()
                                        ->danger()
                                        ->title('نقش های غیر قابل حذف')
                                        ->body('نقشهای انتخابی شما امکان حذف ندارد')
                                        ->send();
                                    break;
                                }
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
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }



    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.system_group');
    }
    public static function getNavigationLabel(): string
    {
        return __('system.labels.role_plural');
    }
    public static function getModelLabel(): string
    {
        return __('system.labels.role_singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('system.labels.role_plural_model');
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
