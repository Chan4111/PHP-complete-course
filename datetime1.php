<?php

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

// day name find krna hai
function getDayName($year, $month, $day) {

    if ($month < 3) {
        $month += 12;
        $year--;
    }

    $k = $year % 100;
    $j = floor($year / 100);

    $h = ($day + floor((13*($month+1))/5) + $k + floor($k/4) + floor($j/4) + (5*$j)) % 7;

    $days = array("Saturday","Sunday","Monday","Tuesday","Wednesday","Thursday","Friday");

    return $days[$h];
}

function e2xdateday($date,$daysToAdd){

    $parts= explode("-", $date);

    $year = $parts[0];
    $month = $parts[1];
    $day = $parts[2];

    // Validation
    if ($month < 1 || $month > 12) {
        echo "Invalid Month<br>";
        return;
    }

    if ($day < 1 || $day > getDaysInMonth($month,$year)) {
        echo "Invalid Date<br>";
        return;
    }

    // Add days
    $day += $daysToAdd;

    while ($day > getDaysInMonth($month,$year)) {
        $day -= getDaysInMonth($month,$year);
        $month++;

        if ($month > 12) {
            $month = 1;
            $year++;
        }
    }

    $dayName = getDayName($year,$month,$day);

    $newDate = $year . "-" . $month . "-" . $day;

    // Remaining days from today
    $today = date("Y-m-d");
    $remaining = (strtotime($newDate) - strtotime($today)) / (60*60*24);

    echo "New Date: ".$newDate."<br>";
    echo "Day: ".$dayName."<br>";
    echo "Days from today: ".$remaining."<br><br>";
}

e2xdateday("2026-12-14",2);  
e2xdateday("2024-02-29",2);  
e2xdateday("2028-02-29",2);

?>
