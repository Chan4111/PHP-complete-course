<?php
//Regex to the xml code Givename
$xml =file_get_contents("data.xml");

//GiveName Extract(Regex)
preg_match_all("/YONG/i",$xml,$array);

echo"Given Name:"."<br/>";
echo"<pre>";
$n1=print_r($array[0]);
echo "</pre>";

////give name

preg_match_all("/<GivenName>(.*?)<\/GivenName>/", $xml, $match);

echo "Given Names:<br>";
echo("<pre>");
$n2=print_r($match[1]);
echo("</pre");

/// Surname Extract
preg_match_all("/<Surname>(.*?)<\/Surname>/", $xml, $match);
echo"<pre>";
$n3=print_r($match[1]);
echo"</pre>";


//For Email Extract
preg_match("/<Email>(.*?)<\/Email>/", $xml, $match);
echo "<pre>";
$n4=print_r($match[1]);
echo "</pre>";


//Telephone
preg_match('/<Telephone[^>]*PhoneNumber="([^"]+)"/', $xml, $match);
echo "<pre>";
$n5=print_r($match[1]);
echo "</pre>";


$arr = [$n1,$n2,$n3,$n4,$n5];
echo "<pre>";
print_r($arr);
echo "</pre";



?>

