<?php
$host = '';
$db_name = '';
$username = '';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;", $username, $password, $options);
    
} catch (PDOException $e) {
    die("Erreur de connection:" . $e->getMessage());
}
