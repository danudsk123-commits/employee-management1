<?php
namespace Modules\Employee\Providers;
use Illuminate\Support\ServiceProvider;
use Modules\Employee\Repositories\EmployeeRepository;
use Modules\Employee\Repositories\EmployeeRepositoryInterface;
class EmployeeServiceProvider extends ServiceProvider {
 public function register(): void { $this->app->bind(EmployeeRepositoryInterface::class,EmployeeRepository::class); }
 public function boot(): void {
  $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
  $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
 }
}
