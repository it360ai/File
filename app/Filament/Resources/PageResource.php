<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RequiresPermission;
use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PageResource extends Resource
{
    use RequiresPermission;

    protected static ?string $model = Page::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    protected static string $requiredPermission = 'admin.manage_pages';

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_content'); }
    public static function getNavigationLabel(): string { return __('pages.plural'); }
    public static function getModelLabel(): string { return __('pages.singular'); }
    public static function getPluralModelLabel(): string { return __('pages.plural'); }

    public static function canDelete(Model $record): bool
    {
        return static::hasRequiredPermission() && ! (bool) $record->is_system;
    }

    public static function canDeleteAny(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('pages.singular'))->schema([
                TextInput::make('key')->label(__('pages.fields.key'))->alphaDash()->unique(ignoreRecord: true)->maxLength(100)
                    ->disabled(fn (?Page $record): bool => (bool) $record?->is_system),
                Select::make('status')->label(__('pages.fields.status'))->options([
                    'draft' => __('pages.status.draft'),
                    'published' => __('pages.status.published'),
                ])->default('draft')->required(),
                TextInput::make('title_ar')->label(__('pages.fields.title_ar'))->required()->maxLength(255),
                TextInput::make('title_en')->label(__('pages.fields.title_en'))->required()->maxLength(255),
                TextInput::make('slug_ar')->label(__('pages.fields.slug_ar'))->required()->unique(ignoreRecord: true)->maxLength(255),
                TextInput::make('slug_en')->label(__('pages.fields.slug_en'))->required()->unique(ignoreRecord: true)->maxLength(255),
                Textarea::make('excerpt_ar')->label(__('pages.fields.excerpt_ar'))->rows(3),
                Textarea::make('excerpt_en')->label(__('pages.fields.excerpt_en'))->rows(3),
                RichEditor::make('content_ar')->label(__('pages.fields.content_ar'))->columnSpanFull(),
                RichEditor::make('content_en')->label(__('pages.fields.content_en'))->columnSpanFull(),
            ])->columns(2),
            Section::make(__('pages.fields.seo_title_en'))->schema([
                TextInput::make('seo_title_ar')->label(__('pages.fields.seo_title_ar'))->maxLength(255),
                TextInput::make('seo_title_en')->label(__('pages.fields.seo_title_en'))->maxLength(255),
                Textarea::make('seo_description_ar')->label(__('pages.fields.seo_description_ar'))->rows(2),
                Textarea::make('seo_description_en')->label(__('pages.fields.seo_description_en'))->rows(2),
                Select::make('template')->label(__('pages.fields.template'))->options([
                    'default' => __('pages.templates.default'),
                    'wide' => __('pages.templates.wide'),
                ])->default('default')->required(),
                Toggle::make('show_in_navigation')->label(__('pages.fields.show_in_navigation'))->default(false),
                TextInput::make('sort_order')->label(__('pages.fields.sort_order'))->numeric()->default(0)->required(),
                DateTimePicker::make('published_at')->label(__('pages.fields.published_at'))->seconds(false),
                Toggle::make('is_system')->label(__('pages.fields.is_system'))->disabled()->dehydrated(false),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make(app()->getLocale() === 'en' ? 'title_en' : 'title_ar')->label(__('pages.singular'))->searchable(['title_ar','title_en'])->sortable(),
                TextColumn::make('status')->label(__('pages.fields.status'))->badge()->formatStateUsing(fn (string $state): string => __('pages.status.'.$state)),
                TextColumn::make(app()->getLocale() === 'en' ? 'slug_en' : 'slug_ar')->label(app()->getLocale() === 'en' ? __('pages.fields.slug_en') : __('pages.fields.slug_ar'))->searchable(['slug_ar','slug_en']),
                IconColumn::make('show_in_navigation')->label(__('pages.fields.show_in_navigation'))->boolean(),
                TextColumn::make('published_at')->label(__('pages.fields.published_at'))->dateTime()->sortable(),
                IconColumn::make('is_system')->label(__('pages.fields.is_system'))->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('pages.fields.status'))->options([
                    'draft' => __('pages.status.draft'),
                    'published' => __('pages.status.published'),
                ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (Page $record): bool => ! $record->is_system),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPage::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
