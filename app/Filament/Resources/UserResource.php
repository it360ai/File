<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\RequiresPermission;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\UserGroup;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    use RequiresPermission;

    protected static ?string $model = User::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;
    protected static string $requiredPermission = 'admin.manage_users';

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_users_permissions'); }
    public static function getNavigationLabel(): string { return __('users.plural'); }
    public static function getModelLabel(): string { return __('users.singular'); }
    public static function getPluralModelLabel(): string { return __('users.plural'); }

    public static function canDelete(Model $record): bool
    {
        if (! static::hasRequiredPermission() || ! $record instanceof User || $record->is(auth()->user())) {
            return false;
        }

        if (! $record->isAdminUser()) {
            return true;
        }

        return User::query()->get()->filter(fn (User $user): bool => $user->isAdminUser())->count() > 1;
    }

    public static function canDeleteAny(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('users.singular'))->schema([
                TextInput::make('name')->label(__('users.fields.name'))->required()->maxLength(255),
                TextInput::make('display_name')->label(__('users.fields.display_name'))->maxLength(255),
                TextInput::make('username')->label(__('users.fields.username'))->required()->unique(ignoreRecord: true)->maxLength(80)->regex('/^[\pL\pN._-]+$/u'),
                TextInput::make('email')->label(__('users.fields.email'))->email()->required()->unique(ignoreRecord: true)->maxLength(255),
                TextInput::make('password')->label(__('users.fields.password'))->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText(__('users.fields.password_hint')),
                FileUpload::make('avatar_path')->label(__('users.fields.avatar'))->disk('public')->directory('avatars')->image()->imageEditor()->maxSize(2048),
                Select::make('status')->label(__('users.fields.status'))->options([
                    'active' => __('users.status.active'),
                    'disabled' => __('users.status.disabled'),
                    'pending' => __('users.status.pending'),
                ])->required()->default('active')->disabled(fn (?User $record): bool => (bool) $record?->is(auth()->user())),
                Select::make('primary_group_id')->label(__('users.fields.primary_group'))
                    ->options(fn (): array => UserGroup::query()->where('key', '!=', 'guest')->where('is_enabled', true)->orderByDesc('priority')->get()->mapWithKeys(fn (UserGroup $group): array => [$group->id => $group->getLocalizedName()])->all())
                    ->required()->searchable()->preload()->disabled(fn (?User $record): bool => (bool) $record?->is(auth()->user())),
                Select::make('secondaryGroups')->label(__('users.fields.secondary_groups'))
                    ->relationship('secondaryGroups', app()->getLocale() === 'en' ? 'name_en' : 'name_ar', modifyQueryUsing: fn ($query) => $query->where('key', '!=', 'guest')->where('is_enabled', true)->orderByDesc('priority'))
                    ->multiple()->searchable()->preload()->disabled(fn (?User $record): bool => (bool) $record?->is(auth()->user())),
                Select::make('locale')->label(__('users.fields.locale'))->options([
                    'ar' => __('languages.arabic'),
                    'en' => __('languages.english'),
                ])->required(),
                TextInput::make('timezone')->label(__('users.fields.timezone'))->required()->maxLength(80),
                Select::make('appearance_mode')->label(__('users.fields.appearance_mode'))->options([
                    'light' => __('appearance.modes.light'),
                    'dark' => __('appearance.modes.dark'),
                    'system' => __('appearance.modes.system'),
                ])->required(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label(__('users.fields.id'))->sortable(),
                TextColumn::make('display_name')->label(__('users.fields.display_name'))->default(fn (User $record): string => $record->name)->searchable(['name','display_name','username'])->sortable(),
                TextColumn::make('email')->label(__('users.fields.email'))->searchable()->sortable(),
                TextColumn::make('status')->label(__('users.fields.status'))->badge()->formatStateUsing(fn (string $state): string => __('users.status.'.$state)),
                TextColumn::make('primaryGroup.name_en')->label(__('users.fields.primary_group'))->formatStateUsing(fn (?string $state, User $record): string => $record->primaryGroup?->getLocalizedName() ?? __('common.none')),
                TextColumn::make('last_login_at')->label(__('users.fields.last_login_at'))->dateTime()->placeholder(__('account.never'))->sortable(),
                TextColumn::make('created_at')->label(__('users.fields.created_at'))->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('users.fields.status'))->options([
                    'active' => __('users.status.active'),
                    'disabled' => __('users.status.disabled'),
                    'pending' => __('users.status.pending'),
                ]),
                SelectFilter::make('primary_group_id')->label(__('users.fields.primary_group'))->options(fn (): array => UserGroup::query()->where('key', '!=', 'guest')->get()->mapWithKeys(fn (UserGroup $group): array => [$group->id => $group->getLocalizedName()])->all()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (User $record): bool => static::canDelete($record)),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
