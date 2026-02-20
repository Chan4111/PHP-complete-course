<?php

echo '<h5>Welcome to the xml sample using Single Dynamic Function.</h5>';

$xml = file_get_contents('data.xml');

function getValue($xml, $name) {

    // Pehle tag check karega
    $patternTag = "\<$name>(.*?)<\/$name>\s"; /// \ \   to / ye lgana padega hai ye koi bhi chhej ko escape nhi krta hai

    if (preg_match($patternTag, $xml, $match)) {
        return $match[1];
    }

    // Agar tag nahi mila to attribute check karega
    $patternAttr = "/$name=\"(.*?)\"/";

    if (preg_match($patternAttr, $xml, $match)) {
        return $match[1];
    }

    return '';
}

$data = [
    'GivenName'   => getValue($xml, 'GivenName'),
    'Surname'     => getValue($xml, 'Surname'),
    'PhoneNumber' => getValue($xml, 'PhoneNumber'),
    'Email'       => getValue($xml, 'Email')
];

echo "<pre>";
print_r($data);
echo "</pre>";

?>
