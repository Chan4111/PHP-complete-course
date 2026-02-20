<?php
///Dispaly Current Date $time
echo date("l")."<br/>";
echo "Today is :" .date("d-m-y")."<br/>";
echo "current time:" .date("h:i:s a")."<br/><br/>";


///Convert text to Date
$futureDate = strtotime("+1week 2days");
echo "Date after One week and 2 days:" .date("Y-m-d", $futureDate)."<br/>";

///Convert text to Date
$futureDate = strtotime("+10 days");
echo "Date after One week and 10 days:" .date("Y-m-d", $futureDate)."<br/>";

///Convert text to Date
$futureDate = strtotime("-10 days");
echo "Date after One week and -10 days:" .date("Y-m-d", $futureDate)."<br/>";


//Adding and Subtracting time(dateTime Class)

$date =new DateTime("2026-02-13");
//Add 1 month(P= period, 1M=1month)
$date -> add(new DateInterval("P1M"));
echo "After 1 Month:" .$date -> format('Y-m-d')."<br/><br/>";

//Subtract 10 days(P=period, 10D=10Days)
$date ->sub(new DateInterval('P10D'));
echo "10Days Before that:" .$date ->format('y-m-d')."<br/><br/>";

// Calucate Diffrence Between two date
$d1= new DateTime("2026-2-12");
$d2=  new DateTime("2026-02-21");
$interval=$d1->diff($d2);
echo "Difference Between two Date d1 and d2: ".$interval->days. "days"."<br/><br/>";


///Validate a Date(checkdate)

//Checkdate(month,day,year)

var_dump(checkdate(2,29,2024))."<br/>";
var_dump(checkdate(2,29,2018))."<br/>";


//set timeZone(date_default_timezone_get())

date_default_timezone_set("ASIA/KOLKATA");
echo "India Time :" .date("h:i A")

?>