<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RequiresPermission;
use App\Filament\Resources\UserGroupResource\Pages;
use App\Models\UserGroup;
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
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserGroupResource extends Resource
{
    use RequiresPermission;

    protected static ?string $model = UserGroup::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string $requiredPermission = 'admin.manage_groups';

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_users_permissions'); }
    public static function getNavigationLabel(): string { return __('groups.plural'); }
    public static function getModelLabel(): string { return __('groups.singular'); }
    public static function getPluralModelLabel(): string { return __('groups.plural'); }

    public static function canDelete(Model $record): bool
    {
        return static::hasRequiredPermission() && ! (bool) $record->is_system;
    }

    public static function canDeleteAny(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('groups.singular'))->schema([
                TextInput::make('key')->label(__('groups.fields.key'))->required()->alphaDash()->unique(ignoreRecord: true)->maxLength(80)
                    ->disabled(fn (?UserGroup $record): bool => (bool) $record?->is_system),
                TextInput::make('priority')->label(__('groups.fields.priority'))->numeric()->required()->default(0),
                TextInput::make('name_ar')->label(__('groups.fields.name_ar'))->required()->maxLength(255),
                TextInput::make('name_en')->label(__('groups.fields.name_en'))->required()->maxLength(255),
                Textarea::make('description_ar')->label(__('groups.fields.description_ar'))->rows(3),
                Textarea::make('description_en')->label(__('groups.fields.description_en'))->rows(3),
                Select::make('display_style')->label(__('groups.fields.display_style'))
                    ->options(collect(['neutral','primary','accent','success','warning','danger'])->mapWithKeys(fn (string $style): array => [$style => __('groups.styles.'.$style)])->all()),
                Toggle::make('is_enabled')->label(__('groups.fields.is_enabled'))->default(true)
                    ->disabled(fn (?UserGroup $record): bool => (bool) $record?->is_system),
                Toggle::make('is_admin_group')->label(__('groups.fields.is_admin_group'))->default(false),
                Toggle::make('is_system')->label(__('groups.fields.is_system'))->disabled()->dehydrated(false),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label(__('groups.fields.key'))->searchable()->sortable(),
                TextColumn::make(app()->getLocale() === 'en' ? 'name_en' : 'name_ar')->label(__('groups.singular'))->searchable(['name_ar','name_en']),
                TextColumn::make('priority')->label(__('groups.fields.priority'))->sortable(),
                TextColumn::make('primary_users_count')->counts('primaryUsers')->label(__('groups.fields.members_count')),
                IconColumn::make('is_enabled')->label(__('groups.fields.is_enabled'))->boolean(),
                IconColumn::make('is_admin_group')->label(__('groups.fields.is_admin_group'))->boolean(),
                IconColumn::make('is_system')->label(__('groups.fields.is_system'))->boolean(),
            ])
            ->defaultSort('priority', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (UserGroup $record): bool => ! $record->is_system),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserGroups::route('/'),
            'create' => Pages\CreateUserGroup::route('/create'),
            'edit' => Pages\EditUserGroup::route('/{record}/edit'),
        ];
    }
}
