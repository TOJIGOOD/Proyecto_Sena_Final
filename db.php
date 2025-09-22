<?php
/**
 * Configuración de la Base de Datos
 * Proyecto SENA - Animalia
 * Deiner, Silvana, Luis
 */

// Configuración de la base de datos
$servidor = "localhost";
$usuario = "root";
$password = "Animalia2025DaSjLl_";
$base_datos = "proyecto_sena"; // Base de datos donde están todos los datos

// Crear conexión
$conexion = new mysqli("localhost", "root", "Animalia2025DaSjLl_"
, "proyecto_sena");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Configurar charset para caracteres especiales
$conexion->set_charset("utf8");

// Función para ejecutar consultas de forma segura
function ejecutarConsulta($sql) {
    global $conexion;
    $resultado = $conexion->query($sql);
    if (!$resultado) {
        die("Error en la consulta: " . $conexion->error);
    }
    return $resultado;
}

// Función para obtener el último ID insertado
function obtenerUltimoId() {
    global $conexion;
    return $conexion->insert_id;
}

// Función para escapar strings (prevenir inyección SQL)
function escaparString($string) {
    global $conexion;
    return $conexion->real_escape_string($string);
}
?>