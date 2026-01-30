<?php
namespace App\Controllers;

use PDO; 
use App\Models\User;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AuthController {
    public static function login(): void {
        if ($_POST && isset($_POST['email'], $_POST['password'])) {
            try {
                require_once __DIR__ . '/../config/config.php';
                $pdo = getPDO();
                
                // Validation simple
                $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
                $password = trim($_POST['password']);
                if (!$email || $password === '') {
                    $error = "❌ Veuillez fournir un email valide et un mot de passe";
                } else {
                    $user = User::findByEmail($pdo, $email);
                
                    if ($user && $user->verifyPassword($password)) {
                        $_SESSION['user_id'] = $user->getId();
                        $_SESSION['pseudo'] = $user->getPseudo();
                        $_SESSION['role'] = $user->getRole();
                        
                        header('Location: dashboard.php');
                        exit;
                    } else {
                        $error = "❌ Identifiants incorrects";
                    }
                }
            } catch (Exception $e) {
                $error = "❌ Erreur serveur";
            }
        }
        include __DIR__ . '/../../views/login.php';
    }
    
    public static function isLogged(): bool {
        return isset($_SESSION['user_id']);
    }
    
    public static function isAdmin(): bool {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'ROLE_ADMIN';
    }

    public static function register(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if ($_POST && isset($_POST['pseudo'], $_POST['email'], $_POST['password'])) {
        try {
            require_once __DIR__ . '/../config/config.php';
            $pdo = getPDO();

            // Validation simple
            $pseudo = trim($_POST['pseudo']);
            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
            $password = trim($_POST['password']);

            if ($pseudo === '' || !$email || strlen($password) < 6) {
                $error = "❌ Pseudo requis, email valide et mot de passe >= 6 caractères";
            } else {
                // vérifier si l'email existe déjà
                if (User::findByEmail($pdo, $email)) {
                    $error = "❌ Email déjà utilisé";
                } else {
                    $user = new \App\Models\User($pseudo, $email, $password);
                    $stmt = $pdo->prepare("INSERT INTO users (pseudo, email, password, role) VALUES (?, ?, ?, ?)");
                    
                    if ($stmt->execute([$user->getPseudo(), $user->getEmail(), $user->getHashedPassword(), $user->getRole()])) {
                        $_SESSION['user_id'] = $pdo->lastInsertId();
                        $_SESSION['pseudo'] = $user->getPseudo();
                        $_SESSION['role'] = $user->getRole();
                        header('Location: dashboard.php');
                        exit;
                    }
                }
            }
        } catch (Exception $e) {
            $error = "❌ Erreur: " . $e->getMessage();
        }
    }
    include __DIR__ . '/../../views/register.php';
}

}

