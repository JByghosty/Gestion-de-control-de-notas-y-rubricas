<?php
require_once("../config/database.php"); // Conecta a la DB

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password_input = $_POST['password'] ?? '';

    // Buscar usuario por email
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($password_input, $user['password'])) {
            $mensaje = "✅ Login correcto para: " . htmlspecialchars($user['nombre']) . " (Rol: " . htmlspecialchars($user['rol']) . ")";
        } else {
            $mensaje = "❌ Contraseña incorrecta para: " . htmlspecialchars($user['nombre']);
        }
    } else {
        $mensaje = "❌ No se encontró usuario con el email: " . htmlspecialchars($email);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test Login Usuarios</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; display: flex; justify-content: center; align-items: center; height: 100vh; }
        form { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); width: 350px; }
        input { padding: 10px; margin: 8px 0; width: 100%; }
        button { padding: 12px; width: 100%; background: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #218838; }
        p { margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Probar Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Verificar</button>
        <?php if ($mensaje) echo "<p>$mensaje</p>"; ?>
    </form>
</body>
</html>
