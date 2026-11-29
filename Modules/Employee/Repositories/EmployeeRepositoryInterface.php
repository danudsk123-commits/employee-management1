<?php
namespace Modules\Employee\Repositories;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Employee\Models\Employee;
interface EmployeeRepositoryInterface {
 public function paginate(int $perPage=100): LengthAwarePaginator;
 public function create(array $data): Employee;
 public function findOrFail(int $id): Employee;
 public function update(Employee $employee,array $data): Employee;
 public function delete(Employee $employee): void;
 public function searchByPhone(string $phone): LengthAwarePaginator;
}
