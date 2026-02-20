<?php
require 'db.php';

if(isset($_COOKIE['token'])){
    // Delete token from DB
    $stmt = $pdo->prepare("UPDATE users SET jwt_token = NULL WHERE jwt_token = ?");
    $stmt->execute([$_COOKIE['token']]);

    // Delete cookie
    setcookie("token", "", time() - 3600, "/", "", false, true);
}

header("Location: login.php");
exit;
?>