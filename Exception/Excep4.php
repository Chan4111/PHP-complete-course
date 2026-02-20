<?php
echo "Kudh ka exception bana kr call kr skte hai <br> ";

class MyException extends Exception{
    function errorMessage(){
        $error ="My exception Message: " .$this->getMessage().
        "<br> Error on Line no : " .$this->getLine();
        return $error;
    }
}
    function division($n){
        try{
            if($n <= 0){
                throw new Exception("<br> Enter the valid number.");

            }
            if($n == 3){
                throw new MyException("Number is 3.");
            }
            $div=5/$n;
            echo "<br>" .$div;
        }
        catch(MyException $e){
            echo $e->errorMessage();
        }
        catch(Exception $e){
            echo $e ->getMessage()."<br/>";// get messege se ye pta chal jayega ki kya error hai
            echo $e ->getLine()."<br/>";
            echo $e ->getFile()."<br/>";
            echo $e ->getCode()."<br/>";
        }
    }
    division(3)."<br/>";
    //division(0)."<br/>";
   // division(4)."<br/>";

?>