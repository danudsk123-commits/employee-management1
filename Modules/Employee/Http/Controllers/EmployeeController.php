<?php
namespace Modules\Employee\Http\Controllers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Employee\Http\Requests\StoreEmployeeRequest;
use Modules\Employee\Http\Requests\UpdateEmployeeRequest;
use Modules\Employee\Repositories\EmployeeRepositoryInterface;
use Modules\Employee\Services\SalaryCalculator;
class EmployeeController extends Controller {
 public function __construct(private EmployeeRepositoryInterface $employees,private SalaryCalculator $calculator) {}
 public function index(): JsonResponse { return response()->json($this->employees->paginate()); }
 public function store(StoreEmployeeRequest $request): JsonResponse {
  $data=$request->validated(); $computed=$this->calculator->calculate((float)$data['monthly_salary'],$data['designation']);
  $employee=$this->employees->create(array_merge($data,$computed));
  return response()->json(['message'=>'Employee created successfully.','data'=>$employee],201);
 }
 public function update(UpdateEmployeeRequest $request,int $id): JsonResponse {
  $employee=$this->employees->findOrFail($id); $data=$request->validated();
  if(array_key_exists('monthly_salary',$data)) $data=array_merge($data,$this->calculator->calculate((float)$data['monthly_salary'],$employee->designation));
  $updated=$this->employees->update($employee,$data);
  return response()->json(['message'=>'Employee updated successfully.','data'=>$updated]);
 }
 public function destroy(int $id): JsonResponse { $this->employees->delete($this->employees->findOrFail($id)); return response()->json(['message'=>'Employee deleted successfully.']); }
 public function search(Request $request): JsonResponse { $data=$request->validate(['phone'=>['required','string','max:30']]); return response()->json($this->employees->searchByPhone($data['phone'])); }
}
