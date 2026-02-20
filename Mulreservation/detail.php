<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
SELECT r.*, g.*, rm.*
FROM reservations r
LEFT JOIN reservation_guests g ON r.id = g.reservation_id
LEFT JOIN reservation_rooms rm ON r.id = rm.reservation_id
WHERE r.id = ?
");

$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$data){
    die("Reservation Not Found");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reservation Detail</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    padding:20px;
}
.box{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 8px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<div class="box">
    <h2>Reservation #<?= $data['reservation_id'] ?></h2>

    <h3>Guest Info</h3>
    <p>Name: <?= $data['first_name'] ?> <?= $data['last_name'] ?></p>
    <p>Email: <?= $data['email'] ?></p>
    <p>Phone: <?= $data['phone'] ?></p>

    <h3>Stay Info</h3>
    <p>Check-in: <?= $data['check_in'] ?></p>
    <p>Check-out: <?= $data['check_out'] ?></p>
    <p>Total Amount: <?= $data['currency'] ?> <?= $data['total_amount'] ?></p>

    <h3>Room Info</h3>
    <p>Room Type: <?= $data['external_room_type'] ?></p>
    <p>Adults: <?= $data['adults'] ?></p>

    <br>
    <a href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
