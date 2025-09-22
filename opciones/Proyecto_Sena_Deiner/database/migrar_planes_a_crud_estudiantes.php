<?php
/**
 * Script para migrar la tabla planes desde eps_mascotas a crud_estudiantes
 */

echo "<h2>Migración de tabla 'planes' a crud_estudiantes</h2>";

// Conexión a eps_mascotas (origen)
$conexion_origen = new mysqli("localhost", "root", "sena", "eps_mascotas");

// Conexión a crud_estudiantes (destino)
$conexion_destino = new mysqli("localhost", "root", "sena", "crud_estudiantes");

// Verificar conexiones
if ($conexion_origen->connect_error) {
    die("Error de conexión a eps_mascotas: " . $conexion_origen->connect_error);
}

if ($conexion_destino->connect_error) {
    die("Error de conexión a crud_estudiantes: " . $conexion_destino->connect_error);
}

echo "<p style='color: green;'>✅ Conexiones establecidas correctamente</p>";

// Verificar si la tabla planes existe en crud_estudiantes
$sql_check_planes = "SHOW TABLES LIKE 'planes'";
$resultado_check = $conexion_destino->query($sql_check_planes);

if ($resultado_check && $resultado_check->num_rows > 0) {
    echo "<p style='color: orange;'>⚠️ La tabla 'planes' ya existe en crud_estudiantes</p>";
    
    // Preguntar si quiere reemplazar
    if (isset($_GET['reemplazar']) && $_GET['reemplazar'] == 'si') {
        echo "<p style='color: red;'>Eliminando tabla planes existente...</p>";
        $conexion_destino->query("DROP TABLE planes");
        echo "<p style='color: green;'>✅ Tabla planes eliminada</p>";
    } else {
        echo "<p>¿Deseas reemplazar la tabla existente?</p>";
        echo "<a href='?reemplazar=si' style='background: red; color: white; padding: 10px; text-decoration: none; border-radius: 5px;'>SÍ, reemplazar</a> ";
        echo "<a href='../index.php' style='background: green; color: white; padding: 10px; text-decoration: none; border-radius: 5px;'>NO, cancelar</a>";
        exit;
    }
}

// Crear la tabla planes en crud_estudiantes
echo "<h3>Creando tabla 'planes' en crud_estudiantes...</h3>";
$sql_crear_planes = "
CREATE TABLE planes (
    id_plan INT AUTO_INCREMENT PRIMARY KEY,
    nombre_plan VARCHAR(100) DEFAULT NULL,
    descripcion TEXT DEFAULT NULL,
    precio_mensual DECIMAL(10,2) DEFAULT NULL,
    precio_anual DECIMAL(10,2) DEFAULT NULL,
    tipo_mascota VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conexion_destino->query($sql_crear_planes)) {
    echo "<p style='color: green;'>✅ Tabla 'planes' creada exitosamente</p>";
} else {
    echo "<p style='color: red;'>❌ Error al crear tabla planes: " . $conexion_destino->error . "</p>";
    exit;
}

// Migrar datos de planes
echo "<h3>Migrando datos de planes...</h3>";
$sql_planes = "SELECT * FROM planes";
$resultado_planes = $conexion_origen->query($sql_planes);

if ($resultado_planes && $resultado_planes->num_rows > 0) {
    $planes_migrados = 0;
    
    while ($fila = $resultado_planes->fetch_assoc()) {
        $sql_insert = "INSERT INTO planes (id_plan, nombre_plan, descripcion, precio_mensual, precio_anual, tipo_mascota) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conexion_destino->prepare($sql_insert);
        $stmt->bind_param("issdds", 
            $fila['id_plan'], 
            $fila['nombre_plan'], 
            $fila['descripcion'], 
            $fila['precio_mensual'], 
            $fila['precio_anual'], 
            $fila['tipo_mascota']
        );
        
        if ($stmt->execute()) {
            $planes_migrados++;
            echo "<p style='color: green;'>✅ Plan migrado: {$fila['nombre_plan']}</p>";
        } else {
            echo "<p style='color: red;'>❌ Error migrando plan: {$fila['nombre_plan']} - " . $stmt->error . "</p>";
        }
        $stmt->close();
    }
    
    echo "<p style='color: green; font-weight: bold;'>✅ $planes_migrados planes migrados exitosamente</p>";
} else {
    echo "<p style='color: orange;'>⚠️ No hay planes para migrar en eps_mascotas</p>";
}

// Verificar datos migrados
echo "<h3>Verificación de datos migrados:</h3>";
$sql_count = "SELECT COUNT(*) as total FROM planes";
$count = $conexion_destino->query($sql_count)->fetch_assoc();
echo "<p>Total de planes en crud_estudiantes: <strong>{$count['total']}</strong></p>";

// Mostrar algunos datos de ejemplo
echo "<h3>Datos migrados:</h3>";
$sql_ejemplo = "SELECT * FROM planes LIMIT 5";
$resultado_ejemplo = $conexion_destino->query($sql_ejemplo);

if ($resultado_ejemplo && $resultado_ejemplo->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nombre Plan</th><th>Descripción</th><th>Precio Mensual</th><th>Precio Anual</th><th>Tipo Mascota</th></tr>";
    
    while ($fila = $resultado_ejemplo->fetch_assoc()) {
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
}

echo "<br><p style='color: green; font-weight: bold;'>✅ Migración completada exitosamente</p>";
echo "<br><a href='../index.php'>Volver al inicio</a>";
echo "<br><a href='../planes/listar.php'>Probar CRUD de Planes</a>";

// Cerrar conexiones
$conexion_origen->close();
$conexion_destino->close();
?>
