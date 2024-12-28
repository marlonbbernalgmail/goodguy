<?php
 function pre($data) {
    echo '<pre>';
    print_r($data);
    // echo '--------------------------------';
   die;
 }

 if (!function_exists('peso_format')) {
  function peso_format($amount) {
      return '₱' . number_format($amount, 2);
  }
}