<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PollResponseResource\Pages;
use App\Filament\Resources\PollResponseResource\RelationManagers;
use App\Models\Poll;
use App\Models\PollResponse;
use App\Models\PollQuestion;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Get;
use Filament\Forms\Set;

class PollResponseResource extends Resource
{
    protected static ?string $model = PollResponse::class;
    protected static ?int $navigationSort = 60;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Response')
                    ->tabs([
                        Tabs\Tab::make('Response Information')
                            ->label('اطلاعات رای دهنده')
                            ->schema([
                                Forms\Components\Group::make()
                                    ->schema([
                                        Forms\Components\Section::make()
                                            ->schema([
                                                Forms\Components\Select::make('poll_id')
                                                    ->label('انتخاب نظرسنجی')
                                                    ->options(function () {
                                                        $user = Auth::user();
                                                        $query = Poll::query();

                                                        if ($user->isSuperAdmin()) {
                                                            // Super admin can see all polls
                                                            return $query->pluck('title', 'id');
                                                        }

                                                        // For non-super admin users, filter polls based on user role and conference type
                                                        $query->where(function ($q) use ($user) {
                                                            // Show polls created by the user


                                                            // OR show polls from PRIVATE conferences in their state
                                                            $q->orWhereHas('conference', function ($conferenceQuery) use ($user) {
                                                                $conferenceQuery->where('is_public', false); // Only private conferences
                                                            });
                                                        });

                                                        return $query->pluck('title', 'id');
                                                    })
                                                    ->required()
                                                    ->searchable()
                                                    ->live()
                                                    ->afterStateUpdated(function (Set $set, $state, Get $get) {
                                                        // Clear existing answers when poll changes
                                                        $set('question_answers', []);

                                                        // Auto-load questions for the selected poll
                                                        if ($state) {
                                                            $questions = PollQuestion::where('poll_id', $state)
                                                                ->orderBy('order')
                                                                ->get();

                                                            $questionAnswers = [];
                                                            foreach ($questions as $question) {
                                                                $questionAnswers[] = [
                                                                    'question_id' => $question->id,
                                                                    'question_text' => $question->question_text,
                                                                    'score' => null,
                                                                ];
                                                            }

                                                            $set('question_answers', $questionAnswers);
                                                        }
                                                    }),

                                                Forms\Components\Select::make('company_id')
                                                    ->label('انتخاب شرکت مورد نظر')
                                                    ->options(function () {
                                                        $user = Auth::user();
                                                        $query = Company::query();

                                                        if (!$user->isSuperAdmin()) {
                                                            if ($user->isAdmin()) {
                                                                // Admin can see companies in their state's conferences
                                                                $query->whereHas('conference', function ($q) use ($user) {
                                                                    $q->where('state_id', $user->state_id);
                                                                });
                                                            } elseif ($user->isReviewer()) {
                                                                // Reviewer can see companies in their assigned conferences
                                                                $reviewerConferenceIds = $user->reviewingConferences()->pluck('conferences.id');
                                                                $query->whereIn('conference_id', $reviewerConferenceIds)
                                                                    ->orWhere('supervisor_id', $user->id);
                                                            }
                                                        }

                                                        return $query->pluck('company_name', 'id');
                                                    })
                                                    ->required()
                                                    ->searchable()
                                                    ->preload(),

                                                Forms\Components\Hidden::make('responsed_by')
                                                    ->default(fn() => Auth::id()),

                                                Forms\Components\TextInput::make('user_phone')
                                                    ->label('شماره موبایل رای دهنده')
                                                    ->tel(),

                                                Forms\Components\Hidden::make('ip_address')
                                                    ->default(fn() => request()->ip()),

                                                Forms\Components\Hidden::make('response_date')
                                                    ->default(now()),


                                                Forms\Components\DatePicker::make('purchase_date')
                                                    ->jalali()
                                                    ->label('تاریخ خرید'),

                                                Forms\Components\DateTimePicker::make('completed_at')
                                                    ->jalali()
                                                    ->label('تاریخ تکمیل')
                                                    ->visible(fn(?PollResponse $record) => $record !== null)
                                                    ->disabled(),
                                            ])
                                            ->columns(2)
                                    ])
                                    ->columnSpan(['lg' => 3]),
                            ]),

                        Tabs\Tab::make('Questions')
                            ->label('سوالات')
                            ->schema([
                                Forms\Components\Group::make()
                                    ->schema([
                                        Forms\Components\Section::make()
                                            ->schema([
                                                Forms\Components\Placeholder::make('questions_info')
                                                    ->label('توجه:')
                                                    ->content(function (Get $get) {
                                                        $pollId = $get('poll_id');
                                                        if (!$pollId) {
                                                            return 'ابتدا یک نظرسنجی و شرکت را انتخاب کنید.';
                                                        }

                                                        $questionsCount = PollQuestion::where('poll_id', $pollId)->count();
                                                        return "این نظرسنجی دارای {$questionsCount} سوال می باشد. لطفا همه سوالات را به ترتیب پاسخ دهید";
                                                    })
                                                    ->visible(fn(Get $get) => $get('poll_id')),

                                                Forms\Components\Repeater::make('question_answers')
                                                    ->label('سوالات نظرسنجی')
                                                    ->schema([
                                                        Forms\Components\Hidden::make('question_id'),

                                                        Forms\Components\Placeholder::make('question_display')
                                                            ->label('متن سوال')
                                                            ->content(function (Get $get) {
                                                                $questionText = $get('question_text');
                                                                if ($questionText) {
                                                                    return $questionText;
                                                                }

                                                                $questionId = $get('question_id');
                                                                if (!$questionId) return 'در حال بارگذاری سوالات...';

                                                                $question = PollQuestion::find($questionId);
                                                                return $question ? $question->question_text : 'سوالی یافت نشد';
                                                            })
                                                            ->columnSpanFull(),

                                                        Forms\Components\Hidden::make('question_text'),

                                                        Forms\Components\Select::make('score')
                                                            ->label('امتیاز (0-10)')
                                                            ->options([
                                                                '0' => '0 - بسیار ضعیف',
                                                                '1' => '1 - ضعیف',
                                                                '2' => '2 - زیر متوسط',
                                                                '3' => '3 - متوسط رو به پایین',
                                                                '4' => '4 - کمتر از متوسط',
                                                                '5' => '5 - متوسط',
                                                                '6' => '6 - بالاتر از متوسط',
                                                                '7' => '7 - خوب',
                                                                '8' => '8 - بسیار خوب',
                                                                '9' => '9 - عالی',
                                                                '10' => '10 - کامل',
                                                            ])
                                                            ->required()
                                                            ->native(false)
                                                            ->live(),
                                                    ])
                                                    ->columns(2)
                                                    ->addable(false)
                                                    ->defaultItems(0)
                                                    ->deletable(false)
                                                    ->reorderable(false)
                                                    ->collapsible()
                                                    ->visible(fn(Get $get) => $get('poll_id')),
                                            ]),
                                    ])
                                    ->columnSpan(['lg' => 2]),

                                Forms\Components\Group::make()
                                    ->schema([
                                        Forms\Components\Section::make('جمع بندی')
                                            ->schema([
                                                Forms\Components\Placeholder::make('average_score_display')
                                                    ->label('میانگین امتیاز')
                                                    ->content(function (Get $get) {
                                                        $answers = $get('question_answers') ?? [];
                                                        if (empty($answers)) return 'هیچ سوالی پاسخ داده نشده ';

                                                        $scores = array_filter(array_column($answers, 'score'), function ($score) {
                                                            return $score !== null && $score !== '';
                                                        });
                                                        if (empty($scores)) return 'بدون امتیاز ارزیابی شده';

                                                        $avg = round(array_sum($scores) / count($scores), 1);
                                                        return $avg . '/10';
                                                    }),

                                                Forms\Components\Placeholder::make('total_score_display')
                                                    ->label('کل امتیاز')
                                                    ->content(function (Get $get) {
                                                        $answers = $get('question_answers') ?? [];
                                                        if (empty($answers)) return 'هیچ سوالی پاسخ داده نشده ';

                                                        $scores = array_filter(array_column($answers, 'score'), function ($score) {
                                                            return $score !== null && $score !== '';
                                                        });
                                                        if (empty($scores)) return 'بدون امتیاز ارزیابی شده';

                                                        return round(array_sum($scores), 1);
                                                    }),

                                                Forms\Components\Placeholder::make('completion_status')
                                                    ->label('وضعیت تکمیل')
                                                    ->content(function (Get $get) {
                                                        $pollId = $get('poll_id');
                                                        if (!$pollId) return 'ابتدا یک نظرسنجی انتخاب کنید';

                                                        $totalQuestions = PollQuestion::where('poll_id', $pollId)->count();
                                                        $answers = $get('question_answers') ?? [];
                                                        $answeredCount = count(array_filter($answers, function ($answer) {
                                                            return !empty($answer['score']);
                                                        }));

                                                        return "{$answeredCount}/{$totalQuestions} سوال پاسخ داده شده";
                                                    }),
                                            ]),
                                    ])
                                    ->columnSpan(['lg' => 1]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('poll.title')
                    ->label('نظرسنجی')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('company.company_name')
                    ->label('شرکت')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('رای گیرنده')
                    ->searchable()
                    ->default('عمومی'),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('آدرس IP')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                Tables\Columns\TextColumn::make('score')
                    ->label('میانگین امتیاز')
                    ->sortable()
                    ->suffix('/10'),

                Tables\Columns\TextColumn::make('total_score')
                    ->label('کل امتیاز ')
                    ->sortable(),

                Tables\Columns\IconColumn::make('completed_at')
                    ->label('تکمیل شده')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->getStateUsing(fn(PollResponse $record) => !is_null($record->completed_at)),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->jalaliDateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('poll_id')
                    ->label('انتخاب نظرسنجی')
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

                Tables\Filters\SelectFilter::make('company_id')
                    ->label('شرکت')
                    ->options(function () {
                        $user = Auth::user();
                        $query = Company::query();

                        if (!$user->isSuperAdmin()) {
                            if ($user->isAdmin()) {
                                $query->whereHas('conference', function ($q) use ($user) {
                                    $q->where('state_id', $user->state_id);
                                });
                            } elseif ($user->isReviewer()) {
                                $reviewerConferenceIds = $user->reviewingConferences()->pluck('conferences.id');
                                $query->whereIn('conference_id', $reviewerConferenceIds)
                                    ->orWhere('supervisor_id', $user->id);
                            }
                        }

                        return $query->pluck('company_name', 'id');
                    })
                    ->preload(),

                Tables\Filters\Filter::make('وضعیت تکمیل ')
                    ->query(fn(Builder $query) => $query->whereNotNull('completed_at')),

                Tables\Filters\Filter::make('وضعیت ناقص')
                    ->query(fn(Builder $query) => $query->whereNull('completed_at')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListPollResponses::route('/'),
            'create' => Pages\CreatePollResponse::route('/create'),
            'edit' => Pages\EditPollResponse::route('/{record}/edit'),
            'view' => Pages\ViewPollResponse::route('/{record}'),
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

        return $query;

        // Admin can view responses for polls they created or polls related to conferences in their state
        return $query->whereHas('poll', function ($q) use ($user) {
            $q->where('created_by', $user->id)
                ->orWhereHas('conference', function ($q) use ($user) {
                    $q->where('state_id', $user->state_id);
                });
        });
    }

    // Handle form data mutation before create/update
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        return self::processFormData($data);
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        return self::processFormData($data);
    }

    private static function processFormData(array $data): array
    {
        // Process question_answers into the answered JSON field
        if (isset($data['question_answers']) && is_array($data['question_answers'])) {
            $answered = [];
            $totalScore = 0;
            $scoreCount = 0;

            foreach ($data['question_answers'] as $answer) {
                if (!empty($answer['question_id']) && isset($answer['score']) && $answer['score'] !== null && $answer['score'] !== '') {
                    $answered[(string)$answer['question_id']] = [
                        'score' => (float)$answer['score']
                    ];

                    $totalScore += (float)$answer['score'];
                    $scoreCount++;
                }
            }

            $data['answered'] = $answered;

            if ($scoreCount > 0) {
                $data['score'] = round($totalScore / $scoreCount, 1);
                $data['total_score'] = round($totalScore, 1);

                // If all questions are answered, mark as completed
                $pollId = $data['poll_id'] ?? null;
                if ($pollId) {
                    $totalQuestions = PollQuestion::where('poll_id', $pollId)->count();
                    if ($scoreCount >= $totalQuestions) {
                        $data['completed_at'] = now();
                    }
                }
            }

            // Remove the temporary question_answers field
            unset($data['question_answers']);
        }

        // Ensure IP address is set
        if (empty($data['ip_address'])) {
            $data['ip_address'] = request()->ip();
        }

        // Ensure user ID is set
        if (empty($data['responsed_by'])) {
            $data['responsed_by'] = Auth::id();
        }

        return $data;
    }

    // Load data for editing
    public static function mutateFormDataBeforeFill(array $data): array
    {
        // Convert answered JSON back to question_answers format for the form
        if (isset($data['answered']) && is_array($data['answered'])) {
            $questionAnswers = [];

            // Get all questions for this poll to maintain order
            $pollId = $data['poll_id'] ?? null;
            if ($pollId) {
                $questions = PollQuestion::where('poll_id', $pollId)
                    ->orderBy('order')
                    ->get();

                foreach ($questions as $question) {
                    $answer = $data['answered'][(string)$question->id] ?? null;

                    $questionAnswers[] = [
                        'question_id' => $question->id,
                        'question_text' => $question->question_text,
                        'score' => $answer['score'] ?? null,
                    ];
                }

                $data['question_answers'] = $questionAnswers;
            }
        }

        return $data;
    }

    public static function getNavigationLabel(): string
    {
        return __('polls.navigation.response_plural');
    }

    public static function getModelLabel(): string
    {
        return __('polls.navigation.response_model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('polls.navigation.response_model_label');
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

    public static function canViewAny(): bool
    {
        return true;
    }
}
