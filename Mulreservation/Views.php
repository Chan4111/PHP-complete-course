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
} catch (Exception $e) {
    die("Database Connection Failed");
}


/* ======================
   Fetch All Reservations
====================== */

$stmt = $pdo->query("SELECT * FROM reservations ORDER BY id DESC");
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$finalData = [];

foreach ($reservations as $reservation) {

    $res_id = $reservation['id'];

    $data = [
        "reservation" => $reservation,
        "guest" => [],
        "rooms" => [],
        "taxes" => [],
        "fees" => [],
        "extras" => []
    ];

    /* ======================
       Guests
    ====================== */

    $stmt = $pdo->prepare("SELECT * FROM reservation_guests WHERE reservation_id = ?");
    $stmt->execute([$res_id]);
    $data['guest'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


    /* ======================
       Rooms
    ====================== */

    $stmt = $pdo->prepare("SELECT id, reservation_id, external_room_id, external_rate_id, adults, childrens, room_total 
    FROM reservation_rooms 
    WHERE reservation_id = ?");
    $stmt->execute([$res_id]);
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

   foreach ($rooms as &$room) {

    unset($room['json_raw']);
    unset($room['insert_time']);

    $priceStmt = $pdo->prepare("
        SELECT day, price 
        FROM reservation_daily_prices 
        WHERE reservation_room_id = ?
    ");
    $priceStmt->execute([$room['id']]);

    $room['daily_prices'] = $priceStmt->fetchAll(PDO::FETCH_ASSOC);
}


    $data['rooms'] = $rooms;


    /* ======================
       Taxes
    ====================== */

    $stmt = $pdo->prepare("SELECT * FROM reservation_taxes WHERE reservation_id = ?");
    $stmt->execute([$res_id]);
    $data['taxes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


    /* ======================
       Fees
    ====================== */

    $stmt = $pdo->prepare("SELECT * FROM reservation_fees WHERE reservation_id = ?");
    $stmt->execute([$res_id]);
    $data['fees'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


    /* ======================
       Extras
    ====================== */

    $stmt = $pdo->prepare("SELECT * FROM reservation_extras WHERE reservation_id = ?");
    $stmt->execute([$res_id]);
    $data['extras'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


    $finalData[] = $data;
}


/* ======================
   Output JSON
====================== */

header('Content-Type: application/json');
echo json_encode($finalData, JSON_PRETTY_PRINT);
// echo "<pre>";
// print_r($finalData);
// echo "</pre>";
exit;

?>
