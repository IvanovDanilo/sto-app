# STO — заявки на автосервіс (Laravel)

1 route, 1 controller, 1 request, 1 validator, 1 service, 1 table, 1 migration.
Форма створення заявки + останні 10 записів на сторінці `/sto`.

## Запуск
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve

Відкрити: http://127.0.0.1:8000/sto
