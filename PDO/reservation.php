<?php

$host = "localhost";
$dbname = "testreservationdb";
$username = "root";
$password = "";

$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/* ======================
   OTA Map
====================== */

$otaMap = [
    1 => "XML (Booking.com)",
    2 => "JSON (Expedia)"
];

/* ======================
   Filters
====================== */

$where = [];
$params = [];

if (!empty($_GET['status'])) {
    $where[] = "status = ?";
    $params[] = $_GET['status'];
}

if (!empty($_GET['ota_id'])) {
    $where[] = "ota_id = ?";
    $params[] = $_GET['ota_id'];
}

if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
    $where[] = "check_in BETWEEN ? AND ?";
    $params[] = $_GET['from_date'];
    $params[] = $_GET['to_date'];
}

$sql = "SELECT * FROM reservations";

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ======================
   Bulk Fetch Related Data
====================== */

$resIds = array_column($reservations, 'id');

$guestsGrouped = [];
$roomsGrouped = [];
$taxesGrouped = [];
$feesGrouped = [];
$extrasGrouped = [];

if (!empty($resIds)) {

    $placeholders = implode(',', array_fill(0, count($resIds), '?'));

    function fetchAndGroup($pdo, $table, $resIds, $placeholders) {
        $stmt = $pdo->prepare("SELECT * FROM $table WHERE reservation_id IN ($placeholders)");
        $stmt->execute($resIds);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach ($data as $row) {
            $grouped[$row['reservation_id']][] = $row;
        }
        return $grouped;
    }

    $guestsGrouped = fetchAndGroup($pdo, "reservation_guests", $resIds, $placeholders);
    $roomsGrouped = fetchAndGroup($pdo, "reservation_rooms", $resIds, $placeholders);
    $taxesGrouped = fetchAndGroup($pdo, "reservation_taxes", $resIds, $placeholders);
    $feesGrouped = fetchAndGroup($pdo, "reservation_fees", $resIds, $placeholders);
    $extrasGrouped = fetchAndGroup($pdo, "reservation_extras", $resIds, $placeholders);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservation List</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .container { width:90%; margin:20px auto; }
        .filter-box { background:white; padding:20px; border-radius:8px; margin-bottom:20px; }
        input, select { padding:8px; margin:5px; }
        button { padding:8px 15px; background:#007bff; color:white; border:none; border-radius:5px; }
        table { width:100%; border-collapse:collapse; background:white; }
        th, td { padding:10px; border:1px solid #ddd; text-align:center; }
        th { background:#007bff; color:white; }
        tr:hover { background:#f1f1f1; }
        .details { background:#f9f9f9; padding:15px; }
    </style>
</head>
<body>

<div class="container">

<h2>Reservation Filter</h2>

<div class="filter-box">
<form method="GET">

    Status:
    <select name="status">
        <option value="">All</option>
        <option value="BOOKED">BOOKED</option>
        <option value="NEW">NEW</option>
    </select>

    OTA:
    <select name="ota_id">
        <option value="">All</option>
        <option value="1">XML (Booking.com)</option>
        <option value="2">JSON (Expedia)</option>
    </select>

    Check-In From:
    <input type="date" name="from_date">

    To:
    <input type="date" name="to_date">

    <button type="submit">Filter</button>

</form>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Reservation ID</th>
    <th>Status</th>
    <th>OTA</th>
    <th>Check-In</th>
    <th>Check-Out</th>
    <th>Total</th>
</tr>

<?php foreach ($reservations as $res): ?>

<?php
$res_id = $res['id'];

$guests = $guestsGrouped[$res_id] ?? [];
$rooms = $roomsGrouped[$res_id] ?? [];
$taxes = $taxesGrouped[$res_id] ?? [];
$fees = $feesGrouped[$res_id] ?? [];
$extras = $extrasGrouped[$res_id] ?? [];
?>

<tr style="background:#e9f2ff;">
    <td><?= $res['id'] ?></td>
    <td><?= $res['reservation_id'] ?></td>
    <td><?= $res['status'] ?></td>
    <td><?= $otaMap[$res['ota_id']] ?? "Unknown" ?></td>
    <td><?= $res['check_in'] ?></td>
    <td><?= $res['check_out'] ?></td>
    <td><?= $res['total_amount'] ?> <?= $res['currency'] ?></td>
</tr>

<tr>
<td colspan="7">
<div class="details">

<b>Guest:</b><br>
<?php foreach ($guests as $g): ?>
    <?= $g['first_name'] ?> <?= $g['last_name'] ?> (<?= $g['email'] ?>)<br>
<?php endforeach; ?>

<br><b>Rooms:</b><br>
<?php foreach ($rooms as $room): ?>
    Room ID: <?= $room['external_room_id'] ?> |
    Adults: <?= $room['adults'] ?> |
    Total: <?= $room['room_total'] ?><br>
<?php endforeach; ?>

<br><b>Taxes:</b><br>
<?php foreach ($taxes as $tax): ?>
    <?= $tax['tax_name'] ?> → <?= $tax['amount'] ?><br>
<?php endforeach; ?>

<br><b>Fees:</b><br>
<?php foreach ($fees as $fee): ?>
    <?= $fee['fee_name'] ?> → <?= $fee['amount'] ?><br>
<?php endforeach; ?>

<br><b>Extras:</b><br>
<?php foreach ($extras as $extra): ?>
    <?= $extra['extra_name'] ?> → <?= $extra['amount'] ?><br>
<?php endforeach; ?>

</div>
</td>
</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>
