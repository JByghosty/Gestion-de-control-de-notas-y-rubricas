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
            ⛔ No tienes permisos para editar estudiantes.
          </div>";
    exit();
}

// Validar ID
if (!isset($_GET['id'])) {
    header("Location: estudiantes.php");
    exit();
}
$id = $_GET['id'];

// Buscar estudiante
$stmt = $pdo->prepare("SELECT * FROM estudiantes WHERE id = ?");
$stmt->execute([$id]);
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$estudiante) {
    echo "Estudiante no encontrado.";
    exit();
}

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $matricula = $_POST['matricula'];
    $carrera = $_POST['carrera'];

    $stmt = $pdo->prepare("UPDATE estudiantes SET nombre=?, apellido=?, matricula=?, carrera=? WHERE id=?");
    $stmt->execute([$nombre, $apellido, $matricula, $carrera, $id]);

    header("Location: estudiantes.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Estudiante</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

  <h3>✏️ Editar Estudiante</h3>

  <form method="POST">
    <input type="text" name="nombre" class="form-control mb-2" value="<?= $estudiante['nombre'] ?>" required>
    <input type="text" name="apellido" class="form-control mb-2" value="<?= $estudiante['apellido'] ?>" required>
    <input type="text" name="matricula" class="form-control mb-2" value="<?= $estudiante['matricula'] ?>" required>
    <input type="text" name="carrera" class="form-control mb-2" value="<?= $estudiante['carrera'] ?>" required>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="estudiantes.php" class="btn btn-warning text-dark">🔙 Volver</a>
  </form>

</body>
</html>
