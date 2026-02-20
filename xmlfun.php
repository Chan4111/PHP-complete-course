<?php

echo '<h5>Welcome to the xml sample using Regex.</h5>';

$xml = file_get_contents('data.xml');


function matchValue($pattern, $text) {
    if (preg_match($pattern, $text, $match)) {
        return $match[1] ?? '';
    }
    return '';
}


function getContactPerson($xml) {

    if (preg_match('/<ContactPerson>(.*?)<\/ContactPerson>/s', $xml, $contactMatch)) {

        $contactXml = $contactMatch[1];

        return [
            'PersonName' => [
                'GivenName' => matchValue('/<GivenName>(.*?)<\/GivenName>/s', $contactXml),
                'Surname'   => matchValue('/<Surname>(.*?)<\/Surname>/s', $contactXml)
            ],
            'Telephone' => [
                'PhoneNumber' => matchValue('/PhoneNumber="(.*?)"/', $contactXml)
            ],
            'Email' => matchValue('/<Email>(.*?)<\/Email>/s', $contactXml)
        ];
    }

    return null;
}


$contactArray = getContactPerson($xml);

echo "<pre>";
print_r($contactArray);
echo "</pre>";

echo "<h3>As Associative Array (Key => Value):</h3>";
echo "<pre>";
print_r("GivenName: " . $contactArray['PersonName']['GivenName'] . "\n");
echo "Surname: " . $contactArray['PersonName']['Surname'] . "\n";
echo "PhoneNumber: " . $contactArray['Telephone']['PhoneNumber'] . "\n";
echo "Email: " . $contactArray['Email'] . "\n";
echo "</pre>";

?>
