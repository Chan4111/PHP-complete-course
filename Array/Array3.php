<?php
// how to use of associate array
$arr =array(
    'name' => "Chandan",
    'company' => "E2x",
    'age'=> 21,
    'status' => true,
);

echo "<pre>";
print_r($arr);
echo "</pre>";

//How to add the element in array
$arr['test'] ="testing";
$arr['Degree'] ="B.tech";

echo "<pre>";
print_r($arr);
echo "</pre>";


?>