<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
require_once("../config/database.php");

// 🚨 Solo admin y profesor pueden agregar
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para agregar rúbricas.
          </div>";
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $criterio = $_POST['criterio'];
    $descripcion = $_POST['descripcion'];
    $clasificacion = $_POST['clasificacion'];

    $stmt = $pdo->prepare("INSERT INTO rubricas (criterio, descripcion, clasificacion) VALUES (?,?,?)");
    $stmt->execute([$criterio, $descripcion, $clasificacion]);

    header("Location: rubricas.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Rúbrica</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h3>➕ Agregar Rúbrica</h3>
  <form method="POST">
    <input type="text" name="criterio" class="form-control mb-2" placeholder="Criterio" required>
    <textarea name="descripcion" class="form-control mb-2" placeholder="Descripción"></textarea>
    <select name="clasificacion" class="form-select mb-2" required>
      <option value="">-- Clasificación --</option>
      <option value="Ciencias Naturales">Ciencias Naturales</option>
      <option value="Ciencias Sociales">Ciencias Sociales</option>
      <option value="Matemáticas">Matemáticas</option>
      <option value="Lengua Española">Lengua Española</option>
    </select>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="rubricas.php" class="btn btn-secondary">Cancelar</a>
  </form>
</body>
</html>
