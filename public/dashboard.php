<?php
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../src/config/config.php';

use App\Controllers\AuthController;


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!AuthController::isLogged()) {
    header('Location: login.php');
    exit;
}

use App\Models\User;
$pdo = getPDO();
$user = User::findById($pdo, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Cubic Market</title>
    <style>body{font-family:Arial; max-width:800px; margin:50px auto;}</style>
</head>
<body>
    <h1>🎉 Bienvenue <?= htmlspecialchars($_SESSION['pseudo']) ?> !</h1>
    
    <p><strong>Rôle :</strong> <?= htmlspecialchars($_SESSION['role']) ?></p>
    <?php if (AuthController::isAdmin()): ?>
        <p>🔥 <strong>ADMIN :</strong> Accès back-office → <a href="admin.php">Gestion produits</a></p>
    <?php endif; ?>
    
    <p><a href="logout.php">Déconnexion</a></p>
</body>
</html>
