<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RequiresPermission;
use App\Filament\Resources\PublicNavigationResource\Pages;
use App\Models\Permission;
use App\Models\PublicNavigation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PublicNavigationResource extends Resource
{
    use RequiresPermission;

    protected static ?string $model = PublicNavigation::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3BottomLeft;
    protected static string $requiredPermission = 'admin.manage_appearance';

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_appearance'); }
    public static function getNavigationLabel(): string { return __('admin.nav.public_navigations'); }
    public static function getModelLabel(): string { return __('appearance.navigation.singular'); }
    public static function getPluralModelLabel(): string { return __('appearance.navigation.plural'); }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('appearance.navigation.singular'))->schema([
                TextInput::make('title_ar')->label(__('appearance.navigation.title_ar'))->required()->maxLength(255),
                TextInput::make('title_en')->label(__('appearance.navigation.title_en'))->required()->maxLength(255),
                Select::make('location')->label(__('appearance.navigation.location'))
                    ->options(collect(config('appearance.navigation_locations'))->mapWithKeys(fn (string $value): array => [$value => __('appearance.navigation.locations.'.$value)])->all())->required(),
                Select::make('url_type')->label(__('appearance.navigation.url_type'))
                    ->options(collect(config('appearance.navigation_url_types'))->mapWithKeys(fn (string $value): array => [$value => __('appearance.navigation.url_types.'.$value)])->all())->required()->live(),
                TextInput::make('route_name')->label(__('appearance.navigation.route_name'))->visible(fn ($get): bool => $get('url_type') === 'route')->maxLength(255),
                TextInput::make('url_value')->label(__('appearance.navigation.url_value'))
                    ->visible(fn ($get): bool => $get('url_type') !== 'route')
                    ->helperText(fn ($get): string => __('appearance.navigation.url_hints.' . ($get('url_type') ?: 'internal_path')))
                    ->maxLength(2048),
                TextInput::make('icon')->label(__('appearance.navigation.icon'))->maxLength(100),
                Select::make('parent_id')->label(__('appearance.navigation.parent'))->relationship('parent', 'title_en')->searchable()->preload(),
                TextInput::make('sort_order')->label(__('appearance.navigation.sort_order'))->numeric()->default(0)->required(),
                Select::make('required_permission')->label(__('appearance.navigation.required_permission'))->searchable()
                    ->options(fn (): array => Permission::query()->orderBy('category')->get()->mapWithKeys(fn (Permission $permission): array => [$permission->key => $permission->getLocalizedTitle()])->all()),
                Toggle::make('is_enabled')->label(__('appearance.navigation.is_enabled'))->default(true),
                Toggle::make('show_for_guests')->label(__('appearance.navigation.show_for_guests'))->default(true),
                Toggle::make('show_for_users')->label(__('appearance.navigation.show_for_users'))->default(true),
                Toggle::make('open_in_new_tab')->label(__('appearance.navigation.open_in_new_tab'))->default(false),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make(app()->getLocale() === 'en' ? 'title_en' : 'title_ar')->label(__('appearance.navigation.singular'))->searchable(['title_ar','title_en']),
                TextColumn::make('location')->label(__('appearance.navigation.location'))->formatStateUsing(fn (string $state): string => __('appearance.navigation.locations.'.$state)),
                TextColumn::make('url_type')->label(__('appearance.navigation.url_type'))->formatStateUsing(fn (string $state): string => __('appearance.navigation.url_types.'.$state)),
                TextColumn::make('sort_order')->label(__('appearance.navigation.sort_order'))->sortable(),
                IconColumn::make('is_enabled')->label(__('appearance.navigation.is_enabled'))->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPublicNavigations::route('/'),
            'create' => Pages\CreatePublicNavigation::route('/create'),
            'edit' => Pages\EditPublicNavigation::route('/{record}/edit'),
        ];
    }
}
