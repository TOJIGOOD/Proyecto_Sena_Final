<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once '../db.php';

$id = $_GET['id'] ?? '';

if (!$id) {
    header('Location: listar.php?action=error&message=ID no válido');
    exit;
}

// Verificar si la veterinaria existe
$sql = "SELECT * FROM veterinarias WHERE id_veterinaria = $id";
$resultado = ejecutarConsulta($sql);
$veterinaria = $resultado->fetch_assoc();

if (!$veterinaria) {
    header('Location: listar.php?action=error&message=Veterinaria no encontrada');
    exit;
}

// Verificar si la veterinaria tiene atenciones asociadas
$sql_atenciones = "SELECT COUNT(*) as total FROM atenciones WHERE id_veterinaria = $id";
$resultado_atenciones = ejecutarConsulta($sql_atenciones);
$atenciones = $resultado_atenciones->fetch_assoc();

if ($atenciones['total'] > 0) {
    header('Location: listar.php?action=error&message=No se puede eliminar la veterinaria porque tiene ' . $atenciones['total'] . ' atención(es) asociada(s)');
    exit;
}

// Eliminar la foto de la veterinaria si existe
if (!empty($veterinaria['foto']) && file_exists("fotos/" . $veterinaria['foto'])) {
    unlink("fotos/" . $veterinaria['foto']);
}

// Eliminar la veterinaria
$sql = "DELETE FROM veterinarias WHERE id_veterinaria = $id";

if (ejecutarConsulta($sql)) {
    header('Location: listar.php?action=deleted&message=Veterinaria eliminada exitosamente');
} else {
    header('Location: listar.php?action=error&message=Error al eliminar la veterinaria');
}
?>
