<?php
/**
 * Script para verificar la estructura de la base de datos crud_estudiantes
 */

require_once '../db.php';

echo "<h2>Verificación de Base de Datos: crud_estudiantes</h2>";

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<p style='color: green;'>✅ Conexión exitosa a crud_estudiantes</p>";

// Mostrar todas las tablas
echo "<h3>Tablas en la base de datos:</h3>";
$sql_tablas = "SHOW TABLES";
$resultado_tablas = $conexion->query($sql_tablas);

if ($resultado_tablas && $resultado_tablas->num_rows > 0) {
    echo "<ul>";
    while ($fila = $resultado_tablas->fetch_array()) {
        $tabla = $fila[0];
        echo "<li><strong>$tabla</strong>";
        
        // Contar registros en cada tabla
        $sql_count = "SELECT COUNT(*) as total FROM `$tabla`";
        $count = $conexion->query($sql_count)->fetch_assoc();
        echo " - <span style='color: blue;'>{$count['total']} registros</span></li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>❌ No se encontraron tablas</p>";
}

// Verificar específicamente la tabla planes
echo "<h3>Verificación de tabla 'planes':</h3>";
$sql_check_planes = "SHOW TABLES LIKE 'planes'";
$resultado_check_planes = $conexion->query($sql_check_planes);

if ($resultado_check_planes && $resultado_check_planes->num_rows > 0) {
    echo "<p style='color: green;'>✅ Tabla 'planes' existe</p>";
    
    // Mostrar estructura de la tabla planes
    echo "<h4>Estructura de la tabla planes:</h4>";
    $sql_estructura = "DESCRIBE planes";
    $estructura = $conexion->query($sql_estructura);
    
    if ($estructura) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($fila = $estructura->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$fila['Field']}</td>";
            echo "<td>{$fila['Type']}</td>";
            echo "<td>{$fila['Null']}</td>";
            echo "<td>{$fila['Key']}</td>";
            echo "<td>{$fila['Default']}</td>";
            echo "<td>{$fila['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Mostrar datos de la tabla planes
    echo "<h4>Datos en la tabla planes:</h4>";
    $sql_planes = "SELECT * FROM planes";
    $resultado_planes = $conexion->query($sql_planes);
    
    if ($resultado_planes && $resultado_planes->num_rows > 0) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Nombre Plan</th><th>Descripción</th><th>Precio Mensual</th><th>Precio Anual</th><th>Tipo Mascota</th></tr>";
        
        while ($fila = $resultado_planes->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$fila['id_plan']}</td>";
            echo "<td>{$fila['nombre_plan']}</td>";
            echo "<td>" . ($fila['descripcion'] ? $fila['descripcion'] : 'Sin descripción') . "</td>";
            echo "<td>\${$fila['precio_mensual']}</td>";
            echo "<td>\${$fila['precio_anual']}</td>";
            echo "<td>{$fila['tipo_mascota']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ No hay datos en la tabla planes</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Tabla 'planes' NO existe en crud_estudiantes</p>";
    echo "<p>Necesitas crear la tabla planes o migrar los datos desde eps_mascotas</p>";
}

// Verificar tabla usuarios
echo "<h3>Verificación de tabla 'usuarios':</h3>";
$sql_check_usuarios = "SHOW TABLES LIKE 'usuarios'";
$resultado_check_usuarios = $conexion->query($sql_check_usuarios);

if ($resultado_check_usuarios && $resultado_check_usuarios->num_rows > 0) {
    echo "<p style='color: green;'>✅ Tabla 'usuarios' existe</p>";
    
    // Contar usuarios
    $sql_count_usuarios = "SELECT COUNT(*) as total FROM usuarios";
    $count_usuarios = $conexion->query($sql_count_usuarios)->fetch_assoc();
    echo "<p>Total de usuarios: <strong>{$count_usuarios['total']}</strong></p>";
} else {
    echo "<p style='color: red;'>❌ Tabla 'usuarios' NO existe</p>";
}

// Verificar tabla mascotas
echo "<h3>Verificación de tabla 'mascotas':</h3>";
$sql_check_mascotas = "SHOW TABLES LIKE 'mascotas'";
$resultado_check_mascotas = $conexion->query($sql_check_mascotas);

if ($resultado_check_mascotas && $resultado_check_mascotas->num_rows > 0) {
    echo "<p style='color: green;'>✅ Tabla 'mascotas' existe</p>";
    
    // Contar mascotas
    $sql_count_mascotas = "SELECT COUNT(*) as total FROM mascotas";
    $count_mascotas = $conexion->query($sql_count_mascotas)->fetch_assoc();
    echo "<p>Total de mascotas: <strong>{$count_mascotas['total']}</strong></p>";
} else {
    echo "<p style='color: red;'>❌ Tabla 'mascotas' NO existe</p>";
}

echo "<br><h3>Resumen:</h3>";
echo "<ul>";
echo "<li>Base de datos: <strong>crud_estudiantes</strong></li>";
echo "<li>Servidor: localhost</li>";
echo "<li>Usuario: root</li>";
echo "<li>Charset: " . $conexion->character_set_name() . "</li>";
echo "</ul>";

echo "<br><a href='../index.php'>Volver al inicio</a>";
echo "<br><a href='../planes/listar.php'>Probar CRUD de Planes</a>";
?>
