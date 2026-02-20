<?php

echo '<h5>Welcome to the xml sample using Single Dynamic Function.</h5>';

$xml = file_get_contents('data1.xml');

function getValue($xml, $name) {

    // Tag match hoga kewal
    $patternTag = "/<$name>(.*?)<\/$name>/s";

    if (preg_match_all($patternTag, $xml, $match) && !empty($match[1])) {
        return count($match[1]) == 1 ? $match[1][0] : $match[1];
    }

    // Attribute match krna hai yha pr kewal
    $patternAttr = '/\b' . preg_quote($name, '/') . '="(.*?)"/';

    if (preg_match_all($patternAttr, $xml, $match) && !empty($match[1])) {
        return count($match[1]) == 1 ? $match[1][0] : $match[1];
    }

    return '';
}
$data = [
    'guests'=> [
        'name' =>[
            'firstname'=>getValue($xml, 'firstname'),
            'lastname'=>getValue($xml, 'lastname'),
        ],
        'age'=>getValue($xml, 'age'),
        'type'=>getValue($xml, 'type'),
    ],
    'night'     => [
        'roomtype'       =>getValue($xml, 'roomtype'),
        'date'       =>getValue($xml, 'date'),
        'isbreakfastincluded'       =>getValue($xml, 'isbreakfastincluded'),
        'pax'       =>getValue($xml, 'pax'),
        'price'       =>getValue($xml, 'price'),
        'rateplanid'       =>getValue($xml, 'rateplanid'),
    ],
    'bill' => [
    'OTAcommission' => getValue($xml, 'OTAcommission'),
    'OTAdue'        => getValue($xml, 'OTAdue'),
    'currency'      => getValue($xml, 'currency'),
    'due'           => getValue($xml, 'due'),
    'paid'          => getValue($xml, 'paid'),
    'paymenttype'   => getValue($xml, 'paymenttype'),
    ],
    'email'       =>getValue($xml, 'email'),
    'nationality'       => getValue($xml, 'nationality'),
    'tel'      =>getValue($xml ,'tel'),
    'arrivaltime' =>getValue($xml,'arrivaltime'),
];

echo "<pre>";
print_r($data);
echo "</pre>";

?>
