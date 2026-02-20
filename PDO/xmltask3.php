<?php

/* ======================
   Database Connection
====================== */

$host = "localhost";
$dbname = "testreservationdb";   
$username = "root";
$password = "";

$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



/* ======================
   Load XML
====================== */

$xmlFile = __DIR__ . '/reservation.xml';

if (!file_exists($xmlFile)) {
    die("File not found");
}

if (filesize($xmlFile) == 0) {
    die("File is empty");
}

$xml = simplexml_load_file($xmlFile);

if (!$xml) {
    die("XML Load Failed");
}


// echo file_exists('reservation.xml') ? "File Found" : "File Not Found";
// exit;
// echo filesize('reservation.xml');
// exit;


// if (!$xml) {
//     die("XML Load Failed");
// }



/* ======================
   Extract Reservation Data
====================== */

$reservation_id = (string)$xml->id;
$status         = (string)$xml->status;

$check_in  = (string)$xml->room->arrival_date;
$check_out = (string)$xml->room->departure_date;

if (empty($check_in) || empty($check_out)) {
    die("Check-in or Check-out missing in XML");
}

$total_amount = (float)$xml->totalprice;
$currency     = (string)$xml->currencycode;

$created_at = date("Y-m-d H:i:s", strtotime((string)$xml->booked_at));
$updated_at = date("Y-m-d H:i:s", strtotime((string)$xml->modified_at));

$nights = (strtotime($check_out) - strtotime($check_in)) / (60*60*24);


/* ======================
   Check Duplicate
====================== */

$check = $pdo->prepare("SELECT id FROM reservations WHERE reservation_id = ?");
$check->execute([$reservation_id]);

if ($check->fetch()) {
    die("Reservation already exists.");
}


/* ======================
   Insert Reservation
====================== */

$stmt = $pdo->prepare("
INSERT INTO reservations
(ota_id, account_property_id, reservation_id, property_id, status,
 check_in, check_out, nights, currency, total_amount, created_at, updated_at)
VALUES
(1, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $reservation_id,
    (string)$xml->hotel_id,
    $status,
    $check_in,
    $check_out,
    $nights,
    $currency,
    $total_amount,
    $created_at,
    $updated_at
]);

$res_id = $pdo->lastInsertId();


/* ======================
   Insert Guest
====================== */

$guest = $xml->customer;

$guestStmt = $pdo->prepare("
INSERT INTO reservation_guests
(reservation_id, first_name, last_name, email, phone, address_raw, city, country, zip)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$guestStmt->execute([
    $res_id,
    (string)$guest->first_name,
    (string)$guest->last_name,
    (string)$guest->email,
    (string)$guest->telephone,
    (string)$guest->address,
    (string)$guest->city,
    (string)$guest->countrycode,
    (string)$guest->zip
]);


/* ======================
   Insert Room
====================== */

$room = $xml->room;

$roomStmt = $pdo->prepare("
INSERT INTO reservation_rooms
(reservation_id, external_room_id, external_rate_id, external_room_type,
 adults, childrens, infants, room_total)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$adults = (int)$room->guest_counts->guest_count['count'];

$roomStmt->execute([
    $res_id,
    (string)$room->id,
    (string)$room->price[0]['rate_id'],  // ⚠ First price ka rate_id
    (string)$room->name,
    $adults,
    0,
    0,
    (float)$room->totalprice
]);

$room_id = $pdo->lastInsertId();

/* ======================
   Insert Payments
====================== */

if (isset($xml->reservation_extra_info->payer->payments->payment)) {

    $paymentStmt = $pdo->prepare("
    INSERT INTO reservation_payments
    (reservation_id, payment_source, amount, payment_notes, status)
    VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($xml->reservation_extra_info->payer->payments->payment as $payment) {

        $paymentStmt->execute([
            $res_id,
            (string)$payment['payment_type'],   // payment source
            (float)$payment['amount'],
            (string)$payment['payout_type'],    // notes
            'paid'
        ]);
    }
}


/* ======================
   Insert Daily Prices
====================== */

$priceStmt = $pdo->prepare("
INSERT INTO reservation_daily_prices
(reservation_room_id, day, price)
VALUES (?, ?, ?)
");

foreach ($room->price as $price) {

    $priceStmt->execute([
        $room_id,
        (string)$price['date'],
        (float)$price
    ]);
}


///Insert reservation-fees
/*
ye commission amount me hi aa raha hai

*/
$feeStmt = $pdo->prepare("
INSERT INTO reservation_fees
(reservation_id, fee_name, amount)
VALUES (?, ?, ?)
");

/* Reservation level commission */
if (!empty($xml->commissionamount)) {

    $feeStmt->execute([
        $res_id,
        "COMMISSION",
        (float)$xml->commissionamount
    ]);
}

/* Room level commission */
if (!empty($xml->room->commissionamount)) {

    $feeStmt->execute([
        $res_id,
        "ROOM_COMMISSION",
        (float)$xml->room->commissionamount
    ]);
}


///reservation_extra
/*
<remarks>
** THIS RESERVATION HAS BEEN PRE-PAID **
BOOKING NOTE : Payment charge is EUR 3.03381
</remarks>

Yaha se agar tum chaaho to “Payment Charge” extract karke extra bana sakte ho.
*/
/* ======================
   Insert Extras From Remarks
====================== */
$extraStmt = $pdo->prepare("
INSERT INTO reservation_extras
(reservation_id, extra_name, amount)
VALUES (?, ?, ?)
");

if (!empty($xml->customer->remarks)) {

    $remarks = trim((string)$xml->customer->remarks);

    // Clean extra spaces
    $remarks = preg_replace('/\s+/', ' ', $remarks);

    if (preg_match('/Payment charge is EUR\s*([0-9.]+)/i', $remarks, $match)) {

        $amount = (float)$match[1];

        $extraStmt->execute([
            $res_id,
            "Payment Charge",
            $amount
        ]);

        echo "Extra Inserted Successfully";
    } else {
        echo "Payment Charge Not Found In Remarks";
    }
}




echo "Reservation Inserted Successfully ✅";

?>
