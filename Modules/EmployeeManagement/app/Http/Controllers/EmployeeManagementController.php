<?php

namespace Modules\EmployeeManagement\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\EmployeeManagement\app\Http\Requests\employeerequests;
use Modules\EmployeeManagement\app\Repositories\EmployeeManagementInterface;
use Illuminate\Http\Request;

class EmployeeManagementController extends Controller
{
    protected $employeeRepository;

    public function __construct(EmployeeManagementInterface $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    /**
     * Display a listing of employees.
     */
    public function index()
    {
        return response()->json($this->employeeRepository->all());
    }

    /**
     * Store a newly created employee.
     */
    public function store(employeerequests $request)
    {
        $employee = $this->employeeRepository->create($request->validated());
        return response()->json($employee, 201);
    }

    /**
     * Display the specified employee.
     */
    public function show($id)
    {
        $employee = $this->employeeRepository->findById($id);
        return response()->json($employee);
    }

    /**
     * Update the specified employee (phone and salary package only).
     */
    public function update(employeerequests $request, $id)
    {
        $employee = $this->employeeRepository->update($id, $request->validated());
        return response()->json($employee);
    }

    /**
     * Remove the specified employee.
     */
    public function destroy($id)
    {
        $this->employeeRepository->delete($id);
        return response()->json(['message' => 'Employee deleted successfully']);
    }

    /**
     * Search employees by phone number.
     */
    public function search(Request $request)
    {
        $phone = $request->query('phone');
        $employees = $this->employeeRepository->search($phone);
        return response()->json($employees);
    }
}
