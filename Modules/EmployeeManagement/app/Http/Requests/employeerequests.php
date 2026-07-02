<?php

namespace Modules\EmployeeManagement\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class employeerequests extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $employee = $this->route('employee') ?? $this->route('employeemanagement');
        $employeeId = is_object($employee) ? $employee->id : $employee;

        if ($this->isMethod('post')) {
            return [
                'name'                   => 'required|string|max:255',
                'email'                  => 'required|email|max:255|unique:employees,email',
                'phone'                  => 'required|string|regex:/^\d{10}$/|unique:employees,phone',
                'designation'            => ['required', Rule::in(['Intern', 'Associate', 'Senior', 'Manager'])],
                'monthly_salary_package' => 'required|numeric|min:0',
            ];
        }

        // For PUT/PATCH updates (phone and salary package only)
        return [
            'phone'                  => ['required', 'string', 'regex:/^\d{10}$/', Rule::unique('employees')->ignore($employeeId)],
            'monthly_salary_package' => 'required|numeric|min:0',
        ];
    }
}
