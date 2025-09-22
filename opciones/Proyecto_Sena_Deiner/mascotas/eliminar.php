<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../db.php';
$id = $_GET['id'];

if ($conexion->query("DELETE FROM mascotas WHERE id_mascota=$id")) {
    header("Location: listar.php?action=deleted");
} else {
    header("Location: listar.php?action=error&message=" . urlencode($conexion->error));
}
exit;