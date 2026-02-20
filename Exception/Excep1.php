<?php
$a=5;

if($a>=0){
    $c=5/$a;
    echo "The Final value is" .$c;
}else{
    echo "The Final answer is wrong";
}


// supose if the value of $a=0;
$a=0;

if($a>=0){
    $c=5/$a;
    echo "The Final value is" .$c;
}else{
    echo "The Final answer is wrong";
}


/// so error will be occured like that
/*
Fatal error: Uncaught DivisionByZeroError: 
Division by zero in D:\laragon\www\Php\Exception\Excep1.php:16 Stack trace: #0 {main} thrown in D:\laragon\www\Php\Exception\Excep1.php on line 16
*/

// So Solve this problem we can use 
/*
Try-catch methord
*/
echo "<br>So Solve this problem we can use try-catch method";





?>