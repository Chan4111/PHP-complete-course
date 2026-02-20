<?php
//Bina array() function ka use kr ke hum array me data store aur retrive kr skte hai
$arr=[1,2,3,4,5,6,7,8,9];
echo "<pre>";
print_r($arr);
echo "</pre>";

// yaha pr multidimentional array ka use krte hai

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


?>