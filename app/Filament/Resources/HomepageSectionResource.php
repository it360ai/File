<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RequiresPermission;
use App\Filament\Resources\HomepageSectionResource\Pages;
use App\Models\HomepageSection;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HomepageSectionResource extends Resource
{
    use RequiresPermission;

    protected static ?string $model = HomepageSection::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static string $requiredPermission = 'admin.manage_appearance';

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_appearance'); }
    public static function getNavigationLabel(): string { return __('admin.nav.homepage_sections'); }
    public static function getModelLabel(): string { return __('appearance.homepage.singular'); }
    public static function getPluralModelLabel(): string { return __('appearance.homepage.plural'); }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('appearance.homepage.singular'))->schema([
                TextInput::make('key')->label(__('appearance.homepage.key'))->required()->unique(ignoreRecord: true)->alphaDash()->maxLength(80)
                    ->disabled(fn (?HomepageSection $record): bool => (bool) $record?->exists),
                Select::make('type')->label(__('appearance.homepage.type'))
                    ->options(collect(config('appearance.homepage_section_types'))->mapWithKeys(fn (string $type): array => [$type => __('appearance.homepage.types.'.$type)])->all())->required(),
                TextInput::make('title_ar')->label(__('appearance.homepage.title_ar'))->maxLength(255),
                TextInput::make('title_en')->label(__('appearance.homepage.title_en'))->maxLength(255),
                Textarea::make('description_ar')->label(__('appearance.homepage.description_ar'))->rows(4),
                Textarea::make('description_en')->label(__('appearance.homepage.description_en'))->rows(4),
                TextInput::make('action_label_ar')->label(__('appearance.homepage.action_label_ar'))->maxLength(255),
                TextInput::make('action_label_en')->label(__('appearance.homepage.action_label_en'))->maxLength(255),
                TextInput::make('action_url')->label(__('appearance.homepage.action_url'))->maxLength(2048)->helperText(__('appearance.homepage.action_url_hint')),
                TextInput::make('sort_order')->label(__('appearance.homepage.sort_order'))->numeric()->default(0)->required(),
                Toggle::make('is_enabled')->label(__('appearance.homepage.is_enabled'))->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label(__('appearance.homepage.key'))->searchable()->sortable(),
                TextColumn::make(app()->getLocale() === 'en' ? 'title_en' : 'title_ar')->label(__('appearance.homepage.singular'))->searchable(['title_ar','title_en']),
                TextColumn::make('type')->label(__('appearance.homepage.type'))->formatStateUsing(fn (string $state): string => __('appearance.homepage.types.'.$state)),
                TextColumn::make('sort_order')->label(__('appearance.homepage.sort_order'))->sortable(),
                IconColumn::make('is_enabled')->label(__('appearance.homepage.is_enabled'))->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHomepageSections::route('/'),
            'create' => Pages\CreateHomepageSection::route('/create'),
            'edit' => Pages\EditHomepageSection::route('/{record}/edit'),
        ];
    }
}
