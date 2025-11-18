<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostCategoryResource\Pages;
use App\Models\PostCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PostCategoryResource extends Resource
{
    protected static ?string $model = PostCategory::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';


    protected static ?int $navigationSort = 10;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('content.category.insert_category'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('content.category.title'))
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(string $operation, $state, Forms\Set $set) =>
                            $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->label(__('content.category.slug'))
                            ->maxLength(255)
                            ->unique(PostCategory::class, 'slug', ignoreRecord: true),

                        Forms\Components\Select::make('parent_id')
                            ->label(__('content.category.parent_category'))
                            ->relationship('parent', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Textarea::make('description')
                            ->label(__('content.category.description'))
                            ->maxLength(65535)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('order')
                            ->label(__('content.category.order'))
                            ->numeric()
                            ->default(0),
                    ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام دسته بندی')
                    ->searchable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable(),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label('دسته بندی والد')
                    ->searchable(),

                Tables\Columns\TextColumn::make('order')
                    ->label('ترتیب')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function (Model $record, Tables\Actions\DeleteAction $action) {
                        // Check if category has published posts
                        $publishedPostsCount = $record->posts()
                            ->where('status', 'published') // Adjust this condition based on your status field
                            ->count();

                        if ($publishedPostsCount > 0) {
                            Notification::make()
                                ->danger()
                                ->title('Cannot Delete Category')
                                ->body("This category has {$publishedPostsCount} published post(s). Please reassign or delete the posts before deleting this category.")
                                ->persistent()
                                ->send();

                            $action->cancel();
                        }

                        // Check if category has child categories
                        $childrenCount = $record->children()->count();
                        if ($childrenCount > 0) {
                            Notification::make()
                                ->danger()
                                ->title('Cannot Delete Category')
                                ->body("This category has {$childrenCount} child categor(y/ies). Please reassign or delete the child categories first.")
                                ->persistent()
                                ->send();

                            $action->cancel();
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPostCategories::route('/'),
            'create' => Pages\CreatePostCategory::route('/create'),
            'edit' => Pages\EditPostCategory::route('/{record}/edit'),
        ];
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.content_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('content.navigation.category_label');
    }

    public static function getModelLabel(): string
    {
        return __('content.navigation.category_model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('content.navigation.category_plural_label');
    }
    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-post');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-post');
    }

    public static function canDelete(Model $record): bool
    {
        //return auth()->user()->can('delete-post');
        return true;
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
