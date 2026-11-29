# Employee module setup
Add PSR-4 mapping in backend/composer.json: `"Modules\\Employee\\": "Modules/Employee/"`. Run `composer dump-autoload`. Register `Modules\\Employee\\Providers\\EmployeeServiceProvider::class` in `bootstrap/providers.php` if auto-discovery does not load it. Then run `php artisan migrate`.
