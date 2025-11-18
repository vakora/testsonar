<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrokerUserResource\Pages\CreateBrokerUser;
use App\Filament\Resources\BrokerUserResource\Pages\EditBrokerUser;
use App\Filament\Resources\BrokerUserResource\Pages\ListbrokerUsers;
use App\Models\User;
use App\Models\Role;
use App\Models\State;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;

use Filament\Forms\Components\Section;

class BrokerUserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $slug = 'broker-users';



    public static function getEloquentQuery(): Builder
    {
        // Get the admin role ID (assuming you have a role with name 'Admin')
        $adminRoleId = Role::where('slug', 'broker')->first()?->id;

        return parent::getEloquentQuery()
            ->whereHas('roles', function (Builder $query) use ($adminRoleId) {
                $query->where('roles.id', $adminRoleId);
            });
    }

    public static function form(Form $form): Form
    {
        return $form

            ->schema([
                Section::make(__('broker.fields.header'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('broker.fields.name'))
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label(__('broker.fields.email'))
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('mobile')
                            ->label(__('broker.fields.mobile'))
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->label(__('broker.fields.password'))
                            ->password()
                            ->dehydrateStateUsing(fn($state) => Hash::make($state))
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->maxLength(255),

                        Forms\Components\Select::make('state_id')
                            ->label(__('broker.fields.state'))
                            ->options(State::all()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload()
                            ->relationship('state', 'name'),
                    ])
                    ->columns(2) // optional layout



            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('user.fields.name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(__('broker.fields.email'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('mobile')
                    ->label(__('broker.fields.mobile'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('state.name')
                    ->label(__('broker.fields.state'))
                    ->sortable()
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
            'index' => ListbrokerUsers::route('/'),
            'create' => CreateBrokerUser::route('/create'),
            'edit' => EditBrokerUser::route('/{record}/edit'),
        ];
    }
    public static function getNavigationLabel(): string
    {
        return __('broker.labels.plural');
    }
    public static function getModelLabel(): string
    {
        return __('broker.labels.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('broker.labels.plural');
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.user_group');
    }

    public static function canViewAny(): bool
    {
        //return auth()->user()?->isAdmin() || auth()->user()?->isSuperAdmin(); // 👈 limit visibility of resource
        return true;
    }



    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-broker');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-broker');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-broker');
    }
}
