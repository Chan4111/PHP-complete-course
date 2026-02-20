<?php

$pdo = new PDO("mysql:host=localhost;dbname=testreservationdb;charset=utf8mb4","root","");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/* ======================
   JOIN TYPE FILTER
====================== */

$joinType = "LEFT JOIN";

if (!empty($_GET['join_type'])) {
    $allowed = ["LEFT JOIN", "INNER JOIN", "RIGHT JOIN", "FULL OUTER JOIN"];
    if (in_array($_GET['join_type'], $allowed)) {
        $joinType = $_GET['join_type'];
    }
}

/* ======================
   QUERY BUILDING
====================== */

if ($joinType == "FULL OUTER JOIN") {

    $sql = "
    SELECT * FROM (

        SELECT 
            r.id,
            r.reservation_id,
            r.status,
            r.check_in,
            r.check_out,
            r.total_amount,
            r.currency,

            GROUP_CONCAT(DISTINCT CONCAT(g.first_name,' ',g.last_name) SEPARATOR '<br>') AS guests,
            GROUP_CONCAT(DISTINCT rm.external_room_id SEPARATOR '<br>') AS rooms,
            GROUP_CONCAT(DISTINCT t.tax_name SEPARATOR '<br>') AS taxes,
            GROUP_CONCAT(DISTINCT f.fee_name SEPARATOR '<br>') AS fees,
            GROUP_CONCAT(DISTINCT e.extra_name SEPARATOR '<br>') AS extras

        FROM reservations r
        LEFT JOIN reservation_guests g ON r.id = g.reservation_id
        LEFT JOIN reservation_rooms rm ON r.id = rm.reservation_id
        LEFT JOIN reservation_taxes t ON r.id = t.reservation_id
        LEFT JOIN reservation_fees f ON r.id = f.reservation_id
        LEFT JOIN reservation_extras e ON r.id = e.reservation_id
        GROUP BY r.id

        UNION

        SELECT 
            r.id,
            r.reservation_id,
            r.status,
            r.check_in,
            r.check_out,
            r.total_amount,
            r.currency,

            GROUP_CONCAT(DISTINCT CONCAT(g.first_name,' ',g.last_name) SEPARATOR '<br>') AS guests,
            GROUP_CONCAT(DISTINCT rm.external_room_id SEPARATOR '<br>') AS rooms,
            GROUP_CONCAT(DISTINCT t.tax_name SEPARATOR '<br>') AS taxes,
            GROUP_CONCAT(DISTINCT f.fee_name SEPARATOR '<br>') AS fees,
            GROUP_CONCAT(DISTINCT e.extra_name SEPARATOR '<br>') AS extras

        FROM reservations r
        RIGHT JOIN reservation_guests g ON r.id = g.reservation_id
        RIGHT JOIN reservation_rooms rm ON r.id = rm.reservation_id
        RIGHT JOIN reservation_taxes t ON r.id = t.reservation_id
        RIGHT JOIN reservation_fees f ON r.id = f.reservation_id
        RIGHT JOIN reservation_extras e ON r.id = e.reservation_id
        GROUP BY r.id

    ) AS full_data
    ORDER BY id DESC
    ";

} else {

    $sql = "
    SELECT 
        r.id,
        r.reservation_id,
        r.status,
        r.check_in,
        r.check_out,
        r.total_amount,
        r.currency,

        GROUP_CONCAT(DISTINCT CONCAT(g.first_name,' ',g.last_name) SEPARATOR '<br>') AS guests,
        GROUP_CONCAT(DISTINCT rm.external_room_id SEPARATOR '<br>') AS rooms,
        GROUP_CONCAT(DISTINCT t.tax_name SEPARATOR '<br>') AS taxes,
        GROUP_CONCAT(DISTINCT f.fee_name SEPARATOR '<br>') AS fees,
        GROUP_CONCAT(DISTINCT e.extra_name SEPARATOR '<br>') AS extras

    FROM reservations r

    $joinType reservation_guests g ON r.id = g.reservation_id
    $joinType reservation_rooms rm ON r.id = rm.reservation_id
    $joinType reservation_taxes t ON r.id = t.reservation_id
    $joinType reservation_fees f ON r.id = f.reservation_id
    $joinType reservation_extras e ON r.id = e.reservation_id

    GROUP BY r.id
    ORDER BY r.id DESC
    ";
}

$stmt = $pdo->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html>
<head>
<title>Dynamic JOIN Filter</title>

<style>
body { font-family: Arial; background:#f4f6f9; padding:20px; }
.card {
    background:white;
    margin-bottom:12px;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
.header {
    padding:15px;
    background:#007bff;
    color:white;
    cursor:pointer;
    border-radius:8px 8px 0 0;
}
.content {
    display:none;
    padding:15px;
    background:#f9f9f9;
}
select, button {
    padding:8px;
    margin-bottom:15px;
}
</style>

<script>
function toggle(id){
    let x = document.getElementById(id);
    x.style.display = (x.style.display === "block") ? "none" : "block";
}
</script>

</head>
<body>

<h2>Dynamic JOIN + GROUP_CONCAT</h2>

<form method="GET">
    <label>Select JOIN Type:</label>
   <select name="join_type">
    <option value="LEFT JOIN" 
        <?= ($joinType == "LEFT JOIN") ? "selected" : "" ?>>
        LEFT JOIN
    </option>

    <option value="INNER JOIN" 
        <?= ($joinType == "INNER JOIN") ? "selected" : "" ?>>
        INNER JOIN
    </option>

    <option value="RIGHT JOIN" 
        <?= ($joinType == "RIGHT JOIN") ? "selected" : "" ?>>
        RIGHT JOIN
    </option>

    <option value="FULL OUTER JOIN" 
        <?= ($joinType == "FULL OUTER JOIN") ? "selected" : "" ?>>
        FULL OUTER JOIN
    </option>
</select>

    <button type="submit">Apply</button>
</form>

<?php foreach($data as $row): ?>

<div class="card">
    <div class="header" onclick="toggle('details<?= $row['id'] ?>')">
        Reservation: <?= $row['reservation_id'] ?> |
        Status: <?= $row['status'] ?> |
        Total: <?= $row['total_amount'] ?> <?= $row['currency'] ?>
    </div>

    <div class="content" id="details<?= $row['id'] ?>">
        <b>Check-In:</b> <?= $row['check_in'] ?><br>
        <b>Check-Out:</b> <?= $row['check_out'] ?><br><br>

        <b>Guests:</b><br>
        <?= $row['guests'] ?? 'N/A' ?><br><br>

        <b>Rooms:</b><br>
        <?= $row['rooms'] ?? 'N/A' ?><br><br>

        <b>Taxes:</b><br>
        <?= $row['taxes'] ?? 'N/A' ?><br><br>

        <b>Fees:</b><br>
        <?= $row['fees'] ?? 'N/A' ?><br><br>

        <b>Extras:</b><br>
        <?= $row['extras'] ?? 'N/A' ?>
    </div>
</div>

<?php endforeach; ?>

</body>
</html>
