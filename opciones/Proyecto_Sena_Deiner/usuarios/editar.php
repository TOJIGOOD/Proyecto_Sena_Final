<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../db.php';

$id = $_GET['id'];
$usuario = $conexion->query("SELECT * FROM usuarios WHERE id = $id")->fetch_assoc();

// Crear carpeta 'fotos/usuarios' si no existe
if (!is_dir('fotos/usuarios')) {
    mkdir('fotos/usuarios', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    // Manejar la subida de la nueva foto
    $foto = $usuario['foto']; // Mantener la foto actual por defecto
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        // Eliminar la foto anterior si existe
        if (!empty($usuario['foto']) && file_exists("fotos/usuarios/" . $usuario['foto'])) {
            unlink("fotos/usuarios/" . $usuario['foto']);
        }
        
        $tmp_name = $_FILES['foto']['tmp_name'];
        $nombre_foto = uniqid() . "_" . basename($_FILES['foto']['name']);
        $ruta_destino = "fotos/usuarios/" . $nombre_foto;

        // Validar que sea una imagen
        $tipo_archivo = $_FILES['foto']['type'];
        $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        
        if (in_array($tipo_archivo, $tipos_permitidos)) {
            if (move_uploaded_file($tmp_name, $ruta_destino)) {
                $foto = $nombre_foto;
            } else {
                echo "<p style='color: red;'>Error al subir la nueva imagen.</p>";
            }
        } else {
            echo "<p style='color: red;'>Tipo de archivo no permitido. Solo se permiten imágenes (JPG, PNG, GIF, WEBP).</p>";
        }
    }

    // Escapar datos para prevenir SQL injection
    $nombre = $conexion->real_escape_string($nombre);
    $correo = $conexion->real_escape_string($correo);
    $foto = $conexion->real_escape_string($foto);

    $sql = "UPDATE usuarios SET nombre='$nombre', correo='$correo', foto='$foto' WHERE id=$id";

    if ($conexion->query($sql)) {
        header('Location: listar.php?action=updated');
        exit;
    } else {
        header('Location: listar.php?action=error&message=' . urlencode($conexion->error));
        exit;
    }
}
?>

<h2>Editar Usuario</h2>
<form method="post" enctype="multipart/form-data" style="max-width: 500px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
    
    <div style="margin-bottom: 15px;">
        <label><strong>Nombre completo:</strong></label><br>
        <input name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label><strong>Correo electrónico:</strong></label><br>
        <input name="correo" value="<?= htmlspecialchars($usuario['correo']) ?>" type="email" required 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label><strong>Foto actual:</strong></label><br>
        <?php if(!empty($usuario['foto'])): ?>
            <img src="fotos/usuarios/<?= $usuario['foto']; ?>" 
                 alt="Foto actual" 
                 style="max-width: 150px; max-height: 150px; border: 2px solid #ddd; border-radius: 8px; object-fit: cover;">
            <br><small style="color: #666;">Foto actual del usuario</small>
        <?php else: ?>
            <span style="color: #999; font-style: italic;">Sin foto</span>
        <?php endif; ?>
    </div>

    <div style="margin-bottom: 20px;">
        <label><strong>Nueva foto (opcional):</strong></label><br>
        <input type="file" name="foto" accept="image/*" 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        <small style="color: #666;">Dejar vacío para mantener la foto actual. Formatos: JPG, PNG, GIF, WEBP</small>
    </div>

    <div style="text-align: center; margin-top: 20px; padding: 10px;">
        <button type="submit" style="background-color: #ff9800; color: white; padding: 15px 30px; 
                border: 2px solid #f57c00; border-radius: 6px; cursor: pointer; font-size: 18px; 
                font-weight: bold; display: inline-block; min-width: 200px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
            ✏️ Actualizar Usuario
        </button>
    </div>
    
    <!-- Botón alternativo simple -->
    <div style="text-align: center; margin-top: 10px;">
        <input type="submit" value="ACTUALIZAR USUARIO" 
               style="background-color: #007bff; color: white; padding: 12px 25px; 
                      border: none; border-radius: 4px; cursor: pointer; font-size: 16px; 
                      font-weight: bold;">
    </div>
</form>