<?php
$arr = array("car1","car2","car3","car4");
/* to print the element of array indivisual to use the 'echo' and 
when we print all the element of the arry to use 'Print-r()'
*/
echo $arr[0] ."<br/>";
echo $arr[1] ."<br/>";
echo $arr[2] ."<br/>";

// use of Print_r()
print_r($arr) ."<br/>";

//to print in Array formate use <pre></pre>
echo "<pre>";
print_r($arr);
echo "</pre>"."<br/>";


//if to add a new element in existing array
$arr[4]= "car4";
$arr[5]="car5";
$arr[6]="car6";

echo "<pre>";
print_r($arr);
echo "</pre>";




?>