@extends('employee.layouts.master')

@section('content')
<div class="container">
    <h2 class="text-center">Employee Attendance</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addAttendanceModal">Add New</button>
    <!-- Attendance Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Date</th>
                <th>Type</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $attendance)
                @if($attendance->employee)
                <tr>
                    <td>
                        {{ $attendance->employee->first_name }} {{$attendance->employee->last_name}}
                    </td>
                    <td>{{ $attendance->employee->first_name }} {{$attendance->employee->last_name}}</td>
                    <td>{{ $attendance->attendance_date }}</td>
                    <td>{{ ucfirst($attendance->attendance_type) }}</td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal for Add New Attendance -->
<div class="modal fade" id="addAttendanceModal" tabindex="-1" aria-labelledby="addAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAttendanceModalLabel">Add New Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Attendance Form -->
                <form action="{{ url('/employee/attendance/store') }}" method="POST">
                    @csrf

                    <!-- Employee Dropdown -->
                    <div class="mb-3">
                        <label for="employee_id" class="form-label">Employee</label>
                        <select name="employee_id" id="employee_id" class="form-control" required>
                            <option value="">Select Employee</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Attendance Date -->
                    <div class="mb-3">
                        <label for="attendance_date" class="form-label">Attendance Date</label>
                        <input type="date" name="attendance_date" id="attendance_date" class="form-control" required>
                    </div>

                    <!-- Attendance Type -->
                    <div class="mb-3">
                        <label for="attendance_type" class="form-label">Attendance Type</label>
                        <select name="attendance_type" id="attendance_type" class="form-control" required>
                            <option value="dayoff">Day Off</option>
                            <option value="awol">AWOL</option>
                            <option value="vacation leave">Vacation Leave</option>
                        </select>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
