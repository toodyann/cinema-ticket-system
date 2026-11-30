# Cinema Ticket System

[![PHP CI Application](https://github.com/toodyann/cinema-ticket-system/actions/workflows/php-ci.yml/badge.svg)](https://github.com/toodyann/cinema-ticket-system/actions/workflows/php-ci.yml)

Навчальний Laravel-застосунок з афішею кінотеатру та бронюванням місць. Каталог і бронювання мають спільні сервіси для Web та API. Web використовує сесію, а API версії 1 — токени Laravel Sanctum. Після підтвердження бронювання застосунок ставить надсилання листа в чергу.

## Локальний запуск

Потрібні PHP 8.2 або новіший, Composer і розширення PDO SQLite.

```sh
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Афіша доступна за адресою `http://127.0.0.1:8000/movies`. Початкові дані лише для `APP_ENV=local` містять обліковий запис `viewer@example.test` із паролем `local-demo-only`. Локальний поштовий драйвер записує листи до журналу.

## Черга і перевірки

```sh
php artisan queue:work --queue=notifications
php artisan test
vendor/bin/pint --test
php artisan route:list --except-vendor -v
php artisan route:cache
php artisan route:clear
```

У локальному середовищі з `APP_DEBUG=true` девзалежність формує UML-діаграму за адресою `/uml`. У виробничому середовищі провайдер документації не реєструється. Перед кешуванням на сервері встановіть `APP_ENV=production` і `APP_DEBUG=false`.
