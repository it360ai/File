<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RequiresPermission;
use App\Filament\Resources\AppearanceSettingResource\Pages;
use App\Models\AppearanceSetting;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema as DatabaseSchema;

class AppearanceSettingResource extends Resource
{
    use RequiresPermission;

    protected static ?string $model = AppearanceSetting::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;
    protected static string $requiredPermission = 'admin.manage_appearance';

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_appearance'); }
    public static function getNavigationLabel(): string { return __('admin.nav.appearance_settings'); }
    public static function getModelLabel(): string { return __('appearance.title'); }
    public static function getPluralModelLabel(): string { return __('appearance.title'); }

    public static function canCreate(): bool
    {
        return static::hasRequiredPermission()
            && (! DatabaseSchema::hasTable('appearance_settings') || ! AppearanceSetting::query()->exists());
    }

    public static function canDelete(Model $record): bool { return false; }
    public static function canDeleteAny(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('appearance.branding.title'))
                ->description(__('appearance.branding.description'))
                ->schema([
                    TextInput::make('site_name')->label(__('appearance.branding.site_name'))->required()->maxLength(120),
                    Select::make('default_appearance')->label(__('appearance.branding.default_appearance'))
                        ->options(collect(config('appearance.appearance_modes'))->mapWithKeys(fn (string $mode): array => [$mode => __('appearance.modes.'.$mode)])->all())
                        ->required(),
                    Textarea::make('site_description_ar')->label(__('appearance.branding.site_description_ar'))->rows(3),
                    Textarea::make('site_description_en')->label(__('appearance.branding.site_description_en'))->rows(3),
                    FileUpload::make('logo_light')->label(__('appearance.branding.logo_light'))->disk('public')->directory('appearance')->image()->imageEditor(),
                    FileUpload::make('logo_dark')->label(__('appearance.branding.logo_dark'))->disk('public')->directory('appearance')->image()->imageEditor(),
                    FileUpload::make('favicon')->label(__('appearance.branding.favicon'))->disk('public')->directory('appearance')->image()->acceptedFileTypes(['image/png','image/svg+xml','image/x-icon','image/vnd.microsoft.icon']),
                    ColorPicker::make('primary_color')->label(__('appearance.branding.primary_color'))->required(),
                    ColorPicker::make('accent_color')->label(__('appearance.branding.accent_color'))->required(),
                    TextInput::make('container_width')->label(__('appearance.branding.container_width'))->numeric()->minValue(960)->maxValue(1920)->required(),
                    TextInput::make('border_radius')->label(__('appearance.branding.border_radius'))->numeric()->minValue(0)->maxValue(32)->required(),
                ])->columns(2),
            Section::make(__('appearance.header.title'))
                ->description(__('appearance.header.description'))
                ->schema([
                    Toggle::make('header_enabled')->label(__('appearance.header.enabled')),
                    Toggle::make('header_sticky')->label(__('appearance.header.sticky')),
                    Toggle::make('header_show_logo')->label(__('appearance.header.show_logo')),
                    Toggle::make('header_show_nav')->label(__('appearance.header.show_nav')),
                    Toggle::make('header_show_account')->label(__('appearance.header.show_account')),
                    Toggle::make('header_show_language_switcher')->label(__('appearance.header.show_language_switcher')),
                    Toggle::make('header_show_appearance_switcher')->label(__('appearance.header.show_appearance_switcher')),
                ])->columns(2),
            Section::make(__('appearance.footer.title'))
                ->description(__('appearance.footer.description'))
                ->schema([
                    Toggle::make('footer_enabled')->label(__('appearance.footer.enabled')),
                    Toggle::make('footer_show_language')->label(__('appearance.footer.show_language')),
                    Toggle::make('footer_show_appearance')->label(__('appearance.footer.show_appearance')),
                    Textarea::make('footer_description_ar')->label(__('appearance.footer.description_ar'))->rows(3),
                    Textarea::make('footer_description_en')->label(__('appearance.footer.description_en'))->rows(3),
                    TextInput::make('footer_copyright_ar')->label(__('appearance.footer.copyright_ar'))->maxLength(255),
                    TextInput::make('footer_copyright_en')->label(__('appearance.footer.copyright_en'))->maxLength(255),
                    TextInput::make('social_links.x')->label(__('appearance.social.x'))->url(),
                    TextInput::make('social_links.github')->label(__('appearance.social.github'))->url(),
                    TextInput::make('social_links.linkedin')->label(__('appearance.social.linkedin'))->url(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('site_name')->label(__('appearance.branding.site_name'))->searchable(),
                TextColumn::make('default_appearance')->label(__('appearance.branding.default_appearance'))->formatStateUsing(fn (string $state): string => __('appearance.modes.'.$state)),
                IconColumn::make('header_enabled')->label(__('appearance.header.enabled'))->boolean(),
                IconColumn::make('footer_enabled')->label(__('appearance.footer.enabled'))->boolean(),
                TextColumn::make('updated_at')->label(__('common.updated_at'))->dateTime()->sortable(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppearanceSettings::route('/'),
            'create' => Pages\CreateAppearanceSetting::route('/create'),
            'edit' => Pages\EditAppearanceSetting::route('/{record}/edit'),
        ];
    }
}
