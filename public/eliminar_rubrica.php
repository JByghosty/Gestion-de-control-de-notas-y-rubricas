<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
require_once("../config/database.php");

// 🚨 Solo admin y profesor
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para eliminar rúbricas.
          </div>";
    exit();
}

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: rubricas.php");
    exit();
}

$id = (int)$_GET['id'];

// Eliminar
$stmt = $pdo->prepare("DELETE FROM rubricas WHERE id=?");
$stmt->execute([$id]);

header("Location: rubricas.php");
exit();
?>
