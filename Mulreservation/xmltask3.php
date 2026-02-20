<?php

/* ======================
   Database Connection
====================== */

$host = "localhost";
$dbname = "multiplereservation";
$username = "root";
$password = "";

try {

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    /* ======================
       Load XML
    ====================== */

    $xmlFile = __DIR__ . '/reservation.xml';

    if (!file_exists($xmlFile)) {
        throw new Exception("File not found");
    }

    if (filesize($xmlFile) == 0) {
        throw new Exception("File is empty");
    }

    $xmlContent = file_get_contents($xmlFile);

    // Remove XML declaration safely
     $xmlContent = preg_replace('/<\?xml.*?\?>/', '', $xmlContent);

    // Now wrap
    $xmlContent = "<reservations>" . $xmlContent . "</reservations>";

$xml = simplexml_load_string($xmlContent);


    if (!$xml) {
        throw new Exception("XML Load Failed");
    }

    /* ======================
       Process Reservations
    ====================== */

    foreach ($xml->reservation as $reservation) {

        $reservation_id = (string)$reservation->id;

        // Duplicate Check
        $check = $pdo->prepare("SELECT id FROM reservations WHERE reservation_id = ?");
        $check->execute([$reservation_id]);

        if ($check->fetch()) {
            continue;
        }

        $status     = (string)$reservation->status;
        $check_in   = (string)$reservation->room->arrival_date;
        $check_out  = (string)$reservation->room->departure_date;
        $total      = (float)$reservation->totalprice;
        $currency   = (string)$reservation->currencycode;

        $created_at = date("Y-m-d H:i:s", strtotime((string)$reservation->booked_at));
        $updated_at = date("Y-m-d H:i:s", strtotime((string)$reservation->modified_at));

        $nights = (strtotime($check_out) - strtotime($check_in)) / (60*60*24);

        /* Insert Reservation */

        $stmt = $pdo->prepare("
            INSERT INTO reservations
            (ota_id, account_property_id, reservation_id, property_id, status,
             check_in, check_out, nights, currency, total_amount, created_at, updated_at)
            VALUES (1,1,?,?,?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $reservation_id,
            (string)$reservation->hotel_id,
            $status,
            $check_in,
            $check_out,
            $nights,
            $currency,
            $total,
            $created_at,
            $updated_at
        ]);

        $res_id = $pdo->lastInsertId();

        /* Insert Guest */

        $guest = $reservation->customer;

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

        /* Insert Room */

        $room = $reservation->room;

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
            (string)$room->price[0]['rate_id'],
            (string)$room->name,
            $adults,
            0,
            0,
            (float)$room->totalprice
        ]);

        /* Continue same pattern for daily prices, payments, fees, extras */
// for daily price
$room_id = $pdo->lastInsertId();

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

/// for insert payment
if (isset($reservation->reservation_extra_info->payer->payments->payment)) {

    $paymentStmt = $pdo->prepare("
        INSERT INTO reservation_payments
        (reservation_id, payment_source, amount, payment_notes, status)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($reservation->reservation_extra_info->payer->payments->payment as $payment) {

        $paymentStmt->execute([
            $res_id,
            (string)$payment['payment_type'],
            (float)$payment['amount'],
            (string)$payment['payout_type'],
            'paid'
        ]);
    }
}

//for insert fees
$feeStmt = $pdo->prepare("
    INSERT INTO reservation_fees
    (reservation_id, fee_name, amount)
    VALUES (?, ?, ?)
");

if (!empty($reservation->commissionamount)) {
    $feeStmt->execute([
        $res_id,
        "COMMISSION",
        (float)$reservation->commissionamount
    ]);
}

if (!empty($room->commissionamount)) {
    $feeStmt->execute([
        $res_id,
        "ROOM_COMMISSION",
        (float)$room->commissionamount
    ]);
}


//for insert extras
if (!empty($guest->remarks)) {

    $remarks = preg_replace('/\s+/', ' ', trim((string)$guest->remarks));

    if (preg_match('/Payment charge is EUR\s*([0-9.]+)/i', $remarks, $match)) {

        $extraStmt = $pdo->prepare("
            INSERT INTO reservation_extras
            (reservation_id, extra_name, amount)
            VALUES (?, ?, ?)
        ");

        $extraStmt->execute([
            $res_id,
            "Payment Charge",
            (float)$match[1]
        ]);
    }
}


//for insert taxes
$taxAmount = $total * 0.10; // example 10% tax

$taxStmt = $pdo->prepare("
    INSERT INTO reservation_taxes
    (reservation_id, tax_name, amount)
    VALUES (?, ?, ?)
");

$taxStmt->execute([
    $res_id,
    "VAT 10%",
    $taxAmount
]);




///

    }

    echo "All Reservations Processed Successfully ✅";

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();
}

?>
