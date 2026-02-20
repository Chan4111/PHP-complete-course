<?php
session_start();
require 'db.php';
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secret_key = "my_super_long_secret_key_for_jwt_1234567890";
$error_admin = "";
$error_customer = "";

// 🔹 Admin Login
if (isset($_POST['admin_login'])) {
    $username = $_POST['username'] ?? '';
    $password = md5($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND password=? AND role='admin'");
    $stmt->execute([$username, $password]);

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $payload = [
            "user_id" => $user['id'],
            "username" => $user['username'],
            "role" => "admin",
            "iat" => time(),
            "exp" => time() + 3600
        ];

        $token = JWT::encode($payload, $secret_key, 'HS256');

        $update = $pdo->prepare("UPDATE users SET jwt_token=? WHERE id=?");
        $update->execute([$token, $user['id']]);

        setcookie("token", $token, time()+3600, "/", "", false, true);
        header("Location: dashboard.php");
        exit;
    } else {
        $error_admin = "Invalid Admin Credentials";
    }
}

// 🔹 Customer Login
if (isset($_POST['customer_login'])) {
    $reservation_id = $_POST['reservation_id'] ?? '';

    $stmt = $pdo->prepare("SELECT r.*, g.first_name, g.last_name, g.email 
                           FROM reservations r 
                           LEFT JOIN reservation_guests g ON r.id=g.reservation_id 
                           WHERE r.reservation_id=?");
    $stmt->execute([$reservation_id]);
    $reservation = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($reservation) {
    $payload = [
        "reservation_id" => $reservation_id,
        "role" => "customer",
        "iat" => time(),
        "exp" => time() + 3600
    ];

    $token = JWT::encode($payload, $secret_key, 'HS256');

    // Cookie set
    setcookie("token", $token, time()+3600, "/", "", false, true);
    $_SESSION['reservation'] = $reservation;

    // Insert login info in database
    $stmtLogin = $pdo->prepare("
        INSERT INTO customer_logins
        (reservation_id, token, role, ip_address, user_agent, issued_at, expires_at)
        VALUES (?, ?, 'customer', ?, ?, NOW(), ?)
    ");
    $stmtLogin->execute([
        $reservation_id,
        $token,
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT'],
        date("Y-m-d H:i:s", time()+3600)
    ]);

    header("Location: customer_dashboard.php");
    exit;
} else {
    $error_customer = "Invalid Reservation ID";
}
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign In | Hotel Reservation System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-6 font-sans antialiased">

    <div class="w-full max-w-5xl">
        <!-- Header / Branding -->
        <div class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-lg">
                <i class="fas fa-building mr-3 text-blue-300"></i>
                StayEasy Hotels
            </h1>
            <p class="mt-3 text-blue-100 text-lg">Secure Access • Powered by JWT</p>
        </div>

        <!-- Main Login Cards -->
        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">

            <!-- ── ADMIN CARD ─────────────────────────────────────── -->
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl overflow-hidden card-hover transition-all duration-300">
                <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-shield-alt text-blue-400"></i>
                        Admin Portal
                    </h2>
                </div>

                <div class="p-8">
                    <?php if ($error_admin): ?>
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg text-red-700 text-sm">
                            <?= htmlspecialchars($error_admin) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="username" required
                                       class="pl-11 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                       placeholder="admin_username"/>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="password" name="password" required
                                       class="pl-11 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                       placeholder="••••••••"/>
                            </div>
                        </div>

                        <button type="submit" name="admin_login"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-lg transition duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            Sign in as Administrator
                        </button>
                    </form>
                </div>
            </div>

            <!-- ── CUSTOMER CARD ─────────────────────────────────── -->
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl overflow-hidden card-hover transition-all duration-300">
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-key text-blue-200"></i>
                        Guest Access
                    </h2>
                </div>

                <div class="p-8">
                    <?php if ($error_customer): ?>
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg text-red-700 text-sm">
                            <?= htmlspecialchars($error_customer) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Reservation ID</label>
                            <div class="relative">
                                <i class="fas fa-ticket-alt absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="reservation_id" required
                                       class="pl-11 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition uppercase tracking-wider"
                                       placeholder="ABC123XYZ789" />
                            </div>
                            <p class="mt-2 text-xs text-gray-500">Check your booking confirmation email</p>
                        </div>

                        <button type="submit" name="customer_login"
                                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 rounded-lg transition duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            Access My Booking
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Footer note -->
        <p class="text-center text-blue-100 mt-10 text-sm">
            © <?= date("Y") ?> StayEasy Hotels • Secure authentication via JWT
        </p>
    </div>

</body>
</html>