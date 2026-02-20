<?php

echo '<h5>Welcome to the xml sample using Regex.</h5>';

$xml = file_get_contents('data.xml');

function getContactPerson($xml) {

    if (preg_match('/<ContactPerson>(.*?)<\/ContactPerson>/s', $xml, $contactMatch)) {

        $contactXml = $contactMatch[1];

        preg_match('/<GivenName>(.*?)<\/GivenName>/s', $contactXml, $givenMatch);
        $givenName = $givenMatch[1] ?? '';

        preg_match('/<Surname>(.*?)<\/Surname>/s', $contactXml, $surnameMatch);
        $surname = $surnameMatch[1] ?? '';

        preg_match('/PhoneNumber="(.*?)"/', $contactXml, $phoneMatch);
        $phoneNumber = $phoneMatch[1] ?? '';

        preg_match('/<Email>(.*?)<\/Email>/s', $contactXml, $emailMatch);
        $email = $emailMatch[1] ?? '';

        return [
            'PersonName' => [
                'GivenName' => $givenName,
                'Surname' => $surname
            ],
            'Telephone' => [
                'PhoneNumber' => $phoneNumber
            ],
            'Email' => $email
        ];
    }

    return null;
}

$contactArray = getContactPerson($xml);

if ($contactArray) {

    echo "<h4>As Associative Array (print_r):</h4>";
    echo "<pre>";
    print_r($contactArray);
    echo "</pre>";

    echo "<h3>As Associative Array (Key => Value):</h3>";
    echo "<pre>";
    echo "GivenName: " . $contactArray['PersonName']['GivenName'] . "\n";
    echo "Surname: " . $contactArray['PersonName']['Surname'] . "\n";
    echo "PhoneNumber: " . $contactArray['Telephone']['PhoneNumber'] . "\n";
    echo "Email: " . $contactArray['Email'] . "\n";
    echo "</pre>";

} else {
    echo "ContactPerson not found";
}

?>
