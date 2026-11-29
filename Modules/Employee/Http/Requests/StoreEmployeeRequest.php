<?php
namespace Modules\Employee\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreEmployeeRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return [
  'name'=>['required','string','max:120'], 'email'=>['required','email','max:190','unique:employees,email'],
  'phone'=>['required','string','max:30','unique:employees,phone'],
  'designation'=>['required',Rule::in(['Intern','Associate','Senior','Manager'])],
  'monthly_salary'=>['required','numeric','min:0','max:9999999999.99'],
 ]; }
}
