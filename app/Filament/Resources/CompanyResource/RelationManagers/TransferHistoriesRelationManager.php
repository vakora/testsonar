<?php

namespace App\Filament\Resources\CompanyResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransferHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'transferHistories';

    protected static ?string $recordTitleAttribute = 'id';
    protected static ?string $title = 'تاریخچه انتقال پرونده';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('id')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fromUser.name')
                    ->label('از ')
                    ->default('New Assignment'),
                Tables\Columns\TextColumn::make('toUser.name')
                    ->label('به '),
                Tables\Columns\TextColumn::make('notes')
                    ->label('یادداشت')
                    ->wrap(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ انتقال')
                    ->jalaliDateTime(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Remove create action as histories are generated automatically
            ])
            ->actions([
                // Probably don't need edit or delete actions
            ])
            ->bulkActions([
                // Probably don't need bulk actions
            ])
            ->emptyStateHeading('هیچ تاریخچه انتقالی وجود ندارد')
            ->emptyStateDescription('این پرونده هنوز منتقل نشده است.')
            ->emptyStateIcon('heroicon-o-document-text');
    }
}
