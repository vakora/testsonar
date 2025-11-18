<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PollQuestionResource\Pages;
use App\Filament\Resources\PollQuestionResource\RelationManagers;
use App\Models\Poll;
use App\Models\PollQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class PollQuestionResource extends Resource
{
    protected static ?string $model = PollQuestion::class;

    protected static ?int $navigationSort = 50;

    public function __construct()
    {
        static::$title = __('polls.relation.view_response');
    }

    public static function form(Form $form): Form
    {
        $user = Auth::user();

        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make(__('polls.questions.title'))
                            ->schema([
                                Forms\Components\Select::make('poll_id')
                                    ->label(__('polls.questions.select_poll'))
                                    ->options(function () use ($user) {
                                        $query = Poll::query();

                                        if (!$user->isSuperAdmin()) {
                                            $query->where(function ($q) use ($user) {
                                                $q->where('created_by', $user->id)
                                                    ->orWhereHas('conference', function ($q) use ($user) {
                                                        $q->where('state_id', $user->state_id);
                                                    });
                                            });
                                        }

                                        return $query->pluck('title', 'id');
                                    })
                                    ->required()
                                    ->searchable(),

                                Forms\Components\Textarea::make('question_text')
                                    ->label(__('polls.questions.question_text'))
                                    ->required()
                                    ->maxLength(65535)
                                    ->columnSpanFull(),


                                Forms\Components\Toggle::make('is_required')
                                    ->label(__('polls.questions.is_required'))
                                    ->default(true),

                                Forms\Components\TextInput::make('order')
                                    ->label(__('polls.questions.order'))
                                    ->numeric()
                                    ->default(0),

                            ]),


                    ])
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make(__('polls.questions.status'))
                            ->schema([
                                Forms\Components\Placeholder::make('created_at')
                                    ->label(__('polls.questions.created_at'))
                                    ->content(fn(PollQuestion $record): string => $record->created_at?->diffForHumans() ?? '-'),

                                Forms\Components\Placeholder::make('updated_at')
                                    ->label(__('polls.questions.updated_at'))
                                    ->content(fn(PollQuestion $record): string => $record->updated_at?->diffForHumans() ?? '-'),
                            ])
                            ->hidden(fn(?PollQuestion $record) => $record === null),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('poll.title')
                    ->label(__('polls.questions.target_poll'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('question_text')
                    ->label(__('polls.questions.question_text'))
                    ->limit(50)
                    ->searchable(),



                Tables\Columns\IconColumn::make('is_required')
                    ->label(__('polls.questions.is_required'))
                    ->boolean(),



                Tables\Columns\TextColumn::make('order')
                    ->label(__('polls.questions.order'))
                    ->sortable(),
            ])
            ->defaultSort('order')
            ->filters([
                Tables\Filters\SelectFilter::make('poll_id')
                    ->label(__('polls.questions.poll_filter'))
                    ->native(false)
                    ->options(function () {
                        $user = Auth::user();
                        $query = Poll::query();

                        if (!$user->isSuperAdmin()) {
                            $query->where(function ($q) use ($user) {
                                $q->where('created_by', $user->id)
                                    ->orWhereHas('conference', function ($q) use ($user) {
                                        $q->where('state_id', $user->state_id);
                                    });
                            });
                        }

                        return $query->pluck('title', 'id');
                    })
                    ->preload(),


            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function (PollQuestion $record, array $data) {}),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPollQuestions::route('/'),
            'create' => Pages\CreatePollQuestion::route('/create'),
            'edit' => Pages\EditPollQuestion::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // Get poll_id from URL parameter if it exists
        $pollId = request()->get('poll_id');
        if ($pollId) {
            $query->where('poll_id', $pollId);
        }

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isAdmin()) {
            // Admin can see questions for polls they created or for conferences in their state
            return $query->whereHas('poll', function (Builder $query) use ($user) {
                $query->where('created_by', $user->id)
                    ->orWhereHas('conference', function ($query) use ($user) {
                        $query->where('state_id', $user->state_id);
                    });
            });
        }



        // Broker users: Show polls from private conferences only
        if ($user->isBrokerUser()) {

            return $query->whereHas('poll', function (Builder $query) use ($user) {
                $query->whereHas('conference', function ($query) use ($user) {
                    $query->where('is_public', false);
                });
            });
        }

        // Regular users can't access poll questions in admin panel
        return $query->whereNull('id');
    }


    public static function getNavigationLabel(): string
    {
        return __('polls.navigation.question_plural');
    }
    public static function getModelLabel(): string
    {
        return __('polls.navigation.question_new');
    }

    public static function getPluralModelLabel(): string
    {
        return __('polls.navigation.question_list');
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

    /**
     * Control which users can access this resource
     */
    public static function canViewAny(): bool
    {
        return true;
    }
}
