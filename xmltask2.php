<?php

echo '<h5>Welcome to the xml sample using Single Dynamic Function.</h5>';

$xml = file_get_contents('data1.xml');

function getValue($xml, $name) {

    $patternTag = "/<$name>(.*?)<\/$name>/s";

    if (preg_match_all($patternTag, $xml, $match) && !empty($match[1])) {
        return count($match[1]) == 1 ? $match[1][0] : $match[1];
    }

    $patternAttr = '/\b' . preg_quote($name, '/') . '="(.*?)"/';

    if (preg_match_all($patternAttr, $xml, $match) && !empty($match[1])) {
        return count($match[1]) == 1 ? $match[1][0] : $match[1];
    }

    return '';
}

$data['booking_info'] = [
    'firstname'        => getValue($xml, 'firstname'),
    'lastname'         => getValue($xml, 'lastname'),
    'email'            => getValue($xml, 'email'),
    'nationality'      => getValue($xml, 'nationality'),
    'tel'              => getValue($xml, 'tel'),
    'arrivaltime'      => getValue($xml, 'arrivaltime'),
    'creationdatetime' => getValue($xml, 'creationdatetime'),
];



$names = getValue($xml, 'name');
$ages  = getValue($xml, 'age');
$types = getValue($xml, 'type');

$guests = [];

if (is_array($names)) {
    foreach ($names as $i => $name) {

        $guests[] = [
            'name' => $name,
            'age'  => $ages[$i] ?? '',
            'type' => $types[$i] ?? ''
        ];
    }
}

$data['guests'] = $guests;



$dates  = getValue($xml, 'date');
$pax    = getValue($xml, 'pax');
$price  = getValue($xml, 'price');
$rate   = getValue($xml, 'rateplanid');
$break  = getValue($xml, 'isbreakfastincluded');

$nights = [];

if (is_array($dates)) {
    foreach ($dates as $i => $date) {
        $nights[$date] = [
            'isbreakfastincluded' => $break[$i] ?? '',
            'pax'                 => $pax[$i] ?? '',
            'price'               => $price[$i] ?? '',
            'rateplanid'          => $rate[$i] ?? ''
        ];
    }
}

$data['night'] = $nights;

$roomtypeid = getValue($xml, 'roomtypeid');
$dates      = getValue($xml, 'date');
$pax        = getValue($xml, 'pax');
$price      = getValue($xml, 'price');
$rate       = getValue($xml, 'rateplanid');
$break      = getValue($xml, 'isbreakfastincluded');

$rooms = [];

if (is_array($roomtypeid)) {

    foreach ($roomtypeid as $rIndex => $roomId) {

        $rooms[$roomId] = [];

        // har room ke 3 nights (XML ke hisab se)
        for ($i = $rIndex * 3; $i < ($rIndex * 3) + 3; $i++) {

            if (isset($dates[$i])) {
                $rooms[$roomId][$dates[$i]] = [
                    'isbreakfastincluded' => $break[$i] ?? '',
                    'pax'                 => $pax[$i] ?? '',
                    'price'               => $price[$i] ?? '',
                    'rateplanid'          => $rate[$i] ?? ''
                ];
            }
        }
    }
}

$data['rooms'] = $rooms;


$data['bill'] = [
    'OTAcommission' => getValue($xml, 'OTAcommission'),
    'OTAdue'        => getValue($xml, 'OTAdue'),
    'currency'      => getValue($xml, 'currency'),
    'due'           => getValue($xml, 'due'),
    'paid'          => getValue($xml, 'paid'),
    'paymenttype'   => getValue($xml, 'paymenttype'),
];


echo "<pre>";
print_r($data);
echo "</pre>";

?>
