<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
require_once("../config/database.php");

// 🔍 Filtros de búsqueda
$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$clasificacion = isset($_GET['clasificacion']) ? trim($_GET['clasificacion']) : "";

// Base query
$sql = "SELECT * FROM rubricas WHERE 1=1";
$params = [];

// Filtro por texto
if($q != ""){
    $sql .= " AND (criterio LIKE ? OR descripcion LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

// Filtro por clasificación
if($clasificacion != ""){
    $sql .= " AND clasificacion = ?";
    $params[] = $clasificacion;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rubricas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Rúbricas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>📑 Lista de Rúbricas</h3>

<!-- Botón para volver al dashboard -->
<a href="dashboard.php" class="btn btn-warning text-dark mb-3">🔙 Volver</a>

<!-- Barra de búsqueda -->
<form method="GET" class="mb-3 d-flex">
  <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control me-2" placeholder="Buscar rúbrica...">
  <select name="clasificacion" class="form-select me-2">
    <option value="">-- Clasificación --</option>
    <option value="Ciencias Naturales" <?= $clasificacion=="Ciencias Naturales"?"selected":"" ?>>Ciencias Naturales</option>
    <option value="Ciencias Sociales" <?= $clasificacion=="Ciencias Sociales"?"selected":"" ?>>Ciencias Sociales</option>
    <option value="Matemáticas" <?= $clasificacion=="Matemáticas"?"selected":"" ?>>Matemáticas</option>
    <option value="Lengua Española" <?= $clasificacion=="Lengua Española"?"selected":"" ?>>Lengua Española</option>
  </select>
  <button type="submit" class="btn btn-primary">Buscar</button>
</form>

<!-- Botón de agregar solo para Admin y Profesor -->
<?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
  <a href="agregar_rubrica.php" class="btn btn-success mb-3">➕ Agregar Rúbrica</a>
<?php endif; ?>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Criterio</th>
      <th>Descripción</th>
      <th>Clasificación</th>
      <?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
        <th>Acciones</th>
      <?php endif; ?>
    </tr>
  </thead>
  <tbody>
    <?php if(count($rubricas) > 0): ?>
      <?php foreach($rubricas as $rub): ?>
        <tr>
          <td><?= $rub['id'] ?></td>
          <td><?= htmlspecialchars($rub['criterio']) ?></td>
          <td><?= htmlspecialchars($rub['descripcion']) ?></td>
          <td><?= htmlspecialchars($rub['clasificacion']) ?></td>
          <?php if($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor'): ?>
          <td>
            <a href="editar_rubrica.php?id=<?= $rub['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
            <a href="eliminar_rubrica.php?id=<?= $rub['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta rúbrica?')">🗑️ Eliminar</a>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="<?= ($_SESSION['rol'] == 'admin' || $_SESSION['rol'] == 'profesor') ? 5 : 4 ?>" class="text-center">No se encontraron rúbricas</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
