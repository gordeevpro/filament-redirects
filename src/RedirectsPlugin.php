<?php

namespace GordeevPro\FilamentRedirects;

use BackedEnum;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use GordeevPro\FilamentRedirects\Resources\RedirectResource;

class RedirectsPlugin implements Plugin
{
    protected string|Closure|null $navigationGroup = null;

    protected string|Closure|null $navigationLabel = null;

    protected string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUturnRight;

    protected ?int $navigationSort = null;

    protected ?Closure $authorizeUsing = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        return filament(app(static::class)->getId());
    }

    public function getId(): string
    {
        return 'gordeevpro-filament-redirects';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([RedirectResource::class]);
    }

    public function boot(Panel $panel): void {}

    public function navigationGroup(string|Closure|null $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function navigationLabel(string|Closure|null $label): static
    {
        $this->navigationLabel = $label;

        return $this;
    }

    public function navigationIcon(string|BackedEnum|null $icon): static
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function authorizeUsing(?Closure $callback): static
    {
        $this->authorizeUsing = $callback;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup instanceof Closure ? ($this->navigationGroup)() : $this->navigationGroup;
    }

    public function getNavigationLabel(): string
    {
        $label = $this->navigationLabel instanceof Closure ? ($this->navigationLabel)() : $this->navigationLabel;

        return $label ?: __('filament-redirects::redirects.navigation_label');
    }

    public function getNavigationIcon(): string|BackedEnum|null
    {
        return $this->navigationIcon;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort;
    }

    public function isAuthorized(): bool
    {
        return $this->authorizeUsing !== null ? (bool) ($this->authorizeUsing)() : auth()->check();
    }
}
