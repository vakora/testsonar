<?php

namespace App\Livewire\Front\Page;

use Filament\Forms\Components\Component;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Get;
use App\Models\Poll;
use App\Models\PollQuestion;

class PollQuestionsForm extends Component
{
    protected string $view = 'filament.forms.components.poll-questions-form';

    public static function make(string $name = 'poll_questions'): static
    {
        return app(static::class, ['name' => $name]);
    }

    public function getChildComponents(): array
    {
        return [
            Section::make(__('polls.response.questions'))
                ->schema(function (Get $get) {
                    $pollId = $get('poll_id');

                    if (!$pollId) {
                        return [
                            Placeholder::make('no_poll_selected')
                                ->content(__('polls.response.select_poll_first'))
                                ->extraAttributes(['class' => 'text-center text-gray-500 py-8']),
                        ];
                    }

                    $poll = Poll::with(['questions' => function ($query) {
                        $query->orderBy('order');
                    }])->find($pollId);

                    if (!$poll || $poll->questions->isEmpty()) {
                        return [
                            Placeholder::make('no_questions')
                                ->content(__('polls.response.no_questions_available'))
                                ->extraAttributes(['class' => 'text-center text-gray-500 py-8']),
                        ];
                    }

                    $schema = [];

                    foreach ($poll->questions as $index => $question) {
                        $schema[] = Grid::make()
                            ->columns(1)
                            ->schema([
                                Placeholder::make("question_{$question->id}_text")
                                    ->label(__('polls.response.question_number', ['number' => $index + 1]))
                                    ->content(fn () => new \Illuminate\Support\HtmlString(
                                        '<div class="mb-3 text-base font-medium text-gray-900 dark:text-gray-100">' .
                                        e($question->question_text) .
                                        '</div>'
                                    )),

                                Select::make("answered.{$question->id}")
                                    ->label(__('polls.response.your_score'))
                                    ->options([
                                        0 => '0 - ' . __('polls.response.very_poor'),
                                        1 => '1 - ' . __('polls.response.poor'),
                                        2 => '2 - ' . __('polls.response.below_average'),
                                        3 => '3 - ' . __('polls.response.fair'),
                                        4 => '4 - ' . __('polls.response.below_good'),
                                        5 => '5 - ' . __('polls.response.average'),
                                        6 => '6 - ' . __('polls.response.above_average'),
                                        7 => '7 - ' . __('polls.response.good'),
                                        8 => '8 - ' . __('polls.response.very_good'),
                                        9 => '9 - ' . __('polls.response.excellent'),
                                        10 => '10 - ' . __('polls.response.perfect'),
                                    ])
                                    ->required()
                                    ->native(false)
                                    ->placeholder(__('polls.response.select_score'))
                                    ->hint(__('polls.response.score_hint'))
                                    ->hintColor('gray')
                                    ->extraAttributes([
                                        'class' => 'poll-question-select',
                                        'data-question-id' => $question->id,
                                    ]),
                            ])
                            ->extraAttributes([
                                'class' => 'poll-question-container p-4 border border-gray-200 dark:border-gray-700 rounded-lg mb-4 bg-gray-50 dark:bg-gray-800/50',
                            ]);
                    }

                    return $schema;
                })
                ->visible(fn (Get $get) => $get('poll_id'))
                ->extraAttributes(['class' => 'poll-questions-section']),
        ];
    }
}

// Updated CreatePollResponse with dynamic form loading
<?php

namespace App\Filament\Resources\PollResponseResource\Pages;

use App\Filament\Resources\PollResponseResource;
use App\Models\Poll;
use App\Models\PollQuestion;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Get;
use Filament\Forms\Set;

class CreatePollResponseWithDynamicForm extends CreateRecord
{
    protected static string $resource = PollResponseResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('polls.response.basic_information'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('poll_id')
                                    ->label(__('polls.response.poll'))
                                    ->options(function () {
                                        $user = auth()->user();
                                        $query = Poll::query();

                                        if (!$user->isSuperAdmin()) {
                                            $query->where(function ($q) use ($user) {
                                                $q->where('created_by', $user->id)
                                                    ->orWhereHas('conference', function ($q) use ($user) {
                                                        $q->where('state_id', $user->state_id);
                                                    });
                                            });
                                        }

                                        return $query->with('conference')->get()->mapWithKeys(function ($poll) {
                                            $conferenceName = $poll->conference ? $poll->conference->name : __('polls.response.no_conference');
                                            return [$poll->id => $poll->title . ' (' . $conferenceName . ')'];
                                        });
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, Set $set) {
                                        // Clear previous answers when poll changes
                                        $set('answered', []);
                                    }),

                                Select::make('responsed_by')
                                    ->label(__('polls.response.broker'))
                                    ->options(function () {
                                        return \App\Models\User::role('broker')->pluck('name', 'id');
                                    })
                                    ->default(auth()->id())
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('user_phone')
                                    ->label(__('polls.response.customer_phone'))
                                    ->required()
                                    ->tel()
                                    ->rule('regex:/^09[0-9]{9}$/')
                                    ->placeholder('09123456789')
                                    ->helperText(__('polls.response.phone_helper')),

                                DatePicker::make('purchase_date')
                                    ->label(__('polls.response.purchase_date'))
                                    ->required()
                                    ->native(false)
                                    ->displayFormat('Y/m/d')
                                    ->maxDate(now()),
                            ]),

                        Hidden::make('response_type')
                            ->default('private'),

                        Hidden::make('ip_address')
                            ->default(request()->ip()),
                    ]),

                // Dynamic Questions Section
                Section::make(__('polls.response.questions'))
                    ->schema(function (Get $get) {
                        $pollId = $get('poll_id');

                        if (!$pollId) {
                            return [
                                Placeholder::make('select_poll_message')
                                    ->content(new \Illuminate\Support\HtmlString(
                                        '<div class="py-12 text-center">' .
                                        '<div class="mb-4 text-6xl text-gray-400">📋</div>' .
                                        '<h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-gray-100">' .
                                        __('polls.response.select_poll_first') .
                                        '</h3>' .
                                        '<p class="text-gray-500">' .
                                        __('polls.response.select_poll_description') .
                                        '</p>' .
                                        '</div>'
                                    )),
                            ];
                        }

                        $poll = Poll::with(['questions' => function ($query) {
                            $query->orderBy('order');
                        }])->find($pollId);

                        if (!$poll) {
                            return [
                                Placeholder::make('poll_not_found')
                                    ->content(__('polls.response.poll_not_found')),
                            ];
                        }

                        if ($poll->questions->isEmpty()) {
                            return [
                                Placeholder::make('no_questions')
                                    ->content(new \Illuminate\Support\HtmlString(
                                        '<div class="py-8 text-center">' .
                                        '<div class="mb-4 text-4xl text-gray-400">❓</div>' .
                                        '<p class="text-gray-500">' .
                                        __('polls.response.no_questions_available') .
                                        '</p>' .
                                        '</div>'
                                    )),
                            ];
                        }

                        // Poll info
                        $schema = [
                            Placeholder::make('poll_info')
                                ->content(new \Illuminate\Support\HtmlString(
                                    '<div class="p-4 mb-6 border border-blue-200 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">' .
                                    '<h4 class="mb-2 font-medium text-blue-900 dark:text-blue-100">' . e($poll->title) . '</h4>' .
                                    '<p class="text-sm text-blue-700 dark:text-blue-300">' .
                                    __('polls.response.questions_count', ['count' => $poll->questions->count()]) .
                                    '</p>' .
                                    '</div>'
                                )),
                        ];

                        // Add questions
                        foreach ($poll->questions as $index => $question) {
                            $schema[] = Grid::make()
                                ->columns(1)
                                ->schema([
                                    Placeholder::make("question_{$question->id}_header")
                                        ->content(new \Illuminate\Support\HtmlString(
                                            '<div class="mb-3">' .
                                            '<div class="flex items-center gap-2 mb-2">' .
                                            '<span class="inline-flex items-center justify-center w-6 h-6 text-xs font-medium text-white bg-blue-500 rounded-full">' .
                                            ($index + 1) .
                                            '</span>' .
                                            '<span class="text-sm font-medium text-gray-600 dark:text-gray-400">' .
                                            __('polls.response.question_number', ['number' => $index + 1]) .
                                            '</span>' .
                                            '</div>' .
                                            '<div class="text-base font-medium text-gray-900 dark:text-gray-100">' .
                                            e($question->question_text) .
                                            '</div>' .
                                            '</div>'
                                        )),

                                    Select::make("answered.{$question->id}")
                                        ->label(__('polls.response.your_score'))
                                        ->options([
                                            0 => '0 - ' . __('polls.response.very_poor') . ' 😞',
                                            1 => '1 - ' . __('polls.response.poor'),
                                            2 => '2 - ' . __('polls.response.below_average'),
                                            3 => '3 - ' . __('polls.response.fair'),
                                            4 => '4 - ' . __('polls.response.below_good'),
                                            5 => '5 - ' . __('polls.response.average') . ' 😐',
                                            6 => '6 - ' . __('polls.response.above_average'),
                                            7 => '7 - ' . __('polls.response.good'),
                                            8 => '8 - ' . __('polls.response.very_good'),
                                            9 => '9 - ' . __('polls.response.excellent'),
                                            10 => '10 - ' . __('polls.response.perfect') . ' 😊',
                                        ])
                                        ->required()
                                        ->native(false)
                                        ->placeholder(__('polls.response.select_score'))
                                        ->hint(__('polls.response.score_hint'))
                                        ->hintColor('gray'),
                                ])
                                ->extraAttributes([
                                    'class' => 'poll-question-item p-4 border border-gray-200 dark:border-gray-700 rounded-lg mb-4 bg-white dark:bg-gray-800',
                                ]);
                        }

                        return $schema;
                    })
                    ->visible(fn (Get $get) => $get('poll_id'))
                    ->extraAttributes(['class' => 'poll-questions-section']),
            ])
            ->columns(1);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set the current user as the respondent if not set
        if (!isset($data['responsed_by'])) {
            $data['responsed_by'] = auth()->id();
        }

        // Set response type as private (since this is created by broker)
        $data['response_type'] = 'private';

        // Set IP address
        $data['ip_address'] = request()->ip();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return __('polls.response.created_successfully');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label(__('common.back'))
                ->url($this->getResource()::getUrl('index'))
                ->icon('heroicon-o-arrow-left')
                ->color('gray'),
        ];
    }
}
