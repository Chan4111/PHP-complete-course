<?php
$arr1 =[
   1,
   2,
   3,
   4,
   5,
   6,
   7,
   8,
   9,
];
echo "<pre>";
print_r($arr1);
echo "</pre>";
///By using array-search()
echo "//Using array_search()"."<br/>";

echo array_search('1',$arr1)."<br/>";
echo array_search('8', $arr1)."<br/>";
 

//By using array_slice()
echo "//Using array_slice()"."<br/>";
$cha= array_slice($arr1,2);
echo "<pre>";
print_r($cha);
echo "</pre>";


//By using array_chunk()
echo "//Using array_chunk()"."<br/>";
$e2x= array_chunk($arr1,2);
echo "<pre>";
print_r($e2x);
echo "</pre>";

$e2x= array_chunk($cha,4);
echo "<pre>";
print_r($e2x);
echo "</pre>";


//By using array_pop()
echo "//Using array_pop()"."<br/>";
$e2x= array_pop($cha);
echo "<pre>";
print_r($e2x);
echo "</pre>";

//By using array_push()
echo "//Using array_push()"."<br/>";
$e2x= array_push($arr1,'45');
echo "<pre>";
print_r($e2x);
echo "</pre>";
?>