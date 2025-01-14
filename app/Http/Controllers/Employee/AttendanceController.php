<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAttendance;
use Illuminate\Http\Request;
use App\Models\Employee;

class AttendanceController extends Controller
{
    public function index()
    {
        // Fetch all attendance records (you can add pagination or filtering as needed)
        $attendances = EmployeeAttendance::with('employee')->get();
        $employees = Employee::all();

        // Return the attendance view with the data
        return view('employee.attendance.index', compact('attendances','employees'));
    }

    public function store(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'employee_id' => 'required|exists:employees,id', // Ensure the employee exists
            'attendance_date' => 'required|date|unique:employee_attendances,attendance_date,NULL,NULL,employee_id,' . $request->employee_id, // Ensure no duplicate attendance for the same employee on the same date
            'attendance_type' => 'required|in:dayoff,awol,vacation leave',
        ]);
    
        // Create a new attendance record
        EmployeeAttendance::create([
            'employee_id' => $request->employee_id,
            'attendance_date' => $request->attendance_date,
            'attendance_type' => $request->attendance_type,
        ]);
    
        // Redirect to the attendance list with a success message
        return redirect(url('/employee/attendance'))->with('success', 'New attendance record added successfully.');
    }
    
}
