<?php
// app/Filament/Resources/TicketDepartmentResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketDepartmentResource\Pages;
use App\Models\TicketDepartment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TicketDepartmentResource extends Resource
{
    protected static ?string $model = TicketDepartment::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'Ticket Management';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات دپارتمان')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('نام')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        Forms\Components\TextInput::make('slug')
                            ->label('اسلاگ')
                            ->required()
                            ->maxLength(255)
                            ->unique(TicketDepartment::class, 'slug', ignoreRecord: true),

                        Forms\Components\Textarea::make('description')
                            ->label('توضیحات')
                            ->maxLength(1000)
                            ->rows(3),

                        Forms\Components\ColorPicker::make('color')
                            ->label('رنگ')
                            ->default('#6366f1'),

                        Forms\Components\Select::make('icon')
                            ->label('آیکون')
                            ->options([
                                'heroicon-o-folder' => 'پوشه',
                                'heroicon-o-cog-6-tooth' => 'تنظیمات',
                                'heroicon-o-bug-ant' => 'باگ',
                                'heroicon-o-light-bulb' => 'درخواست قابلیت',
                                'heroicon-o-question-mark-circle' => 'پشتیبانی',
                                'heroicon-o-shield-check' => 'امنیت',
                                'heroicon-o-currency-dollar' => 'صورت‌حساب',
                                'heroicon-o-user-group' => 'عمومی',
                            ])
                            ->default('heroicon-o-folder'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('فعال است')
                            ->default(true),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('ترتیب مرتب‌سازی')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('اسلاگ')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\ColorColumn::make('color')
                    ->label('رنگ'),

                Tables\Columns\IconColumn::make('icon')
                    ->label('آیکون')
                    ->icon(fn($record) => $record->icon),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('فعال است'),

                Tables\Columns\TextColumn::make('active_tickets_count')
                    ->label('تعداد تیکت‌های فعال')
                    ->badge()
                    ->color('warning')
                    ->getStateUsing(fn($record) => $record->active_tickets_count),

                Tables\Columns\TextColumn::make('total_tickets_count')
                    ->label('کل تیکت‌ها')
                    ->badge()
                    ->color('info')
                    ->getStateUsing(fn($record) => $record->total_tickets_count),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('ترتیب مرتب‌سازی')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('وضعیت فعال بودن'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('ویرایش'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف گروهی'),
                ]),
            ])
            ->defaultSort('sort_order');
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTicketDepartments::route('/'),
            'create' => Pages\CreateTicketDepartment::route('/create'),
            'edit' => Pages\EditTicketDepartment::route('/{record}/edit'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return 'دپارتمانهای تیکت';
    }

    public static function getModelLabel(): string
    {
        return 'دپارتمان';
    }

    public static function getPluralModelLabel(): string
    {
        return 'دپارتمانها';
    }

    public static function getNavigationGroup(): string
    {
        return 'مدیریت تیکت‌ها';
    }
}
