<?php

namespace App\Helpers;

use App\Models\EmployeeAttendance;
use Carbon\Carbon;

class SalaryCycleHelper
{
    /**
     * Get the days worked and day-off count for an employee within the current salary cycle.
     *
     * @param  int  $employeeId
     * @return array
     */
    public static function getDaysWorkedAndDayOffs($employeeId)
    {
        // Get the start and end dates for the current salary cycle
        $cycleStartDate = Carbon::parse(getCurrentSalaryCycle()['start_date']);
        $cycleEndDate = Carbon::parse(getCurrentSalaryCycle()['end_date']);

        // Calculate the total number of days in the salary cycle
        $totalDaysInCycle = $cycleStartDate->diffInDays($cycleEndDate) + 1;

        // Calculate the number of day-offs taken by the employee in this cycle
        $dayOffCount = EmployeeAttendance::where('employee_id', $employeeId)
            ->where('attendance_type', 'dayoff')
            ->whereBetween('attendance_date', [$cycleStartDate, $cycleEndDate])
            ->count();

        // Calculate the number of days worked by subtracting day-offs from total days in the cycle
        $daysWorked = $totalDaysInCycle - $dayOffCount;

        return [
            'daysWorked' => $daysWorked,
            'dayOffCount' => $dayOffCount,
        ];
    }
}
