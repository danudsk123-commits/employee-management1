<?php
namespace Modules\Employee\Services;
class SalaryCalculator {
 private const BONUS_RATES=['Intern'=>0.00,'Associate'=>0.01,'Senior'=>0.03,'Manager'=>0.05];
 public function calculate(float $salary,string $designation): array {
  // Tax percentages use the fixed Rs. 150,000 base specified in Practice Test A.
  $tax=match(true) { $salary>=150000=>150000*0.05, $salary>=100000=>150000*0.03, default=>0 };
  $bonus=$salary*(self::BONUS_RATES[$designation]??0);
  return ['monthly_tax'=>round($tax,2),'yearly_bonus'=>round($bonus,2),'monthly_net_salary'=>round($salary-$tax,2)];
 }
}
