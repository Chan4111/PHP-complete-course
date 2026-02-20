<?php

/* ======================
   Database Connection
====================== */

$host = "localhost";
$dbname = "booking_db";
$username = "root";
$password = "";

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


/* ======================
    XML Load
====================== */

$xml = file_get_contents('data1.xml');


/* ======================
   getValue Function
====================== */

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


/* ======================
   Extract Booking Data
====================== */

$firstname = getValue($xml, 'firstname');
$lastname  = getValue($xml, 'lastname');
$email     = getValue($xml, 'email');
$nationality = getValue($xml, 'nationality');
$tel       = getValue($xml, 'tel');
$arrivaltime = getValue($xml, 'arrivaltime');
$creationdatetime = getValue($xml, 'creationdatetime');


/* ======================
   Extract Guests
====================== */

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


/* ======================
    Insert Booking
====================== */

$sql = "INSERT INTO booking 
        (firstname, lastname, email, nationality, tel, arrivaltime, creationdatetime)
        VALUES 
        (:firstname, :lastname, :email, :nationality, :tel, :arrivaltime, :creationdatetime)";

$stmt = $pdo->prepare($sql);

// Pehle check karo booking exist karti hai ya nahi
$checkSql = "SELECT id FROM booking 
             WHERE email = :email 
             AND creationdatetime = :creationdatetime";

$checkStmt = $pdo->prepare($checkSql);
$checkStmt->execute([
    ':email' => $email,
    ':creationdatetime' => $creationdatetime
]);

$existing = $checkStmt->fetch();

if ($existing) {

    echo "Booking updated";
    exit;  // Yahi par stop ho jayega

} else {

    $stmt->execute([
        ':firstname' => $firstname,
        ':lastname'  => $lastname,
        ':email'     => $email,
        ':nationality' => $nationality,
        ':tel'       => $tel,
        ':arrivaltime' => $arrivaltime,
        ':creationdatetime' => $creationdatetime
    ]);

    $booking_id = $pdo->lastInsertId();
}




/* ======================
   Insert Guests
====================== */

$guestSql = "INSERT INTO guests (booking_id, name, age, type)
             VALUES (:booking_id, :name, :age, :type)
             ON DUPLICATE KEY UPDATE
             age = VALUES(age),
             type = VALUES(type)";

$guestStmt = $pdo->prepare($guestSql);

foreach ($guests as $guest) {

    $guestStmt->execute([
        ':booking_id' => $booking_id,
        ':name'       => $guest['name'],
        ':age'        => $guest['age'],
        ':type'       => $guest['type']
    ]);
}


/* ======================
   Extract Rooms & Nights
====================== */

$roomtypeid = getValue($xml, 'roomtypeid');
$dates      = getValue($xml, 'date');
$pax        = getValue($xml, 'pax');
$price      = getValue($xml, 'price');
$rate       = getValue($xml, 'rateplanid');
$break      = getValue($xml, 'isbreakfastincluded');


/* ======================
   Insert Rooms & Nights
====================== */

$roomSql = "INSERT INTO rooms (booking_id, roomtypeid)
            VALUES (:booking_id, :roomtypeid)";
$roomStmt = $pdo->prepare($roomSql);

$nightSql = "INSERT INTO nights 
            (room_id, date, isbreakfastincluded, pax, price, rateplanid)
            VALUES 
            (:room_id, :date, :breakfast, :pax, :price, :rateplanid)";
$nightStmt = $pdo->prepare($nightSql);

foreach ($roomtypeid as $rIndex => $roomIdValue) {

    // Insert Room
    $roomStmt->execute([
        ':booking_id' => $booking_id,
        ':roomtypeid' => $roomIdValue
    ]);

    $room_id = $pdo->lastInsertId();

    // Har room ke 3 nights (XML ke structure ke hisab se)
    for ($i = $rIndex * 3; $i < ($rIndex * 3) + 3; $i++) {

        if (isset($dates[$i])) {

            $nightStmt->execute([
                ':room_id'   => $room_id,
                ':date'      => $dates[$i],
                ':breakfast' => $break[$i],
                ':pax'       => $pax[$i],
                ':price'     => $price[$i],
                ':rateplanid'=> $rate[$i]
            ]);
        }
    }
}

echo "Booking, Guests, Rooms & Nights Inserted Successfully";

?>
