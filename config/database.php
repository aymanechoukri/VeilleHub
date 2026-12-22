<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=veille_hub;charset=utf8mb4', 'root', 'Chokri123', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOexception $err) {
    die("Erreur de connexion à la base de données.". $err->getMessage());
}