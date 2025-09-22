<?php
/**
 * Script para migrar datos de crud_estudiantes a eps_mascotas
 */

// Conexión a la base de datos origen (crud_estudiantes)
$conexion_origen = new mysqli("localhost", "root", "sena", "crud_estudiantes");

// Conexión a la base de datos destino (eps_mascotas)
$conexion_destino = new mysqli("localhost", "root", "sena", "eps_mascotas");

// Verificar conexiones
if ($conexion_origen->connect_error) {
    die("Error de conexión a crud_estudiantes: " . $conexion_origen->connect_error);
}

if ($conexion_destino->connect_error) {
    die("Error de conexión a eps_mascotas: " . $conexion_destino->connect_error);
}

echo "<h2>Migración de Datos de crud_estudiantes a eps_mascotas</h2>";

// 1. Migrar usuarios
echo "<h3>1. Migrando usuarios...</h3>";
$sql_usuarios = "SELECT * FROM usuarios";
$resultado_usuarios = $conexion_origen->query($sql_usuarios);

if ($resultado_usuarios && $resultado_usuarios->num_rows > 0) {
    // Limpiar tabla usuarios en destino
    $conexion_destino->query("DELETE FROM usuarios");
    
    $usuarios_migrados = 0;
    while ($fila = $resultado_usuarios->fetch_assoc()) {
        $sql_insert = "INSERT INTO usuarios (id, nombre, correo, foto) VALUES (?, ?, ?, ?)";
        $stmt = $conexion_destino->prepare($sql_insert);
        $stmt->bind_param("isss", $fila['id'], $fila['nombre'], $fila['correo'], $fila['foto']);
        
        if ($stmt->execute()) {
            $usuarios_migrados++;
        }
        $stmt->close();
    }
    echo "<p style='color: green;'>✅ $usuarios_migrados usuarios migrados exitosamente</p>";
} else {
    echo "<p style='color: orange;'>⚠️ No hay usuarios para migrar</p>";
}

// 2. Migrar mascotas
echo "<h3>2. Migrando mascotas...</h3>";
$sql_mascotas = "SELECT * FROM mascotas";
$resultado_mascotas = $conexion_origen->query($sql_mascotas);

if ($resultado_mascotas && $resultado_mascotas->num_rows > 0) {
    // Limpiar tabla mascotas en destino
    $conexion_destino->query("DELETE FROM mascotas");
    
    $mascotas_migradas = 0;
    while ($fila = $resultado_mascotas->fetch_assoc()) {
        $sql_insert = "INSERT INTO mascotas (id_mascota, id_usuario, nombre, especie, raza, edad, sexo, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion_destino->prepare($sql_insert);
        $stmt->bind_param("iisssiss", 
            $fila['id_mascota'], 
            $fila['id_usuario'], 
            $fila['nombre'], 
            $fila['especie'], 
            $fila['raza'], 
            $fila['edad'], 
            $fila['sexo'], 
            $fila['foto']
        );
        
        if ($stmt->execute()) {
            $mascotas_migradas++;
        }
        $stmt->close();
    }
    echo "<p style='color: green;'>✅ $mascotas_migradas mascotas migradas exitosamente</p>";
} else {
    echo "<p style='color: orange;'>⚠️ No hay mascotas para migrar</p>";
}

// 3. Verificar datos migrados
echo "<h3>3. Verificación de datos migrados:</h3>";

// Contar usuarios
$sql_count_usuarios = "SELECT COUNT(*) as total FROM usuarios";
$count_usuarios = $conexion_destino->query($sql_count_usuarios)->fetch_assoc();
echo "<p>Usuarios en eps_mascotas: <strong>{$count_usuarios['total']}</strong></p>";

// Contar mascotas
$sql_count_mascotas = "SELECT COUNT(*) as total FROM mascotas";
$count_mascotas = $conexion_destino->query($sql_count_mascotas)->fetch_assoc();
echo "<p>Mascotas en eps_mascotas: <strong>{$count_mascotas['total']}</strong></p>";

// Contar planes
$sql_count_planes = "SELECT COUNT(*) as total FROM planes";
$count_planes = $conexion_destino->query($sql_count_planes)->fetch_assoc();
echo "<p>Planes en eps_mascotas: <strong>{$count_planes['total']}</strong></p>";

// Mostrar algunos datos de ejemplo
echo "<h3>4. Datos de ejemplo:</h3>";

// Mostrar usuarios
echo "<h4>Usuarios:</h4>";
$sql_usuarios_ejemplo = "SELECT * FROM usuarios LIMIT 5";
$resultado_usuarios_ejemplo = $conexion_destino->query($sql_usuarios_ejemplo);
if ($resultado_usuarios_ejemplo && $resultado_usuarios_ejemplo->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Foto</th></tr>";
    while ($fila = $resultado_usuarios_ejemplo->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$fila['id']}</td>";
        echo "<td>{$fila['nombre']}</td>";
        echo "<td>{$fila['correo']}</td>";
        echo "<td>" . ($fila['foto'] ? $fila['foto'] : 'Sin foto') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Mostrar planes
echo "<h4>Planes:</h4>";
$sql_planes_ejemplo = "SELECT * FROM planes LIMIT 5";
$resultado_planes_ejemplo = $conexion_destino->query($sql_planes_ejemplo);
if ($resultado_planes_ejemplo && $resultado_planes_ejemplo->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nombre Plan</th><th>Descripción</th><th>Precio Mensual</th><th>Precio Anual</th><th>Tipo Mascota</th></tr>";
    while ($fila = $resultado_planes_ejemplo->fetch_assoc()) {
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
}

echo "<br><p style='color: green; font-weight: bold;'>✅ Migración completada exitosamente</p>";
echo "<br><a href='../index.php'>Volver al inicio</a>";

// Cerrar conexiones
$conexion_origen->close();
$conexion_destino->close();
?>
