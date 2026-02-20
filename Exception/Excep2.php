<?php
// so error will be occured like that
/*
Fatal error: Uncaught DivisionByZeroError: 
Division by zero in D:\laragon\www\Php\Exception\Excep1.php:16 Stack trace: #0 {main} thrown in D:\laragon\www\Php\Exception\Excep1.php on line 16
*/

// So Solve this problem we can use 
/*
Try-catch methord
*/
echo "So Solve this problem we can use try-catch method  <br>";

$a=0;

try{
    if($a<=0){
        throw new Exception("Enter the valid value of a "); /// abhi output ye aayega
    }
    $b=5/$a;
    echo "the value of $b is :" .$b ."<br/>";
}
catch(Exception $e){ ///$e object ke tarh kam krega jaruri nhi ki hum $e hi de hum kuchh bhi de skte hai
    echo $e ->getMessage()."<br/>";// get messege se ye pta chal jayega ki kya error hai
    echo $e ->getLine()."<br/>";
    echo $e ->getFile()."<br/>";
    echo $e ->getCode()."<br/>";

}

echo "<br/>";
echo "<br/>";
/////  agar yaha pr hum $a=0 se jayda de like 2,3,4,1,........no-zero value
$a=2;

try{
    if($a<=0){
        throw new Exception("Enter the valid value of a ");
    }
    $b=5/$a;
    echo "the value of $b is :" .$b ."<br/>";   // ab output ye aayega
}
catch(Exception $e){ 
    echo $e ->getMessage();
}


// Finally ke bare me baat kre to wo error aaye ya na aaye hmesa execute hoga 
echo "<br/>";
echo "<br/>";

///Error are ocurred
$a=0;

try{
    if($a<=0){
        throw new Exception("Enter the valid value of a : <br>" ); /// abhi output ye aayega
    }
    $b=5/$a;
    echo "the value of $b is :" .$b ."<br/>";
}
catch(Exception $e){ ///$e object ke tarh kam krega jaruri nhi ki hum $e hi de hum kuchh bhi de skte hai
    echo $e ->getMessage()."<br/>";// get messege se ye pta chal jayega ki kya error hai
    echo $e ->getLine()."<br/>";
    echo $e ->getFile()."<br/>";
    echo $e ->getCode()."<br/>";
}
finally{
    echo "Hum to chalega hi Kyu ki hum Finally() hai na ";
}

echo "<br/>";
echo "<br/>";


// if error is not occured 
$a=2;

try{
    if($a<=0){
        throw new Exception("Enter the valid value of a ");
    }
    $b=5/$a;
    echo "the value of $b is :" .$b ."<br/>";   // ab output ye aayega
}
catch(Exception $e){ 
    echo $e ->getMessage();
}
finally{
    echo "Hum to chalega hi Kyu ki hum Finally() hai na ";
}


// Finally ke bare me baat kre to wo error aaye ya na aaye hmesa execute hoga 
echo "<br/>";
echo "<br/>";



?>