<?php
require_once __DIR__ . '/../autoload.php';

use App\Models\User;
use App\Models\Admin;

try {
    require_once __DIR__ . '/../src/config/config.php';
    $pdo = getPDO();
    
    // Test User
    $user = User::findByEmail($pdo, 'admin@test.com');
    if ($user && $user->verifyPassword('password')) {
        echo "SUCCÈS ! Classe User OK !<br>";
        echo "Pseudo: " . htmlspecialchars($user->getPseudo()) . "<br>";
        echo "Rôle: " . htmlspecialchars($user->getRole()) . "<br>";
        echo "Est Admin: " . ($user->isAdmin() ? '✅ OUI' : '❌ NON') . "<br><br>";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
