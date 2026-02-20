<?php
require 'db.php';
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "my_super_long_secret_key_for_jwt_1234567890";
$user = null;

if(isset($_COOKIE['token'])){
    try{
        $decoded = JWT::decode($_COOKIE['token'], new Key($secret_key, 'HS256'));
        $user = $decoded;
    }catch(Exception $e){
        header("Location: login.php");
        exit;
    }
}else{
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

if(!$data) die("Reservation Not Found");
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Reservation #<?= htmlspecialchars($data['reservation_id'] ?? '—') ?> | StayEasy Hotels</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        .gradient-bg { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.25); }
    </style>
</head>
<body class="gradient-bg min-h-screen text-gray-800 font-sans antialiased flex flex-col">

    <!-- Header (consistent with other pages) -->
    <header class="bg-white/95 backdrop-blur-sm shadow-lg sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <i class="fas fa-building text-blue-600 text-2xl"></i>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">StayEasy</h1>
            </div>

            <?php if (isset($isAdmin) && $isAdmin): ?>
                <a href="dashboard.php" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Back to Admin Dashboard
                </a>
            <?php else: ?>
                <a href="customer_dashboard.php" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Back to My Bookings
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-4xl mx-auto px-6 py-10 w-full">
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl overflow-hidden card-hover transition-all duration-300">

            <!-- Header Section -->
            <div class="bg-gradient-to-r from-blue-700 to-blue-900 px-8 py-6 text-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold">
                            Reservation #<?= htmlspecialchars($data['reservation_id'] ?? '—') ?>
                        </h1>
                        <p class="mt-1 text-blue-100 opacity-90">
                            <?= htmlspecialchars($data['first_name'] ?? '') ?> <?= htmlspecialchars($data['last_name'] ?? '') ?>
                        </p>
                    </div>
                    <?php
                    $status = strtolower($data['status'] ?? 'new');
                    $statusBadge = match($status) {
                        'confirmed' => 'bg-green-600',
                        'pending'   => 'bg-yellow-600',
                        'cancelled' => 'bg-red-600',
                        'new'       => 'bg-blue-500',
                        default     => 'bg-gray-600',
                    };
                    ?>
                    <span class="inline-flex px-5 py-2 rounded-full text-sm font-semibold bg-white/20 backdrop-blur-sm <?= $statusBadge ?> text-white border border-white/30">
                        <?= strtoupper($status) ?>
                    </span>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="p-8 md:p-10">
                <div class="grid md:grid-cols-2 gap-10">

                    <!-- Guest Information -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-5 flex items-center gap-3">
                            <i class="fas fa-user-circle text-blue-600 text-2xl"></i>
                            Guest Information
                        </h3>
                        <div class="space-y-4 text-gray-700">
                            <div class="flex justify-between border-b border-gray-100 pb-3">
                                <span class="font-medium text-gray-600">Full Name</span>
                                <span class="font-semibold">
                                    <?= htmlspecialchars(trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''))) ?: '—' ?>
                                </span>
                            </div>
                            <div class="flex justify-between border-b border-gray-100 pb-3">
                                <span class="font-medium text-gray-600">Email</span>
                                <span class="font-semibold"><?= htmlspecialchars($data['email'] ?? '—') ?></span>
                            </div>
                            <div class="flex justify-between border-b border-gray-100 pb-3">
                                <span class="font-medium text-gray-600">Phone</span>
                                <span class="font-semibold"><?= htmlspecialchars($data['phone'] ?? '—') ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Stay Information -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-5 flex items-center gap-3">
                            <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
                            Stay Details
                        </h3>
                        <div class="space-y-4 text-gray-700">
                            <div class="flex justify-between border-b border-gray-100 pb-3">
                                <span class="font-medium text-gray-600">Check-in</span>
                                <span class="font-semibold"><?= htmlspecialchars($data['check_in'] ?? '—') ?></span>
                            </div>
                            <div class="flex justify-between border-b border-gray-100 pb-3">
                                <span class="font-medium text-gray-600">Check-out</span>
                                <span class="font-semibold"><?= htmlspecialchars($data['check_out'] ?? '—') ?></span>
                            </div>
                            <div class="flex justify-between border-b border-gray-100 pb-3">
                                <span class="font-medium text-gray-600">Room Type</span>
                                <span class="font-semibold"><?= htmlspecialchars($data['external_room_type'] ?? '—') ?></span>
                            </div>
                            <div class="flex justify-between border-b border-gray-100 pb-3">
                                <span class="font-medium text-gray-600">Adults</span>
                                <span class="font-semibold"><?= htmlspecialchars($data['adults'] ?? '—') ?></span>
                            </div>
                            <div class="flex justify-between pt-2">
                                <span class="font-medium text-gray-600 text-lg">Total Amount</span>
                                <span class="text-xl font-bold text-blue-700">
                                    <?= htmlspecialchars($data['currency'] ?? '₹') ?>
                                    <?= number_format($data['total_amount'] ?? 0, 2) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Action Buttons -->
                <div class="mt-10 pt-8 border-t border-gray-200 flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="<?= isset($isAdmin) && $isAdmin ? 'dashboard.php' : 'customer_dashboard.php' ?>"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
                        <i class="fas fa-arrow-left"></i>
                        Back to Dashboard
                    </a>
                    <?php if (isset($isAdmin) && $isAdmin): ?>
                        <a href="#" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition shadow-md">
                            <i class="fas fa-edit"></i>
                            Edit Reservation
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-auto py-6 text-center text-blue-100 text-sm">
        © <?= date("Y") ?> StayEasy Hotels • Reservation Details • Secured with JWT.Chandan Thakur
    </footer>

</body>
</html>