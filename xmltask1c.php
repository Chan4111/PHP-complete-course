<?php

echo '<h5>Working Dynamic Regex Function</h5>';

$xml = file_get_contents('data1.xml');

if (!$xml) {
    die("XML load nahi hua");
}

function getValue($xml, $name) {

    // Tag match (case insensitive)
    $patternTag = "/<$name>(.*?)<\/$name>/si";

    if (preg_match_all($patternTag, $xml, $match) && !empty($match[1])) {
        return count($match[1]) == 1 ? $match[1][0] : $match[1];
    }

    // Attribute match (case insensitive)
    $patternAttr = '/\b' . preg_quote($name, '/') . '="(.*?)"/i';

    if (preg_match_all($patternAttr, $xml, $match) && !empty($match[1])) {
        return count($match[1]) == 1 ? $match[1][0] : $match[1];
    }

    return null;
}

$data = [
    'firstname'   => getValue($xml, 'firstname'),
    'lastname'    => getValue($xml, 'lastname'),
    'email'       => getValue($xml, 'email'),
    'nationality' => getValue($xml, 'nationality'),
    'tel'         => getValue($xml, 'tel'),
    'arrivaltime' => getValue($xml, 'arrivaltime'),

    'age'         => getValue($xml, 'age'),
    'type'        => getValue($xml, 'type'),

    'roomtypeid'  => getValue($xml, 'roomtypeid'),
    'date'        => getValue($xml, 'date'),
    'price'       => getValue($xml, 'price'),

    'OTAcommission' => getValue($xml, 'OTAcommission'),
];

echo "<pre>";
print_r($data);
echo "</pre>";

?>
