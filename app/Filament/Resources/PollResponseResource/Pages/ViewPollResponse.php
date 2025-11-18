<?php

namespace App\Filament\Resources\PollResponseResource\Pages;

use App\Filament\Resources\PollResponseResource;
use App\Models\Poll;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\HtmlString;

class ViewPollResponse extends ViewRecord
{
    protected static string $resource = PollResponseResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Response Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('poll.title')
                            ->label('Poll Title'),

                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Respondent')
                            ->default('Anonymous'),

                        Infolists\Components\TextEntry::make('user_phone')
                            ->label('Phone Number'),

                        Infolists\Components\TextEntry::make('response_type')
                            ->label('Response Type')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'public' => 'success',
                                'private' => 'warning',
                            }),

                        Infolists\Components\TextEntry::make('ip_address')
                            ->label('IP Address'),

                        Infolists\Components\TextEntry::make('response_date')
                            ->label('Response Date')
                            ->dateTime(),

                        Infolists\Components\TextEntry::make('purchase_date')
                            ->label('Purchase Date')
                            ->date(),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Questions & Answers')
                    ->schema([
                        Infolists\Components\TextEntry::make('questions_answers')
                            ->label('')
                            ->formatStateUsing(function ($record) {
                                return $this->renderQuestionsAndAnswers($record);
                            })
                            ->html(),
                    ]),

                Infolists\Components\Section::make('Summary')
                    ->schema([
                        Infolists\Components\TextEntry::make('average_score')
                            ->label('Average Score')
                            ->formatStateUsing(function ($record) {
                                if ($record->answered) {
                                    $scores = collect($record->answered)->pluck('score')->filter()->map(fn($score) => (float)$score);
                                    if ($scores->count() > 0) {
                                        return round($scores->avg(), 1) . '/10';
                                    }
                                }
                                return $record->score ? $record->score . '/10' : 'N/A';
                            })
                            ->badge()
                            ->color(function ($record) {
                                if ($record->answered) {
                                    $scores = collect($record->answered)->pluck('score')->filter()->map(fn($score) => (float)$score);
                                    if ($scores->count() > 0) {
                                        $avg = round($scores->avg(), 1);
                                        return match (true) {
                                            $avg >= 8 => 'success',
                                            $avg >= 6 => 'info',
                                            $avg >= 4 => 'warning',
                                            default => 'danger',
                                        };
                                    }
                                }
                                return 'gray';
                            }),

                        Infolists\Components\TextEntry::make('questions_answered')
                            ->label('Questions Answered')
                            ->formatStateUsing(function ($record) {
                                if ($record->answered) {
                                    $answered = collect($record->answered)->filter(fn($item) => isset($item['score']));
                                    $total = $record->poll->questions()->count();
                                    return $answered->count() . '/' . $total;
                                }
                                return '0/0';
                            })
                            ->badge()
                            ->color(function ($record) {
                                if ($record->answered) {
                                    $answered = collect($record->answered)->filter(fn($item) => isset($item['score']));
                                    $total = $record->poll->questions()->count();
                                    $percentage = $total > 0 ? ($answered->count() / $total) * 100 : 0;

                                    return match (true) {
                                        $percentage === 100 => 'success',
                                        $percentage >= 75 => 'info',
                                        $percentage >= 50 => 'warning',
                                        default => 'danger',
                                    };
                                }
                                return 'gray';
                            }),

                        Infolists\Components\TextEntry::make('total_score')
                            ->label('Total Score')
                            ->formatStateUsing(function ($record) {
                                if ($record->answered) {
                                    $scores = collect($record->answered)->pluck('score')->filter()->map(fn($score) => (float)$score);
                                    if ($scores->count() > 0) {
                                        return round($scores->sum(), 1);
                                    }
                                }
                                return $record->total_score ?? 'N/A';
                            }),

                        Infolists\Components\TextEntry::make('completed_at')
                            ->label('Completed At')
                            ->dateTime()
                            ->placeholder('Not completed'),
                    ])
                    ->columns(2),
            ]);
    }

    private function renderQuestionsAndAnswers($record): HtmlString
    {
        if (!$record->answered || !$record->poll) {
            return new HtmlString('<div class="py-8 text-center text-gray-500 dark:text-gray-400">No answers found for this response.</div>');
        }

        $poll = Poll::with(['questions' => function ($query) {
            $query->orderBy('order');
        }])->find($record->poll_id);

        if (!$poll || !$poll->questions || $poll->questions->count() === 0) {
            return new HtmlString('<div class="py-8 text-center text-gray-500 dark:text-gray-400">No questions found for this poll.</div>');
        }

        $html = '<div class="space-y-4">';

        foreach ($poll->questions as $index => $question) {
            $questionId = (string)$question->id;
            $answer = $record->answered[$questionId] ?? null;

            $html .= '<div class="p-4 border border-gray-200 rounded-lg bg-gray-50 dark:bg-gray-800 dark:border-gray-700">';

            // Question header
            $html .= '<div class="flex items-start justify-between mb-3">';
            $html .= '<h4 class="text-sm font-semibold leading-5 text-gray-900 dark:text-gray-100">';
            $html .= '<span class="mr-2 text-blue-600 dark:text-blue-400">Q' . ($index + 1) . '.</span>';
            $html .= e($question->question_text);
            $html .= '</h4>';
            $html .= '</div>';

            // Question type and scale info
            if ($question->question_type) {
                $html .= '<div class="mb-2">';
                $html .= '<span class="inline-flex items-center px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded dark:bg-gray-700 dark:text-gray-300">';
                $html .= ucfirst($question->question_type);
                if ($question->scale_min !== null && $question->scale_max !== null) {
                    $html .= ' (Scale: ' . $question->scale_min . '-' . $question->scale_max . ')';
                }
                $html .= '</span>';
                $html .= '</div>';
            }

            if ($answer && isset($answer['score'])) {
                $score = (float)$answer['score'];
                $scoreColor = $this->getScoreColor($score);
                $scoreText = $this->getScoreText($score);

                // Score display
                $html .= '<div class="flex items-center gap-4 mb-3">';
                $html .= '<div class="flex items-center gap-2">';
                $html .= '<span class="text-sm font-medium text-gray-600 dark:text-gray-400">Score:</span>';
                $html .= '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-' . $scoreColor . '-100 text-' . $scoreColor . '-800 dark:bg-' . $scoreColor . '-900 dark:text-' . $scoreColor . '-200">';
                $html .= $score . '/10 - ' . $scoreText;
                $html .= '</span>';
                $html .= '</div>';
                $html .= '</div>';

                // Score bar
                $percentage = ($score / 10) * 100;
                $html .= '<div class="w-full h-3 mb-3 bg-gray-200 rounded-full dark:bg-gray-600">';
                $html .= '<div class="bg-' . $scoreColor . '-500 h-3 rounded-full transition-all duration-300 dark:bg-' . $scoreColor . '-400" style="width: ' . $percentage . '%"></div>';
                $html .= '</div>';

                // Comment if exists
                if (!empty($answer['comment'])) {
                    $html .= '<div class="p-3 mt-3 border border-blue-200 rounded-md bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">';
                    $html .= '<span class="text-sm font-medium text-blue-700 dark:text-blue-300">Comment:</span>';
                    $html .= '<p class="mt-1 text-sm text-blue-800 dark:text-blue-200">' . e($answer['comment']) . '</p>';
                    $html .= '</div>';
                }

                // Answer timestamp if available
                if (!empty($answer['answered_at'])) {
                    $html .= '<div class="mt-2">';
                    $html .= '<span class="text-xs text-gray-500 dark:text-gray-400">Answered: ' . date('M j, Y H:i', strtotime($answer['answered_at'])) . '</span>';
                    $html .= '</div>';
                }
            } else {
                // No answer provided
                $html .= '<div class="flex items-center gap-2">';
                $html .= '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">';
                $html .= 'Not Answered';
                $html .= '</span>';
                $html .= '</div>';
            }

            $html .= '</div>';
        }

        $html .= '</div>';

        return new HtmlString($html);
    }

    private function getScoreText($score): string
    {
        if ($score === null) return 'Not Answered';

        return match (true) {
            $score >= 9 => 'Excellent',
            $score >= 8 => 'Very Good',
            $score >= 7 => 'Good',
            $score >= 6 => 'Above Average',
            $score >= 5 => 'Average',
            $score >= 4 => 'Below Average',
            $score >= 3 => 'Fair',
            $score >= 2 => 'Poor',
            default => 'Very Poor',
        };
    }

    private function getScoreColor($score): string
    {
        if ($score === null) return 'gray';

        return match (true) {
            $score >= 8 => 'green',
            $score >= 6 => 'blue',
            $score >= 4 => 'yellow',
            default => 'red',
        };
    }
}
