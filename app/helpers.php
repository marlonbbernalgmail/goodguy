<?php

use Carbon\Carbon;

function pre($data)
{
  echo '<pre>';
  print_r($data);
  // echo '--------------------------------';
  die;
}

if (!function_exists('peso_format')) {
  function peso_format($amount)
  {
    return '₱' . number_format($amount, 2);
  }
}

if (! function_exists('getCurrentSalaryCycle')) {
  function getCurrentSalaryCycle()
  {
      // Get today's date
      $today = Carbon::today();

      // Check if today's date is between 1st and 15th
      if ($today->day >= 1 && $today->day <= 15) {
          // Cycle: 1st - 15th
          $startDate = $today->copy()->startOfMonth(); // 1st of the month
          $endDate = $today->copy()->day(15); // 15th of the month

          return [
              'cycle' => $startDate->format('M j') . ' - ' . $endDate->format('j'),
              'start_date' => $startDate->toDateString(),
              'end_date' => $endDate->toDateString(),
          ];
      } else {
          // Cycle: 16th - End of the month
          $startDate = $today->copy()->day(16); // 16th of the month
          $endDate = $today->copy()->endOfMonth(); // Last day of the month

          return [
              'cycle' => $startDate->format('M j') . ' - ' . $endDate->format('j'),
              'start_date' => $startDate->toDateString(),
              'end_date' => $endDate->toDateString(),
          ];
      }
  }
}
