<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

require_once("../config/database.php");

// 🚨 Bloquear estudiantes
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para eliminar registros.
          </div>";
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: estudiantes.php");
    exit();
}
$id = $_GET['id'];

// Eliminar
$stmt = $pdo->prepare("DELETE FROM estudiantes WHERE id = ?");
$stmt->execute([$id]);

header("Location: estudiantes.php");
exit();
?>
