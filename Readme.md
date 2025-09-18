# Sistema de gestion de control de notas y rubricas

Este proyecto es un sistema web de gestión escolar desarrollado en PHP y MySQL, que permite administrar estudiantes, rúbricas y notas. Está diseñado para distintos roles: **Admin**, **Profesor** y **Estudiante**, con permisos según cada rol.

## Funcionalidades

- Gestión de **estudiantes**: agregar, editar, eliminar y buscar.  
- Gestión de **rúbricas**: agregar, editar, eliminar y buscar por clasificación.  
- Gestión de **notas**: agregar, editar, eliminar y buscar por estudiante, carrera o rúbrica.  
- **Reporte de notas**: filtrar por estudiante o rúbrica y exportar resultados a CSV.  
- Roles con permisos diferenciados:
  - **Admin / Profesor**: CRUD completo y exportaciones.  
  - **Estudiante**: solo puede ver sus notas y las rúbricas.

## Instalación

1. Clonar el repositorio:
```bash
git clone https://github.com/tu-usuario/gestion-escolar.git
Crear la base de datos y tablas:

sql
Copiar código
-- Ejecutar los archivos en /db/schema.sql y /db/seed.sql
Configurar la conexión a la base de datos en config/database.php:

php
Copiar código
<?php
$host = 'localhost';
$db   = 'nombre_basedatos';
$user = 'usuario';
$pass = 'password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

$pdo = new PDO($dsn, $user, $pass, $options);
?>
Levantar un servidor local (XAMPP, MAMP, etc.) y acceder a http://localhost/gestion-escolar/.

### Usuario demo.
| Rol       | Email                    | Contraseña    |
|-----------|-------------------------|--------------|
| Admin     | jabeseliasm@gmail.com    | jbyghosty    |
| Profesor  | ana.lopez@escuela.com    | AnaPro2025   |
| Estudiante| laurac@colegio.com       | LauraC99     |

Estructura del repositorio
```text
/control-notas
|-- /db
|    |-- schema.sql
|    |-- seed.sql
|-- /public
|    |-- index.php
|    |-- estudiantes.php
|    |-- rubricas.php
|    |-- notas.php
|    |-- reporte_notas.php
|-- /config
|    |-- database.php
|-- /assets
|    |-- css, js, imágenes
|-- /docs
|    |-- Resumen_Sistema.pdf
|-- README.md

### Exportación de datos
La página reporte_notas.php permite generar un archivo CSV de todas las notas filtradas por estudiante, carrera o rúbrica.

Solo usuarios con rol admin o profesor pueden exportar.

### Documentación breve (PDF)
Contiene descripción del problema, casos de uso, diagrama entidad-relación simple y conclusiones.

Se puede encontrar en /docs/Resumen_Sistema.pdf.