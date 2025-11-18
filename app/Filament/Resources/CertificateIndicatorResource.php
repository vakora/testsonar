<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CertificateIndicatorResource\Pages;
use App\Models\CertificateAnswer;
use App\Models\CertificateIndicator;
use App\Models\ProductGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Repeater;

class CertificateIndicatorResource extends Resource
{
    protected static ?string $model = CertificateIndicator::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationGroup = 'Evaluation';

    protected static ?string $navigationLabel = 'شاخصهای گواهینامه';
    protected static ?int $navigationSort = 30;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Award Indicator Management')
                    ->tabs([
                        Tabs\Tab::make('اطلاعات اصلی')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('عنوان')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('description')
                                    ->label('توضیحات')
                                    ->maxLength(65535)
                                    ->columnSpanFull(),
                                Forms\Components\Toggle::make('status')
                                    ->label('وضعیت')
                                    ->onIcon('heroicon-s-check')
                                    ->offIcon('heroicon-s-x-mark')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->default(true),
                                Forms\Components\Select::make('productGroups')
                                    ->label('گروه‌های محصول')
                                    ->native(false)
                                    ->relationship('productGroups', 'name')
                                    ->preload()
                                    ->disableOptionWhen(function ($value) {
                                        // Get the current record ID (if editing)
                                        $recordId = request()->route('record');

                                        // Check if this product group already has an indicator
                                        $query = CertificateIndicator::query()
                                            ->whereHas('productGroups', function (Builder $query) use ($value) {
                                                $query->where('product_groups.id', $value);
                                            });

                                        // Exclude current record if editing
                                        if ($recordId) {
                                            $query->where('id', '!=', $recordId);
                                        }

                                        return $query->exists();
                                    })
                                    ->helperText('توجه: برای هر گروه محصول تنها یک شاخص گواهینامه می‌توان ایجاد کرد.')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),
                        Tabs\Tab::make('سوالات')
                            ->schema([
                                Forms\Components\Repeater::make('questions')
                                    ->label('سوالات')
                                    ->relationship()
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Textarea::make('question_text')
                                            ->label('متن سوال')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('order')
                                            ->label('ترتیب')
                                            ->numeric()
                                            ->default(0),
                                        Forms\Components\TextInput::make('weight')
                                            ->label('وزن')
                                            ->numeric()
                                            ->default(1.00),
                                        Forms\Components\Section::make('گزینه ها')
                                            ->schema([
                                                Forms\Components\Repeater::make('options')
                                                    ->label('پاسخ')
                                                    ->relationship()
                                                    ->collapsible()
                                                    ->schema([
                                                        Forms\Components\TextInput::make('option_text')
                                                            ->label('متن گزینه')
                                                            ->required(),
                                                        Forms\Components\TextInput::make('score')
                                                            ->label('امتیاز')
                                                            ->numeric()
                                                            ->required(),
                                                        Forms\Components\TextInput::make('order')
                                                            ->label('ترتیب')
                                                            ->numeric()
                                                            ->default(0),
                                                    ])
                                                    ->columns(3)

                                                    ->collapseAllAction(
                                                        fn(Action $action) => $action->label('جمع کردن پاسخ ها'),
                                                    )
                                                    ->addActionLabel('افزودن پاسخ جدید')
                                                    ->itemLabel(fn(array $state): ?string => $state['option_text'] ?? null) // Changed from 'name' to 'question_text'

                                                    ->defaultItems(4)
                                                    ->minItems(2)
                                                    ->reorderable()
                                            ])
                                    ])
                                    ->addActionLabel('افزودن سوال جدید')

                                    ->collapseAllAction(
                                        fn(Action $action) => $action->label('جمع کردن سوالات'),
                                    )
                                    ->itemLabel(fn(array $state): ?string => $state['question_text'] ?? null) // Changed from 'name' to 'question_text'
                                    ->columns(3)
                                    ->reorderable()
                            ]),
                        Tabs\Tab::make('راهنما و توضیحات')
                            ->schema([
                                RichEditor::make('guide')
                                    ->label('راهنمای ارزیابی')
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('certificate-guides')
                                    ->columnSpanFull(),
                                TextInput::make('max_score')
                                    ->label('حداکثر امتیاز')
                                    ->numeric()
                                    ->default(100),
                                TextInput::make('min_score')
                                    ->label('حداقل امتیاز قبولی')
                                    ->numeric()
                                    ->default(0),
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
                Tables\Columns\TextColumn::make('questions_count')
                    ->label('تعداد سوالات')
                    ->counts('questions'),
                Tables\Columns\TextColumn::make('productGroups.name')
                    ->label('گروه محصولات')
                    ->badge(),
                Tables\Columns\IconColumn::make('status')
                    ->label('وضعیت')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->jalaliDateTime()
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

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCertificateIndicators::route('/'),
            'create' => Pages\CreateCertificateIndicator::route('/create'),
            'edit' => Pages\EditCertificateIndicator::route('/{record}/edit'),
        ];
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.poll_group');
    }



    public static function getNavigationLabel(): string
    {
        return __('indicators.labels.certificate_navigation');
    }
    public static function getModelLabel(): string
    {
        return __('indicators.labels.certificate_singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('indicators.labels.certificate_plural');
    }


    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-certificateindicators');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-certificateindicators');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->can('delete-certificateindicators');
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
