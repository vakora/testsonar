<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AwardIndicatorResource\Pages;
use App\Models\AwardIndicator;
use App\Models\Page;
use App\Models\Post;
use App\Models\ProductGroup;
use Filament\Forms;
use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Model;

class AwardIndicatorResource extends Resource
{
    protected static ?string $model = AwardIndicator::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'شاخص‌های تندیس';

    protected static ?string $navigationGroup = 'مدیریت سیستم ارزیابی';

    protected static ?int $navigationSort = 20;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Award Indicator Management')
                    ->tabs([
                        Tabs\Tab::make('اطلاعات اصلی')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('عنوان شاخص')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('description')
                                    ->label('توضیحات')
                                    ->maxLength(65535)
                                    ->columnSpanFull(),
                                Forms\Components\Select::make('productGroups')
                                    ->label('گروه‌های محصول')
                                    ->native(false)
                                    ->relationship('productGroups', 'name')
                                    ->preload()
                                    ->disableOptionWhen(function ($value) {
                                        // Get the current record ID (if editing)
                                        $recordId = request()->route('record');

                                        // Check if this product group already has an indicator
                                        $query = AwardIndicator::query()
                                            ->whereHas('productGroups', function (Builder $query) use ($value) {
                                                $query->where('product_groups.id', $value);
                                            });

                                        // Exclude current record if editing
                                        if ($recordId) {
                                            $query->where('id', '!=', $recordId);
                                        }

                                        return $query->exists();
                                    })
                                    ->helperText('توجه: برای هر گروه محصول تنها یک شاخص تندیس می‌توان ایجاد کرد.')
                                    ->required()
                                    ->columnSpanFull(),
                                Forms\Components\Toggle::make('status')
                                    ->label('وضعیت')
                                    ->onIcon('heroicon-s-check')
                                    ->offIcon('heroicon-s-x-mark')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->default(true),
                            ]),
                        Tabs\Tab::make('سوالات')
                            ->schema([
                                Repeater::make('questions')
                                    ->label('سوالات')
                                    ->relationship()
                                    ->schema([
                                        TextInput::make('question_text')
                                            ->label('متن سوال')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),
                                        Textarea::make('description')
                                            ->label('توضیحات')
                                            ->maxLength(1000)
                                            ->columnSpanFull(),
                                        TextInput::make('order')
                                            ->label('ترتیب نمایش')
                                            ->numeric()
                                            ->default(0),
                                        TextInput::make('weight')
                                            ->label('وزن (ضریب اهمیت)')
                                            ->numeric()
                                            ->default(1),
                                        Forms\Components\Toggle::make('status')
                                            ->label('وضعیت')
                                            ->onIcon('heroicon-s-check')
                                            ->offIcon('heroicon-s-x-mark')
                                            ->onColor('success')
                                            ->offColor('danger')
                                            ->default(true),
                                        Section::make('گزینه‌های پاسخ')
                                            ->schema([
                                                Repeater::make('options')
                                                    ->label('گزینه‌ها')
                                                    ->relationship()
                                                    ->schema([
                                                        TextInput::make('option_text')
                                                            ->label('متن گزینه')
                                                            ->required(),
                                                        TextInput::make('score')
                                                            ->label('امتیاز')
                                                            ->numeric()
                                                            ->required()
                                                            ->default(0),
                                                        TextInput::make('order')
                                                            ->label('ترتیب نمایش')
                                                            ->numeric()
                                                            ->default(0),
                                                    ])
                                                    ->columns(3)
                                                    ->defaultItems(4)
                                                    ->addActionLabel('افزودن گزینه')
                                                    ->reorderableWithButtons()
                                                    ->collapsible()
                                                    ->columnSpanFull(),
                                            ])
                                    ])
                                    ->itemLabel(fn(array $state): ?string => $state['question_text'] ?? null)
                                    ->addActionLabel('افزودن سوال')
                                    ->reorderableWithButtons()
                                    ->collapsible()
                                    ->collapsed()
                                    ->columnSpanFull(),
                            ]),
                        Tabs\Tab::make('راهنما و توضیحات')
                            ->schema([
                                RichEditor::make('guide')
                                    ->label('راهنمای ارزیابی')
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('award-guides')
                                    ->columnSpanFull(),
                                TextInput::make('max_score')
                                    ->label('حداکثر امتیاز')
                                    ->numeric()
                                    ->default(100),
                                TextInput::make('min_score')
                                    ->label('حداقل امتیاز قبولی')
                                    ->numeric()
                                    ->default(60),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable(),
                Tables\Columns\TextColumn::make('productGroups.name')
                    ->label('گروه‌های محصول')
                    ->badge()
                    ->searchable(),
                Tables\Columns\IconColumn::make('status')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('danger'),
                Tables\Columns\TextColumn::make('questions_count')
                    ->label('تعداد سوالات')
                    ->counts('questions')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'active' => 'فعال',
                        'inactive' => 'غیرفعال',
                    ]),
                Tables\Filters\SelectFilter::make('product_group')
                    ->label('گروه محصول')
                    ->relationship('productGroups', 'name')
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListAwardIndicators::route('/'),
            'create' => Pages\CreateAwardIndicator::route('/create'),
            'edit' => Pages\EditAwardIndicator::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('questions');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }



    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.poll_group');
    }
    public static function getNavigationLabel(): string
    {
        return __('indicators.labels.award_navigation');
    }
    public static function getModelLabel(): string
    {
        return __('indicators.labels.award_singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('indicators.labels.award_plural');
    }



    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-awardindicators');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-awardindicators');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-awardindicators');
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
