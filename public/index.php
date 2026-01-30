<?php
require_once __DIR__ . '/../autoload.php';
use App\Controllers\AuthController;


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (AuthController::isLogged()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Cubic Market</title></head>
<body>
    <h1>🏪 Cubic Market</h1>
    <a href="login.php">🔐 Se connecter</a>
</body>
</html>

<a href="register.php">📝 S'inscrire</a>
