<?php
// database.php: conecta la app a MySQL con PDO
$host = "localhost";
$dbname = "control_notas";
$user = "root"; // usuario de MySQL en XAMPP
$pass = "";     // contraseña (normalmente vacío en XAMPP)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>