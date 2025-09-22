<?php
/**
 * Script para agregar el campo foto a la tabla veterinarias
 */

require_once '../db.php';

echo "<h2>Agregando campo foto a la tabla veterinarias</h2>";

// Verificar si el campo foto ya existe
$sql_check = "SHOW COLUMNS FROM veterinarias LIKE 'foto'";
$resultado_check = $conexion->query($sql_check);

if ($resultado_check && $resultado_check->num_rows > 0) {
    echo "<p style='color: orange;'>⚠️ El campo 'foto' ya existe en la tabla veterinarias</p>";
} else {
    // Agregar el campo foto
    $sql_alter = "ALTER TABLE veterinarias ADD COLUMN foto VARCHAR(255) DEFAULT NULL AFTER correo";
    
    if (ejecutarConsulta($sql_alter)) {
        echo "<p style='color: green;'>✅ Campo 'foto' agregado exitosamente a la tabla veterinarias</p>";
    } else {
        echo "<p style='color: red;'>❌ Error al agregar el campo foto: " . $conexion->error . "</p>";
    }
}

// Mostrar la estructura actualizada de la tabla
echo "<h3>Estructura actual de la tabla veterinarias:</h3>";
$sql_estructura = "DESCRIBE veterinarias";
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

echo "<br><a href='../index.php'>Volver al inicio</a>";
echo "<br><a href='../veterinarias/listar.php'>Ver CRUD de Veterinarias</a>";
?>
