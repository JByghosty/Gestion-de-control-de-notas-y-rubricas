<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// 🚨 Solo admin y profesor
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para ver el reporte.
          </div>";
    exit();
}

require_once("../config/database.php");

// Filtros
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : "";
$clasificacion = isset($_GET['clasificacion']) ? trim($_GET['clasificacion']) : "";

// Query base
$sql = "
    SELECT n.id, e.nombre, e.apellido, e.carrera, r.descripcion AS rubrica, n.nota
    FROM notas n
    JOIN estudiantes e ON n.estudiante_id = e.id
    JOIN rubricas r ON n.rubrica_id = r.id
    WHERE 1=1
";
$params = [];

// Filtro por texto
if($busqueda != ""){
    $sql .= " AND (e.nombre LIKE ? OR e.apellido LIKE ? OR e.carrera LIKE ?)";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
}

// Filtro por rubrica/clasificacion
if($clasificacion != ""){
    $sql .= " AND r.descripcion = ?";
    $params[] = $clasificacion;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$notas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Exportar a CSV
if(isset($_GET['export']) && $_GET['export'] == "csv"){
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=notas_reporte.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Nombre', 'Apellido', 'Carrera', 'Rúbrica', 'Nota']);

    foreach($notas as $n){
        fputcsv($output, [$n['id'], $n['nombre'], $n['apellido'], $n['carrera'], $n['rubrica'], $n['nota']]);
    }
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de Notas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>📊 Reporte de Notas</h3>

<a href="notas.php" class="btn btn-warning mb-3">🔙 Volver</a>

<!-- Filtros -->
<form method="get" class="mb-3 d-flex">
  <input type="text" name="busqueda" class="form-control me-2" placeholder="Buscar por nombre, apellido o carrera" value="<?= htmlspecialchars($busqueda) ?>">
  <select name="clasificacion" class="form-select me-2">
    <option value="">-- Seleccionar Rúbrica --</option>
    <?php
    // Traer todas las rúbricas para el filtro
    $r = $pdo->query("SELECT DISTINCT descripcion FROM rubricas")->fetchAll(PDO::FETCH_ASSOC);
    foreach($r as $rub){
        $sel = $clasificacion == $rub['descripcion'] ? "selected" : "";
        echo "<option value=\"{$rub['descripcion']}\" $sel>{$rub['descripcion']}</option>";
    }
    ?>
  </select>
  <button type="submit" class="btn btn-primary me-2">🔍 Filtrar</button>
  <a href="?export=csv&busqueda=<?= urlencode($busqueda) ?>&clasificacion=<?= urlencode($clasificacion) ?>" class="btn btn-success">📥 Exportar CSV</a>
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
        </tr>
    </thead>
    <tbody>
        <?php if(count($notas) > 0): ?>
            <?php foreach($notas as $n): ?>
            <tr>
                <td><?= $n['id'] ?></td>
                <td><?= $n['nombre'] ?></td>
                <td><?= $n['apellido'] ?></td>
                <td><?= $n['carrera'] ?></td>
                <td><?= $n['rubrica'] ?></td>
                <td><?= $n['nota'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No se encontraron resultados</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
