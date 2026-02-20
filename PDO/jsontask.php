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
   Load JSON
====================== */

$jsonFile = __DIR__ . '/data.json';

if (!file_exists($jsonFile)) {
    die("JSON file not found");
}

$json = file_get_contents($jsonFile);
$data = json_decode($json, true);

if (!$data) {
    die("Invalid JSON");
}

$node = $data['node'];


/* ======================
   Extract Data
====================== */

$reservation_id = $node['id'];
$status = $node['status'];
$check_in  = $node['checkInDate'];
$check_out = $node['checkOutDate'];

$nights = (strtotime($check_out) - strtotime($check_in)) / (60*60*24);

$created_at = date("Y-m-d H:i:s", strtotime($node['creationDateTime']));
$updated_at = date("Y-m-d H:i:s", strtotime($node['lastUpdatedDateTime']));

$currency = "EUR";

/* Get payout amount dynamically */
$total_amount = 0;
foreach ($node['amounts']['summary'] as $summary) {
    if ($summary['type'] == "PAYOUT") {
        $total_amount = $summary['amount']['amount'];
    }
}


/* ======================
   Duplicate Check
====================== */

$check = $pdo->prepare("SELECT id FROM reservations WHERE reservation_id = ?");
$check->execute([$reservation_id]);

if ($check->fetch()) {
    die("Reservation already exists.");
}


/* ======================
   Start Transaction
====================== */

$pdo->beginTransaction();

try {

    /* ======================
       Insert Reservation
       OTA ID = 2 (JSON)
    ====================== */

    $stmt = $pdo->prepare("
    INSERT INTO reservations
    (ota_id, account_property_id, reservation_id, property_id, status,
     check_in, check_out, nights, currency, total_amount, created_at, updated_at)
    VALUES
    (2, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $reservation_id,
        null,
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

    $guest = $node['primaryGuest'];

    $phone = $guest['phoneNumbers'][0]['countryCode'] .
             $guest['phoneNumbers'][0]['areaCode'] .
             $guest['phoneNumbers'][0]['number'];

    $guestStmt = $pdo->prepare("
    INSERT INTO reservation_guests
    (reservation_id, first_name, last_name, email, phone)
    VALUES (?, ?, ?, ?, ?)
    ");

    $guestStmt->execute([
        $res_id,
        $guest['firstName'],
        $guest['lastName'],
        $guest['emailAddress'],
        $phone
    ]);


    /* ======================
       Insert Room
    ====================== */

    $roomStmt = $pdo->prepare("
    INSERT INTO reservation_rooms
    (reservation_id, external_room_id, external_rate_id,
     adults, childrens, room_total, json_raw)
    VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $roomStmt->execute([
        $res_id,
        $node['unitIds'][0]['id'],
        $node['rateIds'][0]['id'],
        $node['adultCount'],
        $node['childCount'],
        $total_amount,
        json_encode($node)
    ]);

    $room_id = $pdo->lastInsertId();


/* ======================
   Insert Daily Prices (Safe Version)
====================== */

if (
    isset($node['amounts']['nightlyPayments']['dailyAmounts']) &&
    is_array($node['amounts']['nightlyPayments']['dailyAmounts'])
) {

    $priceStmt = $pdo->prepare("
    INSERT INTO reservation_daily_prices
    (reservation_room_id, day, price)
    VALUES (?, ?, ?)
    ");

    foreach ($node['amounts']['nightlyPayments']['dailyAmounts'] as $daily) {

        if (isset($daily['type']) && $daily['type'] == "PAYOUT") {

            $priceStmt->execute([
                $room_id,
                $daily['date'],
                $daily['amount']['amount']
            ]);
        }
    }

} else {
    // fallback: if no nightly payments, skip safely
    // optional: log this
}


    /* ======================
       Insert Taxes
    ====================== */

    $taxStmt = $pdo->prepare("
    INSERT INTO reservation_taxes
    (reservation_id, tax_name, amount)
    VALUES (?, ?, ?)
    ");

    foreach ($node['amounts']['summary'] as $summary) {

        if ($summary['type'] == "TAX") {

            $taxStmt->execute([
                $res_id,
                "TAX",
                $summary['amount']['amount']
            ]);
        }
    }


    $pdo->commit();

    echo "JSON Reservation Inserted Successfully ✅";

} catch (Exception $e) {

    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}


///for reservation_taxes
$taxStmt = $pdo->prepare("
INSERT INTO reservation_taxes
(reservation_id, tax_name, amount)
VALUES (?, ?, ?)
");

if (isset($node['amounts']['summary'])) {

    foreach ($node['amounts']['summary'] as $summary) {

        if ($summary['type'] == "TAX") {

            $taxStmt->execute([
                $res_id,
                "TAX",
                $summary['amount']['amount']
            ]);
        }
    }
}


///for reservation_fees
$feeStmt = $pdo->prepare("
INSERT INTO reservation_fees
(reservation_id, fee_name, amount)
VALUES (?, ?, ?)
");

foreach ($node['amounts']['summary'] as $summary) {

    if ($summary['type'] == "DISCOUNT") {

        $feeStmt->execute([
            $res_id,
            "DISCOUNT",
            $summary['amount']['amount']
        ]);
    }
}

////for reservation_extra
/*
Discount ke liye reservation_extras use kr rahe hai
*/
$extraStmt = $pdo->prepare("
INSERT INTO reservation_extras
(reservation_id, extra_name, amount)
VALUES (?, ?, ?)
");

if (isset($node['amounts']['summary'])) {

    foreach ($node['amounts']['summary'] as $summary) {

        if ($summary['type'] == "DISCOUNT") {

            $extraStmt->execute([
                $res_id,
                "DISCOUNT",
                $summary['amount']['amount']
            ]);
        }
    }
}



?>
