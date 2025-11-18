<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConferenceResource\Pages;
use App\Models\Conference;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

use App\Traits\GeneratesEnglishSlug;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Get;

class ConferenceResource extends Resource
{
    protected static ?string $model = Conference::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();

        // SuperAdmins can see all conferences
        if ($user->isSuperAdmin()) {
            return $query;
        }

        // Admins can see conferences in their state
        if ($user->isAdmin()) {
            return $query->where('state_id', $user->state_id);
        }

        // Reviewers can see conferences they're assigned to
        if ($user->isReviewer()) {
            return $query->whereHas('reviewers', function ($subquery) use ($user) {
                $subquery->where('users.id', $user->id);
            });
        }

        // Regular users can see conferences in their state
        return $query->where('state_id', $user->state_id);
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('conference.fields.header_create'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('conference.fields.name'))
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                if ($operation !== 'create' || empty($state)) {
                                    return;
                                }

                                $set('slug', GeneratesEnglishSlug::generateEnglishSlugFromPersian($state));
                            }),
                        Forms\Components\TextInput::make('slug')
                            ->label(__('conference.fields.slug'))
                            ->required()
                            ->maxLength(255)
                            ->unique(Conference::class, 'slug', ignoreRecord: true)
                            ->helperText('Only English letters (a-z) are allowed. The slug will be auto-generated from the Persian name.')
                            ->live(onBlur: true),

                        Forms\Components\Toggle::make('is_active')
                            ->label(__('conference.fields.is_active'))
                            ->default(true)
                            ->helperText('آیا این همایش   فعال می باشد؟ '),
                        Forms\Components\Toggle::make('is_public')
                            ->label(__('conference.fields.is_public'))
                            ->default(true)
                            ->helperText('آیا این همایش   بصورت عمومی  می باشد؟ '),

                        Forms\Components\Textarea::make('description')
                            ->label(__('conference.fields.description')),
                        Forms\Components\DatePicker::make('date')
                            ->label(__('conference.fields.date'))->jalali()
                            ->required(),
                        Forms\Components\Radio::make('type')
                            ->label(__('conference.fields.type'))
                            ->live()
                            ->options([
                                'public' => __('conference.fields.public'),
                                'state' => __('conference.fields.state'),
                            ])->columnSpanFull(),

                        // State selection - only shown to superadmins
                        // For regular admins, state is automatically set to their state
                        Forms\Components\Select::make('state_id')
                            ->label(__('conference.fields.state'))
                            ->visible(fn($get) => $get('type') === 'state')
                            ->options(function () {
                                // If superadmin, show all states
                                if (Auth::user()->isSuperAdmin()) {
                                    return \App\Models\State::all()->pluck('name', 'id');
                                }

                                // For others, only show their state
                                return \App\Models\State::where('id', Auth::user()->state_id)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->relationship('state', 'name'),

                    ])

            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('conference.fields.name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->searchable()
                    ->formatStateUsing(fn(string $state) => match ($state) {
                        'public' => __('conference.fields.public'),
                        'state' => __('conference.fields.state'),
                        default => 'public',
                    })
                    ->label(__('conference.fields.type'))
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label(__('conference.fields.is_active'))
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_public')
                    ->boolean()
                    ->label(__('conference.fields.is_public'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('state.name')
                    ->label(__('conference.fields.state'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('date')
                    ->label(__('conference.fields.date'))
                    ->jalaliDate()
                    ->sortable(),
            ])
            ->filters([
                // Add filters if needed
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

    public static function getRelations(): array
    {
        return [
            // Add any relations if needed
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConference::route('/'),
            'create' => Pages\CreateConference::route('/create'),
            'edit' => Pages\EditConference::route('/{record}/edit'),
        ];
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.system_group');
    }


    public static function getNavigationLabel(): string
    {
        return __('conference.labels.plural');
    }
    public static function getModelLabel(): string
    {
        return __('conference.labels.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('conference.labels.plural');
    }



    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-confrence');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-confrence');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-confrence');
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
