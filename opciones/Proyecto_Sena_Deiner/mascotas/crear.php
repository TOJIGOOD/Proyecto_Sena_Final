

<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../db.php';
$usuarios = $conexion->query("SELECT id, nombre FROM usuarios");

// Crear carpeta 'fotos' si no existe
if (!is_dir('fotos')) {
    mkdir('fotos', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_POST['id_usuario'];
    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];

    // Manejar la subida de la foto
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['foto']['tmp_name'];
        $nombre_foto = uniqid() . "_" . basename($_FILES['foto']['name']);
        $ruta_destino = "fotos/" . $nombre_foto;

        // Validar que sea una imagen
        $tipo_archivo = $_FILES['foto']['type'];
        $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        
        if (in_array($tipo_archivo, $tipos_permitidos)) {
            if (move_uploaded_file($tmp_name, $ruta_destino)) {
                $foto = $nombre_foto;
            } else {
                echo "<p style='color: red;'>Error al subir la imagen.</p>";
            }
        } else {
            echo "<p style='color: red;'>Tipo de archivo no permitido. Solo se permiten imágenes (JPG, PNG, GIF, WEBP).</p>";
        }
    }

    // Escapar datos para prevenir SQL injection
    $id_usuario = $conexion->real_escape_string($id_usuario);
    $nombre = $conexion->real_escape_string($nombre);
    $especie = $conexion->real_escape_string($especie);
    $raza = $conexion->real_escape_string($raza);
    $edad = $conexion->real_escape_string($edad);
    $sexo = $conexion->real_escape_string($sexo);
    $foto = $conexion->real_escape_string($foto);

    $sql = "INSERT INTO mascotas (id_usuario, nombre, especie, raza, edad, sexo, foto)
            VALUES ('$id_usuario', '$nombre', '$especie', '$raza', '$edad', '$sexo', '$foto')";

    if ($conexion->query($sql)) {
        header('Location: listar.php?action=created');
        exit;
    } else {
        header('Location: listar.php?action=error&message=' . urlencode($conexion->error));
        exit;
    }
    exit;
}
?>

<h2>Crear Nueva Mascota</h2>
<form method="post" enctype="multipart/form-data" style="max-width: 500px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
    
    <div style="margin-bottom: 15px;">
        <label><strong>Dueño:</strong></label><br>
        <select name="id_usuario" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">Seleccionar dueño...</option>
            <?php 
            $usuarios->data_seek(0); // Reiniciar el puntero del resultado
            while($u = $usuarios->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nombre']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div style="margin-bottom: 15px;">
        <label><strong>Nombre de la mascota:</strong></label><br>
        <input name="nombre" placeholder="Ej: Max, Luna, Rocky..." required 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label><strong>Especie:</strong></label><br>
        <input name="especie" placeholder="Ej: Perro, Gato, Ave..." 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label><strong>Raza:</strong></label><br>
        <input name="raza" placeholder="Ej: Labrador, Persa, Canario..." 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label><strong>Edad (años):</strong></label><br>
        <input name="edad" placeholder="Ej: 2" type="number" min="0" max="30" 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label><strong>Sexo:</strong></label><br>
        <select name="sexo" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">Seleccionar...</option>
            <option value="M">Macho</option>
            <option value="F">Hembra</option>
        </select>
    </div>

    <div style="margin-bottom: 20px;">
        <label><strong>Foto de la mascota:</strong></label><br>
        <input type="file" name="foto" accept="image/*" 
               style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        <small style="color: #666;">Formatos permitidos: JPG, PNG, GIF, WEBP (máximo 5MB)</small>
    </div>

    <div style="text-align: center; margin-top: 20px; padding: 10px;">
        <button type="submit" style="background-color: #4CAF50; color: white; padding: 15px 30px; 
                border: 2px solid #45a049; border-radius: 6px; cursor: pointer; font-size: 18px; 
                font-weight: bold; display: inline-block; min-width: 200px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
            🐾 Guardar Mascota
        </button>
    </div>
    
    <!-- Botón alternativo simple -->
    <div style="text-align: center; margin-top: 10px;">
        <input type="submit" value="GUARDAR MASCOTA" 
               style="background-color: #007bff; color: white; padding: 12px 25px; 
                      border: none; border-radius: 4px; cursor: pointer; font-size: 16px; 
                      font-weight: bold;">
    </div>
</form>