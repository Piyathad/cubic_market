<?php
namespace App\Models;

class Admin extends User {
    public function __construct(string $pseudo, string $email, string $password) {
        parent::__construct($pseudo, $email, $password, 'ROLE_ADMIN');
    }
    
    
    public function canManageProducts(): bool {
        return $this->getRole() === 'ROLE_ADMIN';
    }
       
    public function isAdmin(): bool {
        return $this->role === 'ROLE_ADMIN';
    }

}
