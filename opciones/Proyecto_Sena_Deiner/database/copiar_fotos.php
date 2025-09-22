<?php
/**
 * Script para copiar fotos de usuarios y mascotas
 */

echo "<h2>Copiando fotos de usuarios y mascotas</h2>";

// Crear directorios si no existen
if (!is_dir('../usuarios/fotos/usuarios')) {
    mkdir('../usuarios/fotos/usuarios', 0777, true);
    echo "<p style='color: green;'>✅ Directorio usuarios/fotos/usuarios creado</p>";
}

if (!is_dir('../mascotas/fotos')) {
    mkdir('../mascotas/fotos', 0777, true);
    echo "<p style='color: green;'>✅ Directorio mascotas/fotos creado</p>";
}

// Copiar fotos de usuarios
echo "<h3>Copiando fotos de usuarios...</h3>";
$fotos_usuarios = glob('../usuarios/fotos/usuarios/*');
$fotos_copiadas_usuarios = 0;

foreach ($fotos_usuarios as $foto) {
    $nombre_archivo = basename($foto);
    $destino = '../usuarios/fotos/usuarios/' . $nombre_archivo;
    
    if (copy($foto, $destino)) {
        $fotos_copiadas_usuarios++;
        echo "<p style='color: green;'>✅ Copiada: $nombre_archivo</p>";
    } else {
        echo "<p style='color: red;'>❌ Error copiando: $nombre_archivo</p>";
    }
}

echo "<p>Fotos de usuarios copiadas: <strong>$fotos_copiadas_usuarios</strong></p>";

// Copiar fotos de mascotas
echo "<h3>Copiando fotos de mascotas...</h3>";
$fotos_mascotas = glob('../mascotas/fotos/*');
$fotos_copiadas_mascotas = 0;

foreach ($fotos_mascotas as $foto) {
    $nombre_archivo = basename($foto);
    $destino = '../mascotas/fotos/' . $nombre_archivo;
    
    if (copy($foto, $destino)) {
        $fotos_copiadas_mascotas++;
        echo "<p style='color: green;'>✅ Copiada: $nombre_archivo</p>";
    } else {
        echo "<p style='color: red;'>❌ Error copiando: $nombre_archivo</p>";
    }
}

echo "<p>Fotos de mascotas copiadas: <strong>$fotos_copiadas_mascotas</strong></p>";

echo "<br><p style='color: green; font-weight: bold;'>✅ Proceso de copia de fotos completado</p>";
echo "<br><a href='../index.php'>Volver al inicio</a>";
?>
