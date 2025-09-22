<?php
/**
 * Script para verificar y crear las tablas necesarias en la base de datos eps_mascotas
 */

require_once '../db.php';

echo "<h2>Verificación de Tablas en eps_mascotas</h2>";

// Verificar si las tablas existen
$tablas_requeridas = ['usuarios', 'mascotas', 'planes', 'veterinarias'];

foreach ($tablas_requeridas as $tabla) {
    $sql = "SHOW TABLES LIKE '$tabla'";
    $resultado = $conexion->query($sql);
    
    if ($resultado->num_rows > 0) {
        echo "<p style='color: green;'>✅ Tabla '$tabla' existe</p>";
        
        // Mostrar estructura de la tabla
        $sql_estructura = "DESCRIBE $tabla";
        $estructura = $conexion->query($sql_estructura);
        echo "<details><summary>Estructura de $tabla</summary><ul>";
        while ($fila = $estructura->fetch_assoc()) {
            echo "<li>{$fila['Field']} - {$fila['Type']} - {$fila['Null']} - {$fila['Key']}</li>";
        }
        echo "</ul></details>";
        
        // Contar registros
        $sql_count = "SELECT COUNT(*) as total FROM $tabla";
        $count = $conexion->query($sql_count)->fetch_assoc();
        echo "<p>Registros en $tabla: <strong>{$count['total']}</strong></p>";
        
    } else {
        echo "<p style='color: red;'>❌ Tabla '$tabla' NO existe</p>";
    }
    echo "<hr>";
}

// Si la tabla usuarios no existe, crearla
$sql_check_usuarios = "SHOW TABLES LIKE 'usuarios'";
if ($conexion->query($sql_check_usuarios)->num_rows == 0) {
    echo "<h3>Creando tabla usuarios...</h3>";
    $sql_crear_usuarios = "
    CREATE TABLE usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        correo VARCHAR(100) NOT NULL,
        foto VARCHAR(255) DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conexion->query($sql_crear_usuarios)) {
        echo "<p style='color: green;'>✅ Tabla usuarios creada exitosamente</p>";
    } else {
        echo "<p style='color: red;'>❌ Error al crear tabla usuarios: " . $conexion->error . "</p>";
    }
}

// Si la tabla mascotas no existe, crearla
$sql_check_mascotas = "SHOW TABLES LIKE 'mascotas'";
if ($conexion->query($sql_check_mascotas)->num_rows == 0) {
    echo "<h3>Creando tabla mascotas...</h3>";
    $sql_crear_mascotas = "
    CREATE TABLE mascotas (
        id_mascota INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        nombre VARCHAR(100) NOT NULL,
        especie VARCHAR(50) NOT NULL,
        raza VARCHAR(100) DEFAULT NULL,
        edad INT DEFAULT NULL,
        sexo ENUM('M','F') DEFAULT NULL,
        foto VARCHAR(255) DEFAULT NULL,
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conexion->query($sql_crear_mascotas)) {
        echo "<p style='color: green;'>✅ Tabla mascotas creada exitosamente</p>";
    } else {
        echo "<p style='color: red;'>❌ Error al crear tabla mascotas: " . $conexion->error . "</p>";
    }
}

// Mostrar datos de planes
echo "<h3>Datos en tabla planes:</h3>";
$sql_planes = "SELECT * FROM planes";
$resultado_planes = $conexion->query($sql_planes);

if ($resultado_planes && $resultado_planes->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nombre Plan</th><th>Descripción</th><th>Precio Mensual</th><th>Precio Anual</th><th>Tipo Mascota</th></tr>";
    
    while ($fila = $resultado_planes->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$fila['id_plan']}</td>";
        echo "<td>{$fila['nombre_plan']}</td>";
        echo "<td>{$fila['descripcion']}</td>";
        echo "<td>\${$fila['precio_mensual']}</td>";
        echo "<td>\${$fila['precio_anual']}</td>";
        echo "<td>{$fila['tipo_mascota']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ No hay datos en la tabla planes</p>";
}

echo "<br><a href='../index.php'>Volver al inicio</a>";
?>
