<?php

//$date = "2026-02-16";
//$daysToAdd = 3;

function isLeapYear($year) {
    if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
        return true;
    }
    return false;
}
function getDaysInMonth($month, $year) {

    if ($month == 1 || $month == 3 || $month == 5 || 
        $month == 7 || $month == 8 || $month == 10 || $month == 12) {
        return 31;
    }

    if ($month == 4 || $month == 6 || 
        $month == 9 || $month == 11) {
        return 30;
    }
    if ($month == 2) {   //ye feburary ke liye hai
        if (isLeapYear($year)) {
            return 29;
        } else {
            return 28;
        }
    }
}
function e2xdateday($date,$daysToAdd){
// Step 1: Split date
$parts = explode("-", $date);

$year = $parts[0];
$month = $parts[1];
$day = $parts[2];

//// check krna hai ki Month or days invalid to nhi hai
if ($month < 1 || $month > 12) {
        echo "Invalid Month ";
        return;
    }
if ($day < 1 || $day > getDaysInMonth($month, $year)) {
        echo "Invalid Date ";
        return;
    }
// Step 2: Add days
$day = $day + $daysToAdd;

while ($day > getDaysInMonth($month, $year)) {
    $day -= getDaysInMonth($month, $year);
    $month++;

    if ($month > 12) {
        $month = 1;
        $year++;
    }
}
echo $year . "-" . $month . "-" . $day;

}
e2xdateday("2026-12-40",'2') ;///leap year nhi hai
echo "<br/>";
e2xdateday("2024-02-29",'2') ;///leap year hai
echo "<br/>";
e2xdateday("2028-02-29",'2') ;//leap year hai


?>
