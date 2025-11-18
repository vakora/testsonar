<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyEvaluationSettingResource\Pages;
use App\Models\CompanyEvaluationSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CompanyEvaluationSettingResource extends Resource
{
    protected static ?string $model = CompanyEvaluationSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationLabel = 'تنظیمات ارزیابی شرکتها';

    protected static ?string $modelLabel = 'تنظیمات ارزیابی';

    protected static ?string $pluralModelLabel = 'تنظیمات ارزیابی شرکتها';

    protected static ?string $navigationGroup = 'مدیریت شرکتها';

    protected static ?int $navigationSort = 2;

    // Only SuperAdmin and Admin can access
    public static function canAccess(): bool
    {
        $user = Auth::user();
        return $user && ($user->isSuperAdmin() || $user->isAdmin());
    }

    /**
     * Control which users can access this resource
     */
    public static function canViewAny(): bool
    {
        return true;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات فیلد ارزیابی')
                    ->schema([
                        Forms\Components\TextInput::make('field_title')
                            ->label('عنوان فیلد')
                            ->required()
                            ->maxLength(255)
                            ->helperText('عنوانی که برای کاربران نمایش داده می‌شود'),

                        Forms\Components\Select::make('field_type')
                            ->label('نوع فیلد')
                            ->options([
                                'file' => 'آپلود فایل',
                                'image' => 'آپلود تصویر',
                                'document' => 'آپلود سند',
                            ])
                            ->default('file')
                            ->required(),

                        Forms\Components\Textarea::make('description')
                            ->label('توضیحات')
                            ->rows(3)
                            ->helperText('توضیحات اضافی برای راهنمایی کاربران'),

                        Forms\Components\TagsInput::make('allowed_extensions')
                            ->label('پسوندهای مجاز')
                            ->placeholder('pdf, jpg, png, doc, docx')
                            ->helperText('پسوندهای مجاز برای آپلود (خالی = همه فرمت‌ها)'),

                        Forms\Components\TextInput::make('max_file_size')
                            ->label('حداکثر حجم فایل (کیلوبایت)')
                            ->numeric()
                            ->default(2048)
                            ->required()
                            ->helperText('حداکثر حجم فایل به کیلوبایت (2048 = 2MB)'),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('ترتیب نمایش')
                            ->numeric()
                            ->default(0)
                            ->helperText('عدد کمتر = نمایش زودتر'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('تنظیمات')
                    ->schema([
                        Forms\Components\Toggle::make('is_required')
                            ->label('اجباری')
                            ->helperText('آیا پر کردن این فیلد اجباری است؟'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('فعال')
                            ->default(true)
                            ->helperText('آیا این فیلد در فرم نمایش داده شود؟'),
                    ])
                    ->columns(2),

                Forms\Components\Hidden::make('created_by')
                    ->default(Auth::id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('field_title')
                    ->label('عنوان فیلد')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('field_type')
                    ->label('نوع فیلد')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'file' => 'gray',
                        'image' => 'success',
                        'document' => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('allowed_extensions')
                    ->label('پسوندهای مجاز')
                    //->formatStateUsing(fn($state) => $state ? implode(', ', $state) : 'همه فرمت‌ها')
                    ->limit(30),

                Tables\Columns\TextColumn::make('max_file_size')
                    ->label('حداکثر حجم')
                    ->formatStateUsing(fn($state) => $state < 1024 ? $state . ' KB' : round($state / 1024, 1) . ' MB'),

                Tables\Columns\IconColumn::make('is_required')
                    ->label('اجباری')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('ترتیب')
                    ->sortable(),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label('ایجادکننده')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('field_type')
                    ->label('نوع فیلد')
                    ->options([
                        'file' => 'آپلود فایل',
                        'image' => 'آپلود تصویر',
                        'document' => 'آپلود سند',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('وضعیت')
                    ->placeholder('همه')
                    ->trueLabel('فعال')
                    ->falseLabel('غیرفعال'),

                Tables\Filters\TernaryFilter::make('is_required')
                    ->label('اجباری بودن')
                    ->placeholder('همه')
                    ->trueLabel('اجباری')
                    ->falseLabel('اختیاری'),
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
            ])
            ->defaultSort('sort_order', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanyEvaluationSettings::route('/'),
            'create' => Pages\CreateCompanyEvaluationSetting::route('/create'),
            'view' => Pages\ViewCompanyEvaluationSetting::route('/{record}'),
            'edit' => Pages\EditCompanyEvaluationSetting::route('/{record}/edit'),
        ];
    }



    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.system_settings');
    }

    public static function getNavigationLabel(): string
    {
        return __('مدیریت کارگزاران');
    }
    public static function getModelLabel(): string
    {
        return __('اسناد کارگزار');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ایجاد فیلد کارگزار');
    }
}
