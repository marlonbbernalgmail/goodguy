<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Employee;
use Carbon\Carbon;


class EmployeeController extends Controller
{

    public function index(){

        $employees = Employee::all(); // You can add pagination here if needed
        return view('employee.index', compact('employees'));

    }

    public function createEmployee(){

        return view('employee.createEmployee');
    }

    public function storeEmployee(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'monthly_salary' => 'required|numeric|min:0',
            // Add other validation rules as necessary
        ]);
    
        Employee::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'date_hired' => $request->date_hired,
            'monthly_salary' => $request->monthly_salary,
            'sss_rate' => $request->sss_rate,
            'philhealth_rate' => $request->philhealth_rate,
            'pagibig_rate' => $request->pagibig_rate,
            'status' => $request->status,
        ]);
    
        return redirect(url('/employee/create'))->with('success', 'Employee added successfully!');
    }

    public function deleteEmployee($id){

        try {
            // Find the employee by ID
            $employee = Employee::findOrFail($id);
    
            // Delete the employee
            $employee->delete();
    
            // Redirect back with a success message
            return redirect(url('/employee'))->with('success', 'Employee deleted successfully!');
        } catch (\Exception $e) {
            // Handle any errors and redirect with an error message
            return redirect(url('/employee'))->with('error', 'An error occurred while deleting the employee.');
        }
        
    }
    

}