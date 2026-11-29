<?php
namespace Modules\Employee\Models;
use Illuminate\Database\Eloquent\Model;
class Employee extends Model {
 protected $fillable=['name','email','phone','designation','monthly_salary','monthly_tax','yearly_bonus','monthly_net_salary'];
 protected $casts=['monthly_salary'=>'decimal:2','monthly_tax'=>'decimal:2','yearly_bonus'=>'decimal:2','monthly_net_salary'=>'decimal:2'];
 protected $appends=['yearly_net_salary'];
 public function getYearlyNetSalaryAttribute(): string { return number_format(((float)$this->monthly_net_salary*12)+(float)$this->yearly_bonus,2,'.',''); }
}
