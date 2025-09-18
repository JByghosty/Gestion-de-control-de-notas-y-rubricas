<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
require_once("../config/database.php");

// 🔍 Filtro de búsqueda
$q = isset($_GET['q']) ? trim($_GET['q']) : "";

// Base query
$sql = "SELECT * FROM estudiantes WHERE 1=1";
$params = [];

// Filtro por nombre, apellido o matrícula
if($q != ""){
    $sql .= " AND (nombre LIKE ? OR apellido LIKE ? OR matricula LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estudiantes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>👨‍🎓 Lista de Estudiantes</h3>

<!-- Botón para volver al dashboard -->
<a href="dashboard.php" class="btn btn-warning text-dark mb-3">🔙 Volver</a>

<!-- Barra de búsqueda -->
<form method="GET" class="mb-3 d-flex">
  <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control me-2" placeholder="Buscar por nombre, apellido o matrícula...">
  <button type="submit" class="btn btn-primary">Buscar</button>
</form>

<!-- Botón de agregar solo visible para Admin y Profesor -->
<?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
  <a href="agregar_estudiante.php" class="btn btn-success mb-3">➕ Agregar Estudiante</a>
<?php endif; ?>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Matrícula</th>
      <th>Carrera</th>
      <?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
        <th>Acciones</th>
      <?php endif; ?>
    </tr>
  </thead>
  <tbody>
    <?php if(count($estudiantes) > 0): ?>
      <?php foreach($estudiantes as $est): ?>
        <tr>
          <td><?= $est['id'] ?></td>
          <td><?= htmlspecialchars($est['nombre']) ?></td>
          <td><?= htmlspecialchars($est['apellido']) ?></td>
          <td><?= htmlspecialchars($est['matricula']) ?></td>
          <td><?= htmlspecialchars($est['carrera']) ?></td>
          <?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
            <td>
              <a href="editar_estudiante.php?id=<?= $est['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
              <a href="eliminar_estudiante.php?id=<?= $est['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este estudiante?')">🗑️ Eliminar</a>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="<?= ($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor') ? 6 : 5 ?>" class="text-center">No se encontraron estudiantes</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
