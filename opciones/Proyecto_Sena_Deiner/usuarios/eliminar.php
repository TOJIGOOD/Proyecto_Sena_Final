<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../db.php';

$id = $_GET['id'];

// Validar que el ID sea numérico
if (!is_numeric($id)) {
    echo "<p style='color: red;'>Error: ID inválido</p>";
    echo "<a href='listar.php' target='contenido'>Volver a la lista</a>";
    exit;
}

// Obtener información del usuario antes de eliminarlo
$usuario = $conexion->query("SELECT * FROM usuarios WHERE id = $id")->fetch_assoc();

if (!$usuario) {
    echo "<p style='color: red;'>Error: Usuario no encontrado</p>";
    echo "<a href='listar.php' target='contenido'>Volver a la lista</a>";
    exit;
}

// Verificar si el usuario tiene mascotas asociadas
$mascotas = $conexion->query("SELECT COUNT(*) as total FROM mascotas WHERE id_usuario = $id")->fetch_assoc();

if ($mascotas['total'] > 0) {
    echo "<div style='background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 20px; margin: 20px; max-width: 600px;'>";
    echo "<h3 style='color: #856404; margin-top: 0;'>⚠️ No se puede eliminar el usuario</h3>";
    echo "<p style='color: #856404; margin-bottom: 15px;'>";
    echo "<strong>El usuario <em>" . htmlspecialchars($usuario['nombre']) . "</em> no puede ser eliminado porque tiene " . $mascotas['total'] . " mascota(s) registrada(s).</strong>";
    echo "</p>";
    echo "<p style='color: #856404; margin-bottom: 20px;'>";
    echo "Para eliminar este usuario, primero debe:";
    echo "</p>";
    echo "<ul style='color: #856404; margin-bottom: 20px;'>";
    echo "<li>Eliminar todas las mascotas asociadas al usuario, o</li>";
    echo "<li>Reasignar las mascotas a otro usuario</li>";
    echo "</ul>";
    echo "<div style='text-align: center;'>";
    echo "<a href='listar.php' target='contenido' style='background-color: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-right: 10px;'>Volver a la lista</a>";
    echo "<a href='../mascotas/listar.php' target='contenido' style='background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Ver mascotas del usuario</a>";
    echo "</div>";
    echo "</div>";
    exit;
}

// Si no hay mascotas asociadas, proceder con la eliminación
// Eliminar la foto del usuario si existe
if (!empty($usuario['foto']) && file_exists("fotos/usuarios/" . $usuario['foto'])) {
    unlink("fotos/usuarios/" . $usuario['foto']);
}

// Eliminar el usuario de la base de datos
$sql = "DELETE FROM usuarios WHERE id = $id";

if ($conexion->query($sql)) {
    header('Location: listar.php?action=deleted');
} else {
    header('Location: listar.php?action=error&message=' . urlencode($conexion->error));
}
exit;