<?php
// Configuration simple pour débutant
// Définir les constantes de connexion à la BDD et fournir un helper getPDO()

define('DB_DSN', 'mysql:host=127.0.0.1;dbname=cubic_market;charset=utf8');
define('DB_USER', 'root');
define('DB_PASS', '');

function getPDO(): PDO {
    $pdo = new PDO(DB_DSN, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
