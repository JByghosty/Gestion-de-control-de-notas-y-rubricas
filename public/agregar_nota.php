<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// 🚨 Solo admin y profesor pueden acceder
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para agregar notas.
          </div>";
    exit();
}

require_once("../config/database.php");

// Obtener estudiantes
$estudiantes = $pdo->query("SELECT id, nombre, apellido FROM estudiantes ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

// Obtener rúbricas
$rubricas = $pdo->query("SELECT id, criterio FROM rubricas ORDER BY criterio")->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $estudiante_id = $_POST['estudiante_id'];
    $rubrica_id = $_POST['rubrica_id'];
    $nota = $_POST['nota'];

    $stmt = $pdo->prepare("INSERT INTO notas (estudiante_id, rubrica_id, nota) VALUES (?, ?, ?)");
    $stmt->execute([$estudiante_id, $rubrica_id, $nota]);

    header("Location: notas.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Nota</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h3>➕ Agregar Nota</h3>
  <form method="POST">
    <label>Estudiante:</label>
    <select name="estudiante_id" class="form-select mb-2" required>
      <option value="">-- Seleccionar --</option>
      <?php foreach($estudiantes as $e): ?>
        <option value="<?= $e['id'] ?>"><?= $e['nombre']." ".$e['apellido'] ?></option>
      <?php endforeach; ?>
    </select>

    <label>Rúbrica:</label>
    <select name="rubrica_id" class="form-select mb-2" required>
      <option value="">-- Seleccionar --</option>
      <?php foreach($rubricas as $r): ?>
        <option value="<?= $r['id'] ?>"><?= $r['criterio'] ?></option>
      <?php endforeach; ?>
    </select>

    <label>Nota:</label>
    <input type="number" name="nota" step="0.01" class="form-control mb-2" required>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="notas.php" class="btn btn-secondary">Cancelar</a>
  </form>
</body>
</html>
