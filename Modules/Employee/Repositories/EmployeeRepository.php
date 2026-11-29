<?php
namespace Modules\Employee\Repositories;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Employee\Models\Employee;
class EmployeeRepository implements EmployeeRepositoryInterface {
 public function paginate(int $perPage=100): LengthAwarePaginator { return Employee::query()->orderBy('name')->paginate($perPage); }
 public function create(array $data): Employee { return Employee::create($data); }
 public function findOrFail(int $id): Employee { return Employee::query()->findOrFail($id); }
 public function update(Employee $employee,array $data): Employee { $employee->update($data); return $employee->refresh(); }
 public function delete(Employee $employee): void { $employee->delete(); }
 public function searchByPhone(string $phone): LengthAwarePaginator { return Employee::query()->where('phone','like','%'.$phone.'%')->orderBy('name')->paginate(100); }
}
