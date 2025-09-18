<?php
$usuarios = [
    ['nombre' => 'Ana Lopez', 'email' => 'ana.lopez@escuela.com', 'password' => 'AnaPro2025', 'rol' => 'profesor'],
    ['nombre' => 'Luis Gomez', 'email' => 'luisg@colegio.com', 'password' => 'Lgomez!789', 'rol' => 'profesor'],
    ['nombre' => 'Carla Martinez', 'email' => 'carlam@colegio.com', 'password' => 'CarlaM2025', 'rol' => 'profesor'],
    ['nombre' => 'Pedro Fernandez', 'email' => 'pedro_f@edu.com', 'password' => 'PedroF!123', 'rol' => 'profesor'],
    ['nombre' => 'Sofia Ramirez', 'email' => 'sofia.r@escuela.com', 'password' => 'S0fiaRamX', 'rol' => 'estudiante'],
    ['nombre' => 'Miguel Torres', 'email' => 'miguelT@edu.com', 'password' => 'MigTor2025', 'rol' => 'estudiante'],
    ['nombre' => 'Laura Castillo', 'email' => 'laurac@colegio.com', 'password' => 'LauraC99', 'rol' => 'estudiante'],
    ['nombre' => 'David Morales', 'email' => 'david.m@escuela.com', 'password' => 'DavMor456X', 'rol' => 'estudiante'],
    ['nombre' => 'Elena Soto', 'email' => 'elena_s@edu.com', 'password' => 'ElenaS!2025', 'rol' => 'estudiante']
];

foreach ($usuarios as $u) {
    $hash = password_hash($u['password'], PASSWORD_DEFAULT);
    echo "Nombre: {$u['nombre']}, Email: {$u['email']}, Hash: $hash, Rol: {$u['rol']}<br>";
}
