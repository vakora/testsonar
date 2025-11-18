<?php

namespace App\Filament\Resources\PollResource\RelationManagers;

use App\Filament\Resources\PollQuestionResource;
use App\Models\PollQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    public function __construct()
    {
        static::$title = __('polls.relation.poll_questions');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('question_text')
                    ->label(__('polls.questions.title'))
                    ->required()
                    ->maxLength(65535)
                    ->columnSpanFull(),



                Forms\Components\Toggle::make('is_required')
                    ->label(__('polls.questions.is_required'))
                    ->default(true),

                Forms\Components\Hidden::make('has_default_options')
                    ->default(false),



                Forms\Components\TextInput::make('order')
                    ->label(__('polls.options.order'))
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question_text')
            ->columns([
                Tables\Columns\TextColumn::make('question_text')
                    ->label(__('polls.questions.title'))
                    ->limit(50),



                Tables\Columns\IconColumn::make('is_required')
                    ->label(__('polls.questions.required'))
                    ->boolean(),


                Tables\Columns\TextColumn::make('order')
                    ->label(__('polls.table.options_order'))
                    ->sortable(),
            ])
            ->defaultSort('order')
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label(__('polls.options.create_question')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('order');
    }
}
