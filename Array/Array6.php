<?php
$arr1 =[
    1,
    2,
    3,
    4=>[
        13,
        14,
        15=>[
            20,
            21,
            22 =>[
                23,24,25,26,
            ]
        ],
        16,
        17,
        18=>[27,28,29,30],
        19,

    ],
    5,
    6,
    7,
    8=>[31,32,33,34,35],
    9,
    10,
    11=>[36,37,38,39],
    12,
];
echo "<pre>";
print_r($arr1);
echo "</pre>";


////Using of important function in Array
/*
 array_slice(),array_search(),array_pop(), array_merge(), array_count_value(), array-keys()
 array_chunk(), array_key_exist(), array_push(), count(), is_array()
 */

 //first using function is_array()
 var_dump(is_array($arr1));

$x=5;
if(is_array($x)){
    echo "x is an array";
}else{
    echo "x is not an array";
}
?>