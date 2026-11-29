<?php
namespace Modules\Employee\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateEmployeeRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { $id=$this->route('id'); return [
  'phone'=>['sometimes','required','string','max:30',Rule::unique('employees','phone')->ignore($id)],
  'monthly_salary'=>['sometimes','required','numeric','min:0','max:9999999999.99'],
 ]; }
}
