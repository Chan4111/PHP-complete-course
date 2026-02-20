<?php
require 'db.php';
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "my_super_long_secret_key_for_jwt_1234567890";
$customer = null;

// 🔹 Verify JWT
if(isset($_COOKIE['token'])){
    try {
        $decoded = JWT::decode($_COOKIE['token'], new Key($secret_key, 'HS256'));
        if($decoded->role !== 'customer') throw new Exception("Unauthorized");
        $customer = $decoded;
    } catch(Exception $e) {
        header("Location: login.php");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}

// 🔹 Get reservations for logged-in customer
$reservation_id = $customer->reservation_id;
$stmt = $pdo->prepare("
SELECT r.*, g.*, rm.*
FROM reservations r
LEFT JOIN reservation_guests g ON r.id = g.reservation_id
LEFT JOIN reservation_rooms rm ON r.id = rm.reservation_id
WHERE r.reservation_id = ?
");
$stmt->execute([$reservation_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Get latest login info for this customer
$loginStmt = $pdo->prepare("
SELECT * FROM customer_logins 
WHERE reservation_id=?
ORDER BY issued_at DESC
LIMIT 1
");
$loginStmt->execute([$reservation_id]);
$lastLogin = $loginStmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>My Bookings | StayEasy Hotels</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        .gradient-bg { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.25); }
        .status-active  { @apply bg-green-100 text-green-800 border-green-200; }
        .status-pending { @apply bg-yellow-100 text-yellow-800 border-yellow-200; }
        .status-expired,
        .status-cancelled { @apply bg-red-100 text-red-800 border-red-200; }
        .status-confirmed { @apply bg-blue-100 text-blue-800 border-blue-200; }
    </style>
</head>
<body class="gradient-bg min-h-screen text-gray-800 font-sans antialiased">

    <!-- Header -->
    <header class="bg-white/95 backdrop-blur-sm shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <i class="fas fa-building text-blue-600 text-2xl"></i>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">StayEasy</h1>
            </div>
            <div class="flex items-center gap-6">
                <span class="text-gray-700 hidden md:inline">
                    Welcome, <strong><?= htmlspecialchars($customer->reservation_id ?? 'Guest') ?></strong>
                </span>
                <a href="logout.php"
                   class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg font-medium transition shadow-md hover:shadow-lg flex items-center gap-2">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-10">
        <div class="text-center md:text-left mb-10">
            <h2 class="text-3xl md:text-4xl font-bold text-white drop-shadow-md">
                My Reservations
            </h2>
            <p class="mt-2 text-blue-100 text-lg">
                Manage your bookings and view details securely
            </p>
        </div>

        <!-- Reservations Table / Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl overflow-hidden card-hover transition-all duration-300">
            <?php if (!empty($reservations)): ?>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left">
                        <thead class="bg-gradient-to-r from-blue-700 to-blue-900 text-white">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Reservation ID</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Guest</th>
                                <th class="px-6 py-4 font-semibold">Check-in</th>
                                <th class="px-6 py-4 font-semibold">Check-out</th>
                                <th class="px-6 py-4 font-semibold">Amount</th>
                                <th class="px-6 py-4 font-semibold text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($reservations as $res): 
                                $statusClass = match(strtolower($res['status'] ?? '')) {
                                    'confirmed' => 'status-confirmed',
                                    'pending'   => 'status-pending',
                                    'cancelled' => 'status-cancelled',
                                    'expired'   => 'status-expired',
                                    default     => 'status-active',
                                };
                            ?>
                            <tr class="hover:bg-blue-50 transition-colors duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <?= htmlspecialchars($res['reservation_id']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold border <?= $statusClass ?>">
                                        <?= strtoupper(htmlspecialchars($res['status'] ?? 'Unknown')) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <?= htmlspecialchars(trim($res['first_name'] . ' ' . $res['last_name'])) ?>
                                </td>
                                <td class="px-6 py-4"><?= htmlspecialchars($res['check_in']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($res['check_out']) ?></td>
                                <td class="px-6 py-4 font-medium">
                                    <?= htmlspecialchars($res['currency'] . ' ' . number_format($res['total_amount'], 2)) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="detail.php?id=<?= (int)$res['id'] ?>"
                                       class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium transition">
                                        View Details
                                        <i class="fas fa-arrow-right text-sm"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-12 text-center">
                    <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-semibold text-gray-600 mb-2">No Reservations Found</h3>
                    <p class="text-gray-500">You don't have any active or past bookings yet.</p>
                    <a href="..." class="mt-6 inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                        Make a New Reservation
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Last Login Info Card -->
        <?php if ($lastLogin): 
            $now = time();
            $exp = strtotime($lastLogin['expires_at'] ?? 'now');
            $isActive = $now <= $exp;
        ?>
            <div class="mt-8 bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl p-8 card-hover transition-all duration-300">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-3">
                    <i class="fas fa-shield-check text-blue-600"></i>
                    Security & Session Info
                </h3>
                <div class="grid md:grid-cols-3 gap-6 text-sm">
                    <div>
                        <span class="text-gray-500 block mb-1">Issued At</span>
                        <span class="font-medium"><?= htmlspecialchars($lastLogin['issued_at']) ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500 block mb-1">Expires At</span>
                        <span class="font-medium"><?= htmlspecialchars($lastLogin['expires_at']) ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500 block mb-1">Status</span>
                        <span class="<?= $isActive ? 'text-green-600 font-bold' : 'text-red-600 font-bold' ?>">
                            <?= $isActive ? 'Active' : 'Expired' ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </main>

    <!-- Optional footer -->
    <footer class="mt-16 py-6 text-center text-blue-100 text-sm">
        © <?= date("Y") ?> StayEasy Hotels • All rights reserved • Secured with JWT
    </footer>

</body>
</html>