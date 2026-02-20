<?php
session_start();
require 'db.php';
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "my_super_long_secret_key_for_jwt_1234567890";
$jwt_user = null;

/* Check JWT token */
if(isset($_COOKIE['token'])){
    try{
        $decoded = JWT::decode($_COOKIE['token'], new Key($secret_key, 'HS256'));
        $jwt_user = $decoded;

        // Verify admin token from DB (optional)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id=? AND jwt_token=?");
        $stmt->execute([$decoded->user_id, $_COOKIE['token']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$user || $decoded->role != 'admin'){
            throw new Exception("Unauthorized");
        }

    } catch(Exception $e){
        header("Location: login.php");
        exit;
    }
}else{
    header("Location: login.php");
    exit;
}

/* Fetch reservations */
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$query = "SELECT r.*, g.first_name, g.last_name, g.email
          FROM reservations r
          LEFT JOIN reservation_guests g ON r.id=g.reservation_id
          WHERE 1";
$params = [];

if($search){
    $query .= " AND (r.reservation_id LIKE ? OR g.first_name LIKE ? OR g.last_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if($status){
    $query .= " AND r.status=?";
    $params[] = $status;
}

$query .= " ORDER BY r.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Dashboard | StayEasy Hotels</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        .gradient-bg { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.25); }
        .badge-new       { @apply bg-green-100 text-green-800 border-green-200; }
        .badge-cancelled { @apply bg-red-100 text-red-800 border-red-200; }
        .badge-pending   { @apply bg-yellow-100 text-yellow-800 border-yellow-200; }
        .badge-confirmed { @apply bg-blue-100 text-blue-800 border-blue-200; }
    </style>
</head>
<body class="gradient-bg min-h-screen text-gray-800 font-sans antialiased">

    <!-- Header -->
    <header class="bg-white/95 backdrop-blur-sm shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <i class="fas fa-user-shield text-blue-600 text-2xl"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
                </div>
                <div class="text-sm text-gray-600 space-y-0.5">
                    <div>Welcome, <strong><?= htmlspecialchars($user['username'] ?? 'Admin') ?></strong></div>
                    <div>Role: <span class="font-medium text-blue-700">Administrator</span></div>
                    <div>Session issued: <?= date('d M Y • H:i:s', $jwt_user->iat ?? time()) ?></div>
                    <div>Expires: <?= date('d M Y • H:i:s', $jwt_user->exp ?? (time()+3600)) ?></div>
                </div>
            </div>

            <a href="logout.php"
               class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-lg font-medium transition shadow-md hover:shadow-lg flex items-center gap-2 whitespace-nowrap">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-10">
        <!-- Filters -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl p-6 mb-10 card-hover transition-all duration-300">
            <form method="GET" class="flex flex-col sm:flex-row flex-wrap gap-4">
                <div class="flex-1 min-w-[240px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" placeholder="Reservation ID or guest name..."
                               value="<?= htmlspecialchars($search ?? '') ?>"
                               class="pl-11 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"/>
                    </div>
                </div>

                <div class="w-full sm:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                        <option value="">All Statuses</option>
                        <option value="new"      <?= ($status ?? '') === 'new'      ? 'selected' : '' ?>>New</option>
                        <option value="confirmed"<?= ($status ?? '') === 'confirmed'? 'selected' : '' ?>>Confirmed</option>
                        <option value="pending"  <?= ($status ?? '') === 'pending'  ? 'selected' : '' ?>>Pending</option>
                        <option value="cancelled"<?= ($status ?? '') === 'cancelled'? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>

                <div class="self-end">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Reservations List -->
        <div class="space-y-6">
            <?php if (!empty($reservations)): ?>
                <?php foreach ($reservations as $res):
                    $statusLower = strtolower($res['status'] ?? 'new');
                    $badgeClass  = match($statusLower) {
                        'new'       => 'badge-new',
                        'confirmed' => 'badge-confirmed',
                        'pending'   => 'badge-pending',
                        'cancelled' => 'badge-cancelled',
                        default     => 'bg-gray-100 text-gray-800 border-gray-200',
                    };
                ?>
                    <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden card-hover transition-all duration-300">
                        <!-- Card Header (click to toggle) -->
                        <div class="px-6 py-5 flex items-center justify-between cursor-pointer bg-gradient-to-r from-gray-50 to-white hover:from-blue-50 transition-colors"
                             onclick="document.getElementById('body-<?= (int)$res['id'] ?>').classList.toggle('hidden')">
                            <div class="flex items-center gap-4">
                                <div class="text-lg font-semibold text-gray-900">
                                    <?= htmlspecialchars($res['reservation_id']) ?>
                                </div>
                                <div class="text-gray-600">
                                    <?= htmlspecialchars(trim($res['first_name'] . ' ' . $res['last_name'])) ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="inline-flex px-4 py-1.5 rounded-full text-sm font-semibold border <?= $badgeClass ?>">
                                    <?= strtoupper(htmlspecialchars($res['status'] ?? 'NEW')) ?>
                                </span>
                                <i class="fas fa-chevron-down text-gray-400 transition-transform duration-200"></i>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div id="body-<?= (int)$res['id'] ?>" class="hidden px-6 py-5 border-t border-gray-100">
                            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                                <div>
                                    <span class="text-sm text-gray-500 block">Email</span>
                                    <span class="font-medium"><?= htmlspecialchars($res['email'] ?? '—') ?></span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500 block">Check-in</span>
                                    <span class="font-medium"><?= htmlspecialchars($res['check_in'] ?? '—') ?></span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500 block">Check-out</span>
                                    <span class="font-medium"><?= htmlspecialchars($res['check_out'] ?? '—') ?></span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500 block">Total Amount</span>
                                    <span class="font-bold text-blue-700">
                                        <?= htmlspecialchars($res['currency'] ?? '₹') ?> <?= number_format($res['total_amount'] ?? 0, 2) ?>
                                    </span>
                                </div>
                            </div>

                            <a href="detail.php?id=<?= (int)$res['id'] ?>"
                               class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold transition">
                                View Full Details
                                <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl p-12 text-center">
                    <i class="fas fa-calendar-times text-7xl text-gray-300 mb-6"></i>
                    <h3 class="text-2xl font-bold text-gray-700 mb-3">No Reservations Found</h3>
                    <p class="text-gray-500 mb-6">Try adjusting your search or filter criteria.</p>
                    <a href="?search=&status=" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                        Clear Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="mt-16 py-6 text-center text-blue-100 text-sm">
        © <?= date("Y") ?> StayEasy Hotels • Admin Panel • Secured with JWT.
    </footer>

</body>
</html>