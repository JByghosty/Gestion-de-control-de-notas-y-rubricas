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
            ⛔ No tienes permisos para agregar estudiantes.
          </div>";
    exit();
}

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $matricula = $_POST['matricula'];
    $carrera = $_POST['carrera'];

    $stmt = $pdo->prepare("INSERT INTO estudiantes (nombre, apellido, matricula, carrera) VALUES (?,?,?,?)");
    $stmt->execute([$nombre, $apellido, $matricula, $carrera]);

    header("Location: estudiantes.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Estudiante</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

  <h3>➕ Agregar Estudiante</h3>

  <form method="POST">
    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
    <input type="text" name="apellido" class="form-control mb-2" placeholder="Apellido" required>
    <input type="text" name="matricula" class="form-control mb-2" placeholder="Matrícula" required>
    <input type="text" name="carrera" class="form-control mb-2" placeholder="Carrera" required>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="estudiantes.php" class="btn btn-warning text-dark">🔙 Volver</a>
  </form>

</body>
</html>
