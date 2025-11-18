<?php

namespace App\Filament\Resources;

use AmidEsfahani\FilamentTinyEditor\TinyEditor;
use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Malzariey\FilamentLexicalEditor\FilamentLexicalEditor;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-document';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('content.page.insert_page'))
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->label(__('content.page.title'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $state, Forms\Set $set, Forms\Get $get) {
                                // Auto-generate slug from title
                                if (!empty($state)) {
                                    $set('slug', \makePersianSlug($state));
                                }
                            })
                            ->maxLength(255),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->label(__('content.post.slug'))
                            ->maxLength(255)
                            ->unique(Page::class, 'slug', ignoreRecord: true)
                            ->prefix("تولید خودکار نامک")
                            ->suffixAction(
                                Forms\Components\Actions\Action::make('generateSlug')
                                    ->icon('heroicon-m-arrow-path')
                                    ->tooltip('Generate slug from title')
                                    ->action(function (Forms\Get $get, Forms\Set $set) {
                                        $title = $get('title');
                                        if (!empty($title)) {
                                            // Use the static method to generate a Persian-friendly slug
                                            $set('slug', \makePersianSlug($title));
                                        }
                                    })
                            )
                            ->afterStateUpdated(function ($state, Forms\Set $set, ?string $operation = null) {
                                // Check if state is not null before trying to use it
                                if ($state !== null) {
                                    // Use a Persian-friendly slug generator
                                    $set('slug', \makePersianSlug($state));
                                }
                            }),
                        TinyEditor::make('description')
                            ->label(__('content.page.description'))
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsVisibility('public')
                            ->fileAttachmentsDirectory('uploads')
                            ->profile('full')
                            ->rtl() // Set RTL or use ->direction('auto|rtl|ltr')

                            ->columnSpanFull()
                            ->required(),

                        Forms\Components\Hidden::make('user_id')
                            ->default(fn() => auth()->id()),
                    ])

            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('content.page.title'))
                    ->wrap()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('content.page.author'))
                    ->wrap()
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('content.page.created_at'))
                    ->jalaliDateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('content.page.updated_at'))
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label(__('content.page.author'))
                    ->relationship('user', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user']);
    }



    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.content_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('content.navigation.page_label');
    }

    public static function getModelLabel(): string
    {
        return __('content.navigation.page_model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('content.navigation.page_plural_label');
    }

    // Add these authorization methods with correct type hints
    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('create-pages');
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasPermission('edit-pages');
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->hasPermission('delete-pages');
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
