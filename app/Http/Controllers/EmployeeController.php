<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\GroceryTransaction;
use App\Models\CashAdvance;
use App\Models\CashOnhand;
use Carbon\Carbon;


class EmployeeController extends Controller
{

    public function index()
    {

        $employees = Employee::all(); // You can add pagination here if needed

        foreach ($employees as $employee) {
            // Calculate the total unpaid cash advance for the employee
            $employee->total_cash_advance = CashAdvance::where('employee_id', $employee->id)
                ->where('status', 'unpaid')
                ->sum('amount');

            // Calculate the total from grocery transactions where the status matches the grocery_link_name
            $employee->total_grocery_transactions = GroceryTransaction::where('status', $employee->grocery_link_name)
                ->sum('total');
        }

        return view('employee.index', compact('employees'));
    }

    public function createEmployee()
    {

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

    public function deleteEmployee($id)
    {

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

    // Method to show the edit form for the employee
    public function editEmployee($id)
    {
        // Find the employee by ID
        $employee = Employee::findOrFail($id);

        // Return the edit view with the employee data
        return view('employee.editEmployee', compact('employee'));
    }

    // Method to handle the update
    public function updateEmployee(Request $request, $id)
    {
        // Validate the incoming data
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email,' . $id, // Unique except for current employee
            'monthly_salary' => 'required|numeric|min:0',
            // Add other validation rules as necessary
        ]);

        try {
            // Find the employee by ID
            $employee = Employee::findOrFail($id);

            // Update the employee's data
            $employee->update([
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

            // Redirect with success message
            return redirect(url('/employee'))->with('success', 'Employee updated successfully!');
        } catch (\Exception $e) {
            // Handle any errors and redirect with an error message
            return redirect(url('/employee'))->with('error', 'An error occurred while updating the employee.');
        }
    }

    public function show($id)
    {
        // Find the employee by ID
        $employee = Employee::findOrFail($id);

        // Return the view with the employee data
        return view('employee.show', compact('employee'));
    }


    // Method to show the cash advance form
    public function showCashAdvanceForm($id)
    {
        // Find the employee by ID
        $employee = Employee::findOrFail($id);

        $unpaidCashAdvances = $employee->cashAdvances()->where('status', 'unpaid')->get();

        // Return the cash advance form view with the employee data
        return view('employee.cashAdvance', compact('employee', 'unpaidCashAdvances'));
    }

    public function storeCashAdvance(Request $request, $id)
    {
        // Validate the input
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        try {

            // Create a new cash advance record
            CashAdvance::create([
                'employee_id' => $id,
                'amount' => $request->amount,
            ]);

            // Redirect back with a success message
            return redirect(url('/employee'))->with('success', 'Cash advance recorded successfully!');
        } catch (\Exception $e) {
            // Handle any errors and redirect with an error message
            return redirect(url('/employee'))->with('error', 'An error occurred while processing the cash advance.');
        }
    }

    public function viewGroceryTransactions($id)
    {
        // Find the employee by ID
        $employee = Employee::findOrFail($id);

        // Fetch grocery transactions related to the employee's grocery_link_name
        $groceryTransactions = GroceryTransaction::where('status', $employee->grocery_link_name)
            ->get();

        // Return a view to display the grocery transactions
        return view('employee.grocery_transactions', compact('employee', 'groceryTransactions'));
    }

    public function markAllPaid($id)
    {
        // Find the employee by ID
        $employee = Employee::findOrFail($id);

        // Calculate the total of unpaid grocery transactions for this employee
        $totalPaid = GroceryTransaction::where('status', $employee->grocery_link_name)
            ->sum('total'); // Sum the total of unpaid grocery transactions

        // Update all unpaid grocery transactions for this employee
        GroceryTransaction::where('status', $employee->grocery_link_name)
            ->update(['status' => 'paid']);

        CashOnhand::create([
            'amount' => $totalPaid,
            'from' => 'sales',
            'batch_date' => Carbon::now()->format('Ymd')
        ]);

        return redirect(url('/employee/grocery-transactions/' . $id))
            ->with('success', 'All unpaid grocery transactions have been marked as paid.');
    }

    public function markAllCashAdvancesPaid($id)
    {
        // Find the employee by ID
        $employee = Employee::findOrFail($id);
    
        // Calculate the total of unpaid cash advances for this employee
        $totalPaid = CashAdvance::where('employee_id', $employee->id)
            ->where('status', 'unpaid')
            ->sum('amount'); // Sum the total of unpaid cash advances
    
        // Update all unpaid cash advances to 'paid' for this employee
        CashAdvance::where('employee_id', $employee->id)
            ->where('status', 'unpaid')
            ->update(['status' => 'paid']);
    
        // Optionally log this transaction in a CashOnhand model or similar (if needed)
        CashOnhand::create([
            'amount' => $totalPaid,
            'from' => 'sales',
            'batch_date' => Carbon::now()->format('Ymd') // Current date in Ymd format
        ]);
    
        // Redirect back with a success message
        return redirect(url('/employee/cash-advance/' . $employee->id))
            ->with('success', 'All unpaid cash advances have been marked as paid.');
    }
    
}
