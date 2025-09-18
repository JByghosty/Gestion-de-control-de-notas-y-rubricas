<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
require_once("../config/database.php");

// 🔎 Búsqueda
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : "";
$query = "
    SELECT n.id, e.nombre, e.apellido, e.carrera, r.descripcion AS rubrica, n.nota
    FROM notas n
    JOIN estudiantes e ON n.estudiante_id = e.id
    JOIN rubricas r ON n.rubrica_id = r.id
    WHERE e.nombre LIKE :busqueda OR e.apellido LIKE :busqueda OR e.carrera LIKE :busqueda
";
$stmt = $pdo->prepare($query);
$stmt->execute(['busqueda' => "%$busqueda%"]);
$notas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Notas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

  <h3>📚 Registro y Consulta de Notas</h3>

  <!-- Botón para volver -->
  <a href="dashboard.php" class="btn btn-warning text-dark mb-3">🔙 Volver</a>

  <!-- Botones solo para Admin y Profesor -->
  <?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
    <a href="agregar_nota.php" class="btn btn-success mb-3">➕ Agregar Nota</a>
    <a href="reporte_notas.php" class="btn btn-info mb-3 ms-2">📊 Ver Reporte</a>
  <?php endif; ?>

  <!-- Barra de búsqueda -->
  <form method="get" class="mb-3">
    <div class="input-group">
      <input type="text" name="busqueda" class="form-control" placeholder="Buscar por nombre, apellido o carrera" value="<?= htmlspecialchars($busqueda) ?>">
      <button class="btn btn-primary" type="submit">🔍 Buscar</button>
    </div>
  </form>

  <!-- Tabla -->
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Carrera</th>
        <th>Rúbrica</th>
        <th>Nota</th>
        <?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
          <th>Acciones</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach($notas as $n): ?>
        <tr>
          <td><?= $n['id'] ?></td>
          <td><?= $n['nombre'] ?></td>
          <td><?= $n['apellido'] ?></td>
          <td><?= $n['carrera'] ?></td>
          <td><?= $n['rubrica'] ?></td>
          <td><?= $n['nota'] ?></td>
          <?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
            <td>
              <a href="editar_nota.php?id=<?= $n['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
              <a href="eliminar_nota.php?id=<?= $n['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta nota?')">🗑️ Eliminar</a>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</body>
</html>
