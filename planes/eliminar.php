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

// Verificar si el plan existe
$sql = "SELECT * FROM planes WHERE id_plan = $id";
$resultado = ejecutarConsulta($sql);
$plan = $resultado->fetch_assoc();

if (!$plan) {
    header('Location: listar.php?action=error&message=Plan no encontrado');
    exit;
}

// Eliminar el plan
$sql = "DELETE FROM planes WHERE id_plan = $id";

if (ejecutarConsulta($sql)) {
    header('Location: listar.php?action=deleted&message=Plan eliminado exitosamente');
} else {
    header('Location: listar.php?action=error&message=Error al eliminar el plan');
}
?>
