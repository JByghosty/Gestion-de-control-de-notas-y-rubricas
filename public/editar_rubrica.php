<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
require_once("../config/database.php");

// 🚨 Solo admin y profesor
if($_SESSION['rol'] == 'estudiante'){
    echo "<div class='alert alert-danger text-center mt-4'>
            ⛔ No tienes permisos para editar rúbricas.
          </div>";
    exit();
}

// Validar ID
if(!isset($_GET['id'])){
    header("Location: rubricas.php");
    exit();
}
$id = $_GET['id'];

// Buscar rúbrica
$stmt = $pdo->prepare("SELECT * FROM rubricas WHERE id=?");
$stmt->execute([$id]);
$rubrica = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$rubrica){
    echo "Rúbrica no encontrada.";
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $criterio = $_POST['criterio'];
    $descripcion = $_POST['descripcion'];
    $clasificacion = $_POST['clasificacion'];

    $stmt = $pdo->prepare("UPDATE rubricas SET criterio=?, descripcion=?, clasificacion=? WHERE id=?");
    $stmt->execute([$criterio, $descripcion, $clasificacion, $id]);

    header("Location: rubricas.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Rúbrica</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h3>✏️ Editar Rúbrica</h3>
  <form method="POST">
    <input type="text" name="criterio" class="form-control mb-2" value="<?= htmlspecialchars($rubrica['criterio']) ?>" required>
    <textarea name="descripcion" class="form-control mb-2"><?= htmlspecialchars($rubrica['descripcion']) ?></textarea>
    <select name="clasificacion" class="form-select mb-2" required>
      <option value="Ciencias Naturales" <?= $rubrica['clasificacion']=="Ciencias Naturales"?"selected":"" ?>>Ciencias Naturales</option>
      <option value="Ciencias Sociales" <?= $rubrica['clasificacion']=="Ciencias Sociales"?"selected":"" ?>>Ciencias Sociales</option>
      <option value="Matemáticas" <?= $rubrica['clasificacion']=="Matemáticas"?"selected":"" ?>>Matemáticas</option>
      <option value="Lengua Española" <?= $rubrica['clasificacion']=="Lengua Española"?"selected":"" ?>>Lengua Española</option>
    </select>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="rubricas.php" class="btn btn-secondary">Cancelar</a>
  </form>
</body>
</html>
