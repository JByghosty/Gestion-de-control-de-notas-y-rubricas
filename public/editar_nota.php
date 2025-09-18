<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// 🚨 Solo admin y profesor pueden acceder
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para editar notas.
          </div>";
    exit();
}

require_once("../config/database.php");

if(!isset($_GET['id'])){
    header("Location: notas.php");
    exit();
}
$id = $_GET['id'];

// Obtener estudiantes y rúbricas
$estudiantes = $pdo->query("SELECT id, nombre, apellido FROM estudiantes ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$rubricas = $pdo->query("SELECT id, criterio FROM rubricas ORDER BY criterio")->fetchAll(PDO::FETCH_ASSOC);

// Buscar la nota
$stmt = $pdo->prepare("SELECT * FROM notas WHERE id = ?");
$stmt->execute([$id]);
$nota = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$nota){
    echo "Nota no encontrada.";
    exit();
}

// Procesar actualización
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $estudiante_id = $_POST['estudiante_id'];
    $rubrica_id = $_POST['rubrica_id'];
    $nueva_nota = $_POST['nota'];

    $stmt = $pdo->prepare("UPDATE notas SET estudiante_id=?, rubrica_id=?, nota=? WHERE id=?");
    $stmt->execute([$estudiante_id, $rubrica_id, $nueva_nota, $id]);

    header("Location: notas.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Nota</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h3>✏️ Editar Nota</h3>
  <form method="POST">
    <label>Estudiante:</label>
    <select name="estudiante_id" class="form-select mb-2" required>
      <?php foreach($estudiantes as $e): ?>
        <option value="<?= $e['id'] ?>" <?= $nota['estudiante_id']==$e['id']?"selected":"" ?>>
          <?= $e['nombre']." ".$e['apellido'] ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Rúbrica:</label>
    <select name="rubrica_id" class="form-select mb-2" required>
      <?php foreach($rubricas as $r): ?>
        <option value="<?= $r['id'] ?>" <?= $nota['rubrica_id']==$r['id']?"selected":"" ?>>
          <?= $r['criterio'] ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Nota:</label>
    <input type="number" name="nota" step="0.01" class="form-control mb-2" value="<?= $nota['nota'] ?>" required>

    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="notas.php" class="btn btn-secondary">Cancelar</a>
  </form>
</body>
</html>
