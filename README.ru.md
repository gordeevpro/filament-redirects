![Переадресации для Filament 5 от Gordeev.Pro](docs/cover.jpg)

# Redirects для Filament 5

Управление переадресациями `301`, `302` и `410 Gone` в Filament 5 с защитой от циклов, схлопыванием цепочек, счётчиком переходов и готовым middleware для Laravel.

**Filament 5** · Laravel 12/13 · PHP 8.4+ · Apache-2.0 · [English documentation](README.md)

## Возможности

- Ресурс Filament 5 для правил `301 Постоянная`, `302 Временная` и `410 Удалена (Gone)`.
- Нормализация путей, защита системных префиксов (`/admin`, `/livewire`, `/storage`) и запрет зацикливания.
- Автоматическое схлопывание цепочек (`A → B` и `B → C` превращается в `A → C`) через `Redirect::remember()` и `Redirect::rememberSlugChange()`.
- Подсчёт переходов, дата последнего срабатывания и сохранение query-параметров.
- Переводы интерфейса: русский, английский и китайский (`zh_CN`).

## Установка

```sh
composer require gordeevpro/filament-redirects
php artisan vendor:publish --tag=filament-redirects-migrations
php artisan migrate
```

## Подключение

1. Зарегистрируйте `RedirectsPlugin` в панели Filament:

```php
use GordeevPro\FilamentRedirects\RedirectsPlugin;

return $panel
    ->plugins([
        RedirectsPlugin::make()
            ->navigationGroup('SEO'),
    ]);
```

2. Подключите middleware `HandleRedirects` в `bootstrap/app.php`:

```php
use GordeevPro\FilamentRedirects\Http\Middleware\HandleRedirects;

$middleware->web(prepend: [
    HandleRedirects::class,
]);
```

## Проверка

Создайте редирект 301 со свободного адреса на существующую страницу. Откройте старый адрес и проверьте код ответа, адрес назначения и счётчик переходов.

## Поддержка проекта

[![Поддержать Gordeev.Pro на Boosty](https://img.shields.io/badge/%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C%20%D0%BD%D0%B0-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

## Лицензия

Apache License 2.0. Подробности в [LICENSE.md](LICENSE.md) и [NOTICE](NOTICE).
