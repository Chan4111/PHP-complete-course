<?php
session_start();
require 'db.php';

/* Initialize variables safely */
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$reservations = [];

/* Check login */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

/* Build query */
$query = "
SELECT r.*, g.first_name, g.last_name, g.email
FROM reservations r
LEFT JOIN reservation_guests g ON r.id = g.reservation_id
WHERE 1
";

$params = [];

if (!empty($search)) {
    $query .= " AND (r.reservation_id LIKE ? 
                 OR g.first_name LIKE ? 
                 OR g.last_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($status)) {
    $query .= " AND r.status = ?";
    $params[] = $status;
}

$query .= " ORDER BY r.id DESC";

/* Execute query safely */
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:linear-gradient(135deg,#4e73df,#1cc88a);
    min-height:100vh;
}

/* Header */
.header{
    background:#ffffff;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.logout{
    text-decoration:none;
    background:#e74a3b;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    transition:0.3s;
}

.logout:hover{
    background:#c0392b;
}

/* Container */
.container{
    padding:30px;
}

/* Filters */
.filters{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    margin-bottom:25px;
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

input, select{
    padding:10px;
    border:1px solid #ddd;
    border-radius:6px;
    outline:none;
    min-width:200px;
}

button{
    padding:10px 18px;
    background:#4e73df;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.card{
    background:white;
    margin-bottom:18px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    overflow:hidden;
}

.card-header{
    padding:18px 20px;
    cursor:pointer;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f8f9fc;
}

.card-body{
    display:none;
    padding:20px;
    border-top:1px solid #eee;
}

.badge{
    padding:5px 10px;
    border-radius:20px;
    color:white;
    font-size:12px;
    font-weight:600;
}

.new{ background:#1cc88a; }
.cancelled{ background:#e74a3b; }

.card-body a{
    text-decoration:none;
    color:#4e73df;
    font-weight:600;
}
</style>

<script>
function toggleCard(id){
    var body = document.getElementById('body-'+id);
    body.style.display = body.style.display === "block" ? "none" : "block";
}
</script>
</head>

<body>

<div class="header">
    <div>Welcome, <?= htmlspecialchars($_SESSION['user'] ?? '') ?> 👋</div>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">

<form method="GET" class="filters">
    <input type="text" 
           name="search" 
           placeholder="Search reservation or guest"
           value="<?= htmlspecialchars($search ?? '') ?>">
    
    <select name="status">
        <option value="">All Status</option>
        <option value="new" <?= ($status=='new')?'selected':'' ?>>New</option>
        <option value="cancelled" <?= ($status=='cancelled')?'selected':'' ?>>Cancelled</option>
    </select>

    <button type="submit">Filter</button>
</form>

<?php if(!empty($reservations)): ?>
    <?php foreach($reservations as $res): ?>
    <div class="card">
        <div class="card-header" onclick="toggleCard(<?= (int)$res['id'] ?>)">
            <div>
                <strong><?= htmlspecialchars($res['reservation_id']) ?></strong> -
                <?= htmlspecialchars($res['first_name']) ?>
                <?= htmlspecialchars($res['last_name']) ?>
            </div>
            <div>
                <span class="badge <?= htmlspecialchars($res['status']) ?>">
                    <?= strtoupper(htmlspecialchars($res['status'])) ?>
                </span>
            </div>
        </div>

        <div class="card-body" id="body-<?= (int)$res['id'] ?>">
            <p><strong>Email:</strong> <?= htmlspecialchars($res['email']) ?></p>
            <p><strong>Check-in:</strong> <?= htmlspecialchars($res['check_in']) ?></p>
            <p><strong>Check-out:</strong> <?= htmlspecialchars($res['check_out']) ?></p>
            <p><strong>Total:</strong> <?= htmlspecialchars($res['currency']) ?> <?= htmlspecialchars($res['total_amount']) ?></p>
            <a href="detail.php?id=<?= (int)$res['id'] ?>">View Full Details →</a>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="color:white;">No reservations found.</p>
<?php endif; ?>

</div>

</body>
</html>
