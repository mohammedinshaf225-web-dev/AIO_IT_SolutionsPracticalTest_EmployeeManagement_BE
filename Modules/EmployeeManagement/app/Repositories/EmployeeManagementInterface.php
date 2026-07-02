<?php

namespace Modules\EmployeeManagement\app\Repositories;

interface EmployeeManagementInterface
{
    /**
     * Get all employees ordered by creation date.
     */
    public function all();

    /**
     * Create a new employee.
     */
    public function create(array $data);

    /**
     * Find an employee by ID.
     */
    public function findById($id);

    /**
     * Update an employee.
     */
    public function update($id, array $data);

    /**
     * Delete an employee by ID.
     */
    public function delete($id);

    /**
     * Search employees by phone number.
     */
    public function search($phone);
}
