<?php
echo "Function in Exception Handling  <br> ";

function errorMessage($a){
    try{
    if($a<=0){
        throw new Exception("Enter the valid value of a "); /// abhi output ye aayega
    }
    $b=5/$a;
    echo "the value of b is :" .$b ."<br/>";
}
catch(Exception $e){ ///$e object ke tarh kam krega jaruri nhi ki hum $e hi de hum kuchh bhi de skte hai
    echo $e ->getMessage()."<br/>";// get messege se ye pta chal jayega ki kya error hai
    echo $e ->getLine()."<br/>";
    echo $e ->getFile()."<br/>";
    echo $e ->getCode()."<br/>";

}
}

errorMessage(3)."<br/>";
errorMessage(5)."<br/>";
errorMessage(0)."<br/>";






?>