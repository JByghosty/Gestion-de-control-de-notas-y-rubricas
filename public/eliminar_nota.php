<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// 🚨 Solo admin y profesor pueden eliminar
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para eliminar notas.
          </div>";
    exit();
}

require_once("../config/database.php");

if(!isset($_GET['id'])){
    header("Location: notas.php");
    exit();
}
$id = $_GET['id'];

// Eliminar
$stmt = $pdo->prepare("DELETE FROM notas WHERE id = ?");
$stmt->execute([$id]);

header("Location: notas.php");
exit();
?>
