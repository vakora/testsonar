<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StateResource\Pages;
use App\Models\State;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Traits\GeneratesEnglishSlug;

class StateResource extends Resource
{
    protected static ?string $model = State::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->label(__('state.fields.name'))
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                        if ($operation !== 'create' || empty($state)) {
                            return;
                        }

                        $set('slug', GeneratesEnglishSlug::generateEnglishSlugFromPersian($state));
                    }),


                TextInput::make('slug')
                    ->required()
                    ->label(__('state.fields.slug'))
                    ->maxLength(255)
                    ->unique(State::class, 'slug', ignoreRecord: true)
                    ->regex('/^[a-zA-Z]+$/')
                    ->helperText('Only English letters (a-z) are allowed.')
                    ->rules(['alpha'])
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Forms\Set $set, ?string $state) {
                        // Remove any non-alphabet characters
                        $set('slug', preg_replace('/[^a-zA-Z]/', '', $state ?? ''));
                    }),

            ]);
    }

    public static function generateEnglishSlugFromPersian($text)
    {
        // First attempt: Use PHP's built-in transliterator if available
        if (class_exists('Transliterator')) {
            $transliterator = \Transliterator::create('Any-Latin; Latin-ASCII');
            $text = $transliterator->transliterate($text);
        }
        // Fallback options
        else {
            // Basic mapping for common Persian characters to English
            $persianToEnglish = [
                'آ' => 'a',
                'ا' => 'a',
                'ب' => 'b',
                'پ' => 'p',
                'ت' => 't',
                'ث' => 's',
                'ج' => 'j',
                'چ' => 'ch',
                'ح' => 'h',
                'خ' => 'kh',
                'د' => 'd',
                'ذ' => 'z',
                'ر' => 'r',
                'ز' => 'z',
                'ژ' => 'zh',
                'س' => 's',
                'ش' => 'sh',
                'ص' => 's',
                'ض' => 'z',
                'ط' => 't',
                'ظ' => 'z',
                'ع' => 'a',
                'غ' => 'gh',
                'ف' => 'f',
                'ق' => 'gh',
                'ک' => 'k',
                'گ' => 'g',
                'ل' => 'l',
                'م' => 'm',
                'ن' => 'n',
                'و' => 'v',
                'ه' => 'h',
                'ی' => 'y',
                'ي' => 'y'
            ];

            // Replace Persian characters with English equivalents
            $text = str_replace(array_keys($persianToEnglish), array_values($persianToEnglish), $text);
        }

        // Generate slug from transliterated text
        $slug = Str::slug($text);

        // Remove any remaining non-alphabetic characters
        $slug = preg_replace('/[^a-zA-Z]/', '', $slug);

        // Fallback in case we end up with an empty string
        if (empty($slug)) {
            $slug = 'city';
        }

        return $slug;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('state.fields.name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
            'index' => Pages\ListStates::route('/'),
            'create' => Pages\CreateState::route('/create'),
            'edit' => Pages\EditState::route('/{record}/edit'),
        ];
    }
    public static function getNavigationGroup(): ?string
    {
        return __('system.navigation.system_group');
    }
    public static function getNavigationLabel(): string
    {
        return __('state.labels.plural');
    }
    public static function getModelLabel(): string
    {
        return __('state.labels.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('state.labels.plural');
    }


    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin();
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
