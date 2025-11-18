<?php

namespace App\Filament\Resources\PollResource\RelationManagers;

use App\Models\PollResponse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResponsesRelationManager extends RelationManager
{
    protected static string $relationship = 'responses';


    public function __construct()
    {
        static::$title = __('polls.relation.view_response');
    }


    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Respondent')
                    ->searchable()
                    ->default('Anonymous'),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->searchable(),

                Tables\Columns\TextColumn::make('total_score')
                    ->label('Score')
                    ->sortable(),

                Tables\Columns\TextColumn::make('completed_at')
                    ->label('Completed')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Started')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('completed')
                    ->query(fn (Builder $query) => $query->whereNotNull('completed_at')),

                Tables\Filters\Filter::make('incomplete')
                    ->query(fn (Builder $query) => $query->whereNull('completed_at')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalContent(function (PollResponse $record) {
                        $answers = $record->answers()->with(['question', 'option'])->get();
                        $content = '<div class="space-y-4 p-4">';

                        foreach ($answers as $answer) {
                            $content .= '<div class="border p-3 rounded-lg">';
                            $content .= '<p class="font-bold">' . e($answer->question->question_text) . '</p>';

                            if ($answer->option) {
                                $content .= '<p class="mt-1">Answer: ' . e($answer->option->option_text) . '</p>';
                                $content .= '<p class="text-sm text-gray-500">Score: ' . $answer->score . '</p>';
                            } elseif ($answer->custom_answer) {
                                $content .= '<p class="mt-1">Answer: ' . e($answer->custom_answer) . '</p>';
                            }

                            $content .= '</div>';
                        }

                        $content .= '</div>';

                        return new \Illuminate\Support\HtmlString($content);
                    }),

                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
