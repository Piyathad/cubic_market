<?php
namespace App\Models;

use PDO;

class User {
    private ?int $id = null;
    private string $pseudo;
    private string $email;
    private string $password;
    private string $role;

    // Inscription
    public function __construct(string $pseudo, string $email, string $password, string $role = 'ROLE_USER') {
        $this->pseudo = $pseudo;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        $this->role = $role;
    }

   
    public static function fromDatabase(array $data): self {
        $user = new self($data['pseudo'], $data['email'], '', $data['role']);
        $user->password = $data['password'];
        $user->id = $data['id'];
        return $user;
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getPseudo(): string { return $this->pseudo; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }

    public static function findByEmail(PDO $pdo, string $email): ?self {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? self::fromDatabase($data) : null;
    }

    public static function findById(PDO $pdo, int $id): ?self {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? self::fromDatabase($data) : null;
    }

    public function verifyPassword(string $plain): bool {
        return password_verify($plain, $this->password);
    }
       
    public function isAdmin(): bool {
        return $this->role === 'ROLE_ADMIN';
    }

    // Retourne le hash (nom explicite pour limiter l'exposition)
        public function getHashedPassword(): string {
        return $this->password;
    }

}
