![Redirects Manager for Filament 5 by Gordeev.Pro](docs/cover.jpg)

# Redirects for Filament

Manage 301, 302, and 410 URL redirects in Filament 5 with loop prevention, automatic chain flattening, hit counters, and plug-and-play Laravel middleware.

**Filament 5** · Laravel 12/13 · PHP 8.4+ · Apache-2.0 · [Русская инструкция](README.ru.md)

## Features

- Full Filament 5 resource for `301 Permanent`, `302 Temporary`, and `410 Gone` rules.
- Automatic path normalization, reserved-prefix protection (`/admin`, `/livewire`, `/storage`, etc.), and self-loop validation.
- Automatic chain flattening (`A → B` then `B → C` updates `A → C`) via `Redirect::remember()` and `Redirect::rememberSlugChange()`.
- Hit counter with `last_hit_at` timestamp and optional query-string preservation.
- Ships with English, Russian, and Simplified Chinese translations.

## Installation

```sh
composer require gordeevpro/filament-redirects
php artisan vendor:publish --tag=filament-redirects-migrations
php artisan migrate
```

## Setup

1. Register `RedirectsPlugin` in your Filament panel provider:

```php
use GordeevPro\FilamentRedirects\RedirectsPlugin;

return $panel
    ->plugins([
        RedirectsPlugin::make()
            ->navigationGroup('SEO'),
    ]);
```

2. Attach `HandleRedirects` middleware in `bootstrap/app.php` (or on your web route group):

```php
use GordeevPro\FilamentRedirects\Http\Middleware\HandleRedirects;

$middleware->web(prepend: [
    HandleRedirects::class,
]);
```

3. Optionally record automatic 301 redirects when a model slug changes:

```php
use GordeevPro\FilamentRedirects\Models\Redirect;

Redirect::rememberSlugChange($page);
```

## Verification

Create a 301 redirect from an unused path to an existing page. Request the old URL and check the response status, destination and hit count.

## Support

If this package saves your team time, you can support ongoing maintenance of our open-source Filament 5 packages:

[![Support Gordeev.Pro on Boosty](https://img.shields.io/badge/Support%20on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

## License

Apache License 2.0. See [LICENSE.md](LICENSE.md) and [NOTICE](NOTICE).
