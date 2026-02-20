<?php
//multidimentional array
$arr =array(
    'name' => "Chandan",
    'company' => "E2x",
    'age'=> 21,
    'status' => true,
    'mobile' => array(
        'Number1'=> "5478468451",
        'Number2'=> "5746854124",
    ),
    'Books name' => array(
        'book1'=>"DBMS",
        'book2'=> "OS",
        'book3' => "html",
        'book4' =>  "php",
    ),
);

$arr['mobile'] =array(216444539,73536271,838356728);
$arr['mobile'] =array([2]=>545125521);
echo "<pre>";
print_r($arr);
echo "</pre>";



?>