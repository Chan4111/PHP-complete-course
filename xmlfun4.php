<?php

echo '<h5>Welcome to the xml sample using Dynamic Regex.</h5>';

$xml = file_get_contents('data.xml');

function getTagValue($xml, $tagName) {

    $pattern = "#<$tagName>(.*?)</$tagName>#s";

    if (preg_match($pattern, $xml, $match)) {
        return $match[1];
    }

    return '';
}

function getAttributeValue($xml, $attributeName) {

    $pattern = "#$attributeName=\"(.*?)\"#";

    if (preg_match($pattern, $xml, $match)) {
        return $match[1];
    }

    return '';
}

$data = [
    'GivenName'   => getTagValue($xml, 'GivenName'),
    'Surname'     => getTagValue($xml, 'Surname'),
    'PhoneNumber' => getAttributeValue($xml, 'PhoneNumber'),
    'Email'       => getTagValue($xml, 'Email')
];

echo "<pre>";
print_r($data);
echo "</pre>";

?>
