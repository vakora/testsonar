<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PollResource\Pages;
use App\Filament\Resources\PollResource\RelationManagers;
use App\Models\Conference;
use App\Models\Poll;
use App\Models\ProductCategory;
use App\Models\ProductGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationGroup;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class PollResource extends Resource
{
    protected static ?string $model = Poll::class;



    protected static ?int $navigationSort = 40;

    public static function form(Form $form): Form
    {
        $user = Auth::user();

        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make(__('polls.polls.poll_header'))
                            ->schema([


                                Forms\Components\Select::make('conference_id')
                                    ->label(__('polls.polls.conference'))
                                    ->options(function () use ($user) {
                                        if ($user->isSuperAdmin()) {
                                            return Conference::pluck('name', 'id');
                                        } else {
                                            return Conference::where('state_id', $user->state_id)
                                                ->pluck('name', 'id');
                                        }
                                    })
                                    ->searchable()
                                    ->required(),

                                Forms\Components\Select::make('product_group_id')
                                    ->label(__('polls.polls.product_category'))
                                    ->options(ProductGroup::pluck('name', 'id'))
                                    ->searchable()
                                    ->required(),
                            ]),
                        Forms\Components\Section::make(__('polls.polls.header'))
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label(__('polls.polls.title'))
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Textarea::make('description')
                                    ->label(__('polls.polls.description'))
                                    ->maxLength(65535)
                                    ->columnSpanFull(),

                                Forms\Components\DateTimePicker::make('start_at')
                                    ->jalali()
                                    ->label(__('polls.polls.start_at')),

                                Forms\Components\DateTimePicker::make('end_at')
                                    ->jalali()
                                    ->label(__('polls.polls.end_at'))
                                    ->after('start_at'),

                                Forms\Components\Toggle::make('is_active')
                                    ->label(__('polls.polls.is_active'))
                                    ->default(true),
                            ]),


                    ])
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make(__('polls.polls.status'))
                            ->label(__('polls.polls.status'))->schema([
                                Forms\Components\Placeholder::make('created_at')
                                    ->label(__('polls.polls.created_at'))
                                    ->content(fn(Poll $record): string => $record->created_at?->diffForHumans() ?? '-'),

                                Forms\Components\Placeholder::make('updated_at')
                                    ->label(__('polls.polls.last_modified'))
                                    ->content(fn(Poll $record): string => $record->updated_at?->diffForHumans() ?? '-'),
                            ])
                            ->hidden(fn(?Poll $record) => $record === null),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('polls.polls.title'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('conference.name')
                    ->label(__('polls.polls.conference'))
                    ->searchable()
                    ->toggleable()
                    ->visible(fn($livewire) => !$livewire instanceof Pages\CreatePoll),

                Tables\Columns\TextColumn::make('productGroup.name')
                    ->label(__('polls.polls.product_category'))
                    ->searchable()
                    ->toggleable()
                    ->visible(fn($livewire) => !$livewire instanceof Pages\CreatePoll),

                Tables\Columns\TextColumn::make('start_at')
                    ->label(__('polls.polls.start_at'))
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('end_at')
                    ->label(__('polls.polls.end_at'))
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('responses.count')
                    ->counts('responses')
                    ->label(__('polls.polls.responses'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label(__('polls.polls.creator'))
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('polls.polls.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->hidden(),
            ])
            ->filters([


                Tables\Filters\Filter::make('active')
                    ->label(__('polls.polls.status'))
                    ->query(function (Builder $query) {
                        return $query->where('is_active', true)
                            ->where(function (Builder $query) {
                                $query->whereNull('start_at')
                                    ->orWhere('start_at', '<=', now());
                            })
                            ->where(function (Builder $query) {
                                $query->whereNull('end_at')
                                    ->orWhere('end_at', '>=', now());
                            });
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('questions')
                    ->label(__('polls.table.manage_options'))
                    ->icon('heroicon-o-question-mark-circle')
                    ->url(fn(Poll $record) => PollQuestionResource::getUrl('index', ['poll_id' => $record->id])),
                Tables\Actions\Action::make('viewResponses')
                    ->label(__('polls.table.view_response'))
                    ->icon('heroicon-o-clipboard-document-check')
                    ->url(fn(Poll $record) => PollResponseResource::getUrl('index', ['poll_id' => $record->id])),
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
            RelationGroup::make('RelationsLabel', [
                RelationManagers\QuestionsRelationManager::class,
                RelationManagers\ResponsesRelationManager::class,
            ]),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPolls::route('/'),
            'create' => Pages\CreatePoll::route('/create'),
            'edit' => Pages\EditPoll::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isAdmin()) {
            // Admin can see polls they created
            $createdByQuery = clone $query;
            $createdByQuery->where('created_by', $user->id);

            // Admin can see polls for conferences in their state
            $conferenceQuery = clone $query;
            $conferenceQuery->whereHas('conference', function (Builder $query) use ($user) {
                $query->where('state_id', $user->state_id);
            });

            // Combine the queries
            return $createdByQuery->union($conferenceQuery);
        }


        // Broker users: Show polls from private conferences only
        if ($user->isBrokerUser()) {
            return $query->whereHas('conference', function ($q) use ($user) {
                // Only show polls from private conferences (is_public = false)
                $q->where('is_public', false); // Optional: limit by state if needed
            });
        }

        // Regular users can't access polls in admin panel
        return $query->whereNull('id');
    }


    public static function getNavigationLabel(): string
    {
        return __('polls.navigation.poll_plural');
    }
    public static function getModelLabel(): string
    {
        return __('polls.navigation.poll_plural_new');
    }

    public static function getPluralModelLabel(): string
    {
        return __('polls.navigation.poll_plural_list');
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.poll_group');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-poll');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-poll');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-poll');
    }
}
