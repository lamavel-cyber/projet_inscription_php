<?php
// Connexion à la base (réglages par défaut de XAMPP : utilisateur root, sans mot de passe)
$pdo = new PDO('mysql:host=localhost;dbname=inscription;charset=utf8mb4', 'root', 'aroaro!!', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
