<?php

namespace GordeevPro\FilamentRedirects\Resources;

use BackedEnum;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use GordeevPro\FilamentRedirects\Models\Redirect;
use GordeevPro\FilamentRedirects\RedirectsPlugin;
use GordeevPro\FilamentRedirects\Resources\Pages\ManageRedirects;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RedirectResource extends Resource
{
    public static function getModel(): string
    {
        return (string) config('filament-redirects.model', Redirect::class);
    }

    public static function getNavigationGroup(): ?string
    {
        return RedirectsPlugin::get()->getNavigationGroup();
    }

    public static function getNavigationLabel(): string
    {
        return RedirectsPlugin::get()->getNavigationLabel();
    }

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return RedirectsPlugin::get()->getNavigationIcon();
    }

    public static function getNavigationSort(): ?int
    {
        return RedirectsPlugin::get()->getNavigationSort();
    }

    public static function getModelLabel(): string
    {
        return __('filament-redirects::redirects.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return RedirectsPlugin::get()->getNavigationLabel();
    }

    public static function canViewAny(): bool
    {
        return RedirectsPlugin::get()->isAuthorized();
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDeleteAny(): bool
    {
        return static::canViewAny();
    }

    public static function form(Schema $schema): Schema
    {
        $modelClass = static::getModel();

        return $schema
            ->columns(1)
            ->components([
                TextInput::make('from_path')
                    ->label(__('filament-redirects::redirects.fields.from'))
                    ->helperText(__('filament-redirects::redirects.fields.from_help'))
                    ->placeholder(__('filament-redirects::redirects.fields.from_placeholder'))
                    ->prefix(fn (): string => Str::after(url('/'), '://'))
                    ->required()
                    ->maxLength(255)
                    ->dehydrateStateUsing(fn (?string $state): string => Redirect::normalize($state))
                    ->rules([
                        fn (?Redirect $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record, $modelClass): void {
                            $path = Redirect::normalize((string) $value);

                            if ($path === '/' || Redirect::isReserved($path)) {
                                $fail(__('filament-redirects::redirects.errors.reserved'));

                                return;
                            }

                            if ($modelClass::query()->where('from_path', $path)->whereKeyNot($record?->getKey() ?? 0)->exists()) {
                                $fail(__('filament-redirects::redirects.errors.taken'));
                            }
                        },
                    ]),
                ToggleButtons::make('status_code')
                    ->label(__('filament-redirects::redirects.fields.status_code'))
                    ->options([
                        301 => __('filament-redirects::redirects.codes.301'),
                        302 => __('filament-redirects::redirects.codes.302'),
                        410 => __('filament-redirects::redirects.codes.410'),
                    ])
                    ->default(301)
                    ->inline()
                    ->live()
                    ->required()
                    ->in(Redirect::STATUS_CODES),
                TextInput::make('to_path')
                    ->label(__('filament-redirects::redirects.fields.to'))
                    ->helperText(__('filament-redirects::redirects.fields.to_help'))
                    ->placeholder(__('filament-redirects::redirects.fields.to_placeholder'))
                    ->visible(fn (Get $get): bool => (int) ($get('status_code') ?? 301) !== 410)
                    ->required(fn (Get $get): bool => (int) ($get('status_code') ?? 301) !== 410)
                    ->maxLength(2048)
                    ->rules([
                        fn (Get $get): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                            if ((int) ($get('status_code') ?? 301) === 410) {
                                return;
                            }

                            $value = trim((string) $value);

                            if (! str_starts_with($value, '/') && ! Redirect::isExternal($value)) {
                                $fail(__('filament-redirects::redirects.errors.target'));

                                return;
                            }

                            if (! Redirect::isExternal($value) && Redirect::normalize($value) === Redirect::normalize((string) $get('from_path'))) {
                                $fail(__('filament-redirects::redirects.errors.loop'));
                            }
                        },
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('from_path')
                    ->label(__('filament-redirects::redirects.fields.from'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('to_path')
                    ->label(__('filament-redirects::redirects.fields.to'))
                    ->icon(Heroicon::OutlinedArrowLongRight)
                    ->placeholder('410 Gone')
                    ->limit(60)
                    ->searchable(),
                TextColumn::make('status_code')
                    ->label(__('filament-redirects::redirects.fields.status_code'))
                    ->badge()
                    ->color(fn (int $state): string => match ($state) {
                        302 => 'warning',
                        410 => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (int $state): string => __('filament-redirects::redirects.codes.' . $state)),
                TextColumn::make('hits')
                    ->label(__('filament-redirects::redirects.fields.hits'))
                    ->numeric()
                    ->description(fn (Redirect $record): ?string => $record->last_hit_at?->diffForHumans())
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('filament-redirects::redirects.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status_code')
                    ->label(__('filament-redirects::redirects.fields.status_code'))
                    ->options([
                        301 => __('filament-redirects::redirects.codes.301'),
                        302 => __('filament-redirects::redirects.codes.302'),
                        410 => __('filament-redirects::redirects.codes.410'),
                    ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedArrowUturnRight)
            ->emptyStateHeading(__('filament-redirects::redirects.empty_heading'))
            ->emptyStateDescription(__('filament-redirects::redirects.empty_description'))
            ->recordActions([
                EditAction::make()->slideOver(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageRedirects::route('/'),
        ];
    }
}
