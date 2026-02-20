<?php

echo '<h5>Welcome to the xml sample using Regex.</h5>';

$xml = file_get_contents('data.xml');

function getContactPerson($xml) {

    $pattern = '/<ContactPerson>.*?
                <GivenName>(.*?)<\/GivenName>.*?
                <Surname>(.*?)<\/Surname>.*?
                PhoneNumber="(.*?)".*?
                <Email>(.*?)<\/Email>.*?
                <\/ContactPerson>/sx';

    if (preg_match($pattern, $xml, $match)) {

        return [
            'GivenName'   => $match[1] ?? '',
            'Surname'     => $match[2] ?? '',
            'PhoneNumber' => $match[3] ?? '',
            'Email'       => $match[4] ?? ''
        ];
    }

    return null;
}

$data = getContactPerson($xml);

echo "<pre>";
print_r($data);
echo "</pre>";

?>
