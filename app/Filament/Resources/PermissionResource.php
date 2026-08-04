<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RequiresPermission;
use App\Filament\Resources\PermissionResource\Pages;
use App\Models\Permission;
use BackedEnum;
use Filament\Actions\DeleteAction;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PermissionResource extends Resource
{
    use RequiresPermission;

    protected static ?string $model = Permission::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;
    protected static string $requiredPermission = 'admin.manage_permissions';

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_users_permissions'); }
    public static function getNavigationLabel(): string { return __('permissions.plural'); }
    public static function getModelLabel(): string { return __('permissions.singular'); }
    public static function getPluralModelLabel(): string { return __('permissions.plural'); }

    public static function canDelete(Model $record): bool
    {
        return static::hasRequiredPermission() && ! (bool) $record->is_system;
    }

    public static function canDeleteAny(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('permissions.singular'))->schema([
                Select::make('category')->label(__('permissions.fields.category'))->options([
                    'public' => __('permissions.categories.public'),
                    'account' => __('permissions.categories.account'),
                    'pages' => __('permissions.categories.pages'),
                    'admin' => __('permissions.categories.admin'),
                ])->required()->disabled(fn (?Permission $record): bool => (bool) $record?->is_system),
                TextInput::make('key')->label(__('permissions.fields.key'))->required()->unique(ignoreRecord: true)->maxLength(160)
                    ->disabled(fn (?Permission $record): bool => (bool) $record?->is_system),
                TextInput::make('title_ar')->label(__('permissions.fields.title_ar'))->required()->maxLength(255),
                TextInput::make('title_en')->label(__('permissions.fields.title_en'))->required()->maxLength(255),
                Textarea::make('description_ar')->label(__('permissions.fields.description_ar'))->rows(3),
                Textarea::make('description_en')->label(__('permissions.fields.description_en'))->rows(3),
                Select::make('value_type')->label(__('permissions.fields.value_type'))->options([
                    'boolean' => __('permissions.value_types.boolean'),
                    'integer' => __('permissions.value_types.integer'),
                    'string' => __('permissions.value_types.string'),
                ])->required()->disabled(fn (?Permission $record): bool => (bool) $record?->is_system),
                Toggle::make('is_system')->label(__('permissions.fields.is_system'))->disabled()->dehydrated(false),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label(__('permissions.fields.key'))->searchable()->sortable(),
                TextColumn::make(app()->getLocale() === 'en' ? 'title_en' : 'title_ar')->label(__('permissions.singular'))->searchable(['title_ar','title_en']),
                TextColumn::make('category')->label(__('permissions.fields.category'))->formatStateUsing(fn (string $state): string => __('permissions.categories.'.$state)),
                TextColumn::make('value_type')->label(__('permissions.fields.value_type'))->formatStateUsing(fn (string $state): string => __('permissions.value_types.'.$state)),
                IconColumn::make('is_system')->label(__('permissions.fields.is_system'))->boolean(),
            ])
            ->filters([
                SelectFilter::make('category')->label(__('permissions.fields.category'))->options([
                    'public' => __('permissions.categories.public'),
                    'account' => __('permissions.categories.account'),
                    'pages' => __('permissions.categories.pages'),
                    'admin' => __('permissions.categories.admin'),
                ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (Permission $record): bool => ! $record->is_system),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPermissions::route('/'),
            'create' => Pages\CreatePermission::route('/create'),
            'edit' => Pages\EditPermission::route('/{record}/edit'),
        ];
    }
}
