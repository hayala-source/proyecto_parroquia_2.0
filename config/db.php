<?php
$host = 'localhost';
$dbname = 'proyect_parroquia';
$username = 'admin_deus';
$password = 'DeusCaritas2013';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
