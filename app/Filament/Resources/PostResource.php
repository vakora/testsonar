<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Filament\SEO\SEO;
use \Illuminate\Support\Str;


class PostResource extends Resource
{
    protected static ?string $model = Post::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Tabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make(__('content.post.content_tab'))
                            ->schema([
                                Forms\Components\Section::make(__('content.page.insert_page'))
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label(__('content.post.title'))
                                            ->required()
                                            ->maxLength(255)
                                            ->afterStateUpdated(function ($state, Forms\Set $set, ?string $operation = null) {
                                                // Check if state is not null before trying to use it
                                                if ($state !== null) {
                                                    // Use a Persian-friendly slug generator
                                                    $set('slug', self::makePersianSlug($state));
                                                }
                                            }),

                                        Forms\Components\TextInput::make('slug')
                                            ->required()
                                            ->label(__('content.post.slug'))
                                            ->maxLength(255)
                                            ->unique(Post::class, 'slug', ignoreRecord: true)
                                            ->prefix("تولید خودکار نامک")
                                            ->suffixAction(
                                                Forms\Components\Actions\Action::make('generateSlug')
                                                    ->icon('heroicon-m-arrow-path')
                                                    ->tooltip('Generate slug from title')
                                                    ->action(function (Forms\Get $get, Forms\Set $set) {
                                                        $title = $get('title');
                                                        if (!empty($title)) {
                                                            // Use the static method to generate a Persian-friendly slug
                                                            $set('slug', self::makePersianSlug($title));
                                                        }
                                                    })
                                            )
                                            ->afterStateUpdated(function ($state, Forms\Set $set, ?string $operation = null) {
                                                // Check if state is not null before trying to use it
                                                if ($state !== null) {
                                                    // Use a Persian-friendly slug generator
                                                    $set('slug', self::makePersianSlug($state));
                                                }
                                            }),



                                        Forms\Components\Select::make('post_category_id')
                                            ->label(__('content.post.category'))
                                            ->relationship('category', 'name')
                                            ->searchable()
                                            ->preload(),

                                        Forms\Components\RichEditor::make('description')
                                            ->maxLength(65535)
                                            ->label(__('content.post.description'))
                                            ->columnSpanFull(),

                                        Forms\Components\Hidden::make('user_id')
                                            ->default(fn() => auth()->id()),
                                    ])
                                    ->columnSpan([
                                        'lg' => 2
                                    ]),

                                Forms\Components\Section::make(__('content.post.sidebar_header'))
                                    ->schema([
                                        CuratorPicker::make('feature_image')
                                            ->label(__('content.post.feature_image')),
                                    ])
                                    ->columnSpan([
                                        'lg' => 1
                                    ]),
                            ])->columns([
                                'lg' => 3
                            ]),

                        Forms\Components\Tabs\Tab::make(__('content.post.seo_tab'))
                            ->schema([
                                SEO::make(),
                            ]),
                    ])
                    ->columnSpanFull()
            ]);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('content.post.title'))
                    ->wrap()
                    ->searchable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label(__('content.post.slug'))
                    ->wrap()
                    ->searchable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label(__('content.post.category'))
                    ->searchable(),

                Tables\Columns\ImageColumn::make('feature_image')
                    ->label(__('content.post.feature_image')),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('content.post.author'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('content.post.created_at'))
                    ->jalaliDateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('post_category_id')
                    ->label(__('content.post.category'))
                    ->relationship('category', 'name'),

                Tables\Filters\SelectFilter::make('user_id')
                    ->label(__('content.post.author'))
                    ->relationship('user', 'name'),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['category', 'user']);
    }


    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.content_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('content.navigation.post_label');
    }

    public static function getModelLabel(): string
    {
        return __('content.navigation.post_model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('content.navigation.post_plural_label');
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
        return auth()->user()->hasPermission('delete-post');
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

    public static function makePersianSlug($string)
    {
        if (empty($string)) {
            return '';
        }

        // Make sure we're working with UTF-8 encoding
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');

        // Replace spaces with dashes
        $string = str_replace(' ', '-', $string);

        // Replace Persian/Arabic specific punctuation with dashes
        $string = str_replace(['،', '؛', '.', ',', ';', ':', '!', '?', '؟'], '-', $string);

        // Replace all illegal URL characters with dashes
        $string = str_replace([
            // Persian punctuation
            '،',
            '؛',
            '؟',
            '٪',
            '٫',
            '٬',
            // Common punctuation
            '.',
            ',',
            ';',
            ':',
            '|',
            ')',
            '(',
            '[',
            ']',
            '{',
            '}',
            // Special characters
            '#',
            '$',
            '%',
            '^',
            '&',
            '*',
            '<',
            '>',
            '!',
            '?',
            '@',
            // Quotes and apostrophes
            '"',
            "'",
            '`',
            // Slashes and backslashes (FIXED)
            '/',
            '\\',
            // Other symbols
            '~',
            '=',
            '+',
            '_',
            '°',
            '§',
            '¶',
            '•',
            '©',
            '®',
            '™',
            // Space-like characters (FIXED)
            "\t",
            "\n",
            "\r",
            // Mathematical symbols
            '×',
            '÷',
            '±',
            '≤',
            '≥',
            '≠',
            '∞',
            '∑',
            '∆',
            '∏',
            // Currency symbols
            '€',
            '£',
            '¥',
            '₹',
            '₽',
            '₩',
            '₪',
            '₨',
            '₦',
            '₡',
            // Additional Persian/Arabic characters that might cause issues
            '٠',
            '١',
            '٢',
            '٣',
            '٤',
            '٥',
            '٦',
            '٧',
            '٨',
            '٩',
            // Other problematic characters
            '¡',
            '¿',
            '«',
            '»',
            '‹',
            '›',
            '„',
            '‚',
            '…',
            '–',
            '—',
        ], '-', $string);

        // Replace multiple dashes with a single dash
        while (strpos($string, '--') !== false) {
            $string = str_replace('--', '-', $string);
        }

        // Remove dashes from beginning and end
        $string = trim($string, '-');

        // Truncate if too long (optional)
        if (mb_strlen($string) > 100) {
            $string = mb_substr($string, 0, 100, 'UTF-8');
            // Ensure we don't cut in the middle of a character
            $string = trim($string, '-');
        }

        return $string;
    }
}
