<?php

namespace Modules\EmployeeManagement\app\Repositories;

use Modules\EmployeeManagement\app\Models\Employee;

class EmployeeManagementImplimentation implements EmployeeManagementInterface
{
    /**
     * Get all employees ordered by creation date.
     */
    public function all()
    {
        return Employee::orderBy('created_at', 'desc')->get();
    }

    /**
     * Create a new employee.
     */
    public function create(array $data)
    {
        return Employee::create($data);
    }

    /**
     * Find an employee by ID.
     */
    public function findById($id)
    {
        return Employee::findOrFail($id);
    }

    /**
     * Update an employee.
     */
    public function update($id, array $data)
    {
        $employee = $this->findById($id);
        $employee->update($data);
        return $employee;
    }

    /**
     * Delete an employee by ID.
     */
    public function delete($id)
    {
        $employee = $this->findById($id);
        return $employee->delete();
    }

    /**
     * Search employees by phone number.
     */
    public function search($phone)
    {
        if (!$phone) {
            return Employee::all();
        }
        return Employee::where('phone', 'like', "%{$phone}%")->get();
    }
}
