<?php

namespace Modules\EmployeeManagement\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'designation',
        'monthly_salary_package',
        'monthly_tax_value',
        'monthly_net_salary',
        'yearly_increasing_bonus',
        'yearly_net_salary',
    ];

    /**
     * Boot function to calculate computed attributes before saving.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($employee) {
            $salary = (float) $employee->monthly_salary_package;

            // 1. Calculate Monthly Tax
            $tax = 0;
            if ($salary >= 150000) {
                $tax = $salary * 0.05;
            } elseif ($salary >= 100000) {
                $tax = $salary * 0.03;
            }
            $employee->monthly_tax_value = $tax;

            // 2. Calculate Monthly Net Salary
            $monthlyNet = $salary - $tax;
            $employee->monthly_net_salary = $monthlyNet;

            // 3. Calculate Yearly Bonus based on designation
            $bonusRates = [
                'Manager'   => 0.05,
                'Senior'    => 0.03,
                'Associate' => 0.01,
                'Intern'    => 0.00,
            ];
            $rate = $bonusRates[$employee->designation] ?? 0;
            $bonus = $salary * $rate;
            $employee->yearly_increasing_bonus = $bonus;

            // 4. Calculate Yearly Net Salary (include increased bonus)
            $employee->yearly_net_salary = ($monthlyNet * 12) + $bonus;
        });
    }
}