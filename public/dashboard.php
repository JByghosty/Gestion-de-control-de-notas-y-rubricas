<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Control de Notas</title>
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<nav class="navbar navbar-dark bg-dark shadow">
  <div class="container-fluid">
    <span class="navbar-brand">Bienvenido, <?php echo $_SESSION['user_name']; ?> 👋</span>
    <a href="logout.php" class="btn btn-warning">Salir</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow h-100 text-center p-3">
        <h5>📋 Rúbricas</h5>
        <p>Gestiona los criterios de evaluación.</p>
        <a href="rubricas.php" class="btn btn-warning">Entrar</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow h-100 text-center p-3">
        <h5>📝 Notas</h5>
        <p>Registra y consulta calificaciones.</p>
        <a href="notas.php" class="btn btn-warning">Entrar</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow h-100 text-center p-3">
        <h5>👨‍🎓 Estudiantes</h5>
        <p>Administra la lista de alumnos.</p>
        <a href="estudiantes.php" class="btn btn-warning">Entrar</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>