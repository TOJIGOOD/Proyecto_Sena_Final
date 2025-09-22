<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Veterinaria - Animalia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 20px;
            padding: 30px;
            min-height: calc(100vh - 40px);
        }

        .header-section {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .header-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-container {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
        }

        .input-group-text {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            border: none;
            border-radius: 10px 0 0 10px;
        }

        .form-control.with-icon {
            border-radius: 0 10px 10px 0;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-section">
            <h1><i class="fas fa-edit"></i> Editar Veterinaria</h1>
            <p>Modifica la información de la veterinaria seleccionada</p>
        </div>

        <div class="form-container">
            <?php
            require_once '../db.php';
            
            $id = $_GET['id'] ?? '';
            
            if (!$id) {
                echo '<div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> ID de veterinaria no válido.
                        <a href="listar.php" class="alert-link">Volver a la lista</a>
                      </div>';
                exit;
            }
            
            // Obtener datos de la veterinaria
            $sql = "SELECT * FROM veterinarias WHERE id_veterinaria = $id";
            $resultado = ejecutarConsulta($sql);
            $veterinaria = $resultado->fetch_assoc();
            
            if (!$veterinaria) {
                echo '<div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> Veterinaria no encontrada.
                        <a href="listar.php" class="alert-link">Volver a la lista</a>
                      </div>';
                exit;
            }
            
            if ($_POST) {
                $nombre = escaparString($_POST['nombre']);
                $direccion = escaparString($_POST['direccion']);
                $telefono = escaparString($_POST['telefono']);
                $correo = escaparString($_POST['correo']);
                
                // Manejar la subida de la foto
                $foto = $veterinaria['foto']; // Mantener la foto actual por defecto
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    // Crear carpeta 'fotos' si no existe
                    if (!is_dir('fotos')) {
                        mkdir('fotos', 0777, true);
                    }
                    
                    $tmp_name = $_FILES['foto']['tmp_name'];
                    $nombre_foto = uniqid() . "_" . basename($_FILES['foto']['name']);
                    $ruta_destino = "fotos/" . $nombre_foto;

                    // Validar que sea una imagen
                    $tipo_archivo = $_FILES['foto']['type'];
                    $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                    
                    if (in_array($tipo_archivo, $tipos_permitidos)) {
                        if (move_uploaded_file($tmp_name, $ruta_destino)) {
                            // Eliminar la foto anterior si existe
                            if (!empty($veterinaria['foto']) && file_exists("fotos/" . $veterinaria['foto'])) {
                                unlink("fotos/" . $veterinaria['foto']);
                            }
                            $foto = $nombre_foto;
                        } else {
                            echo "<div class='alert alert-danger' role='alert'>
                                    <i class='fas fa-exclamation-circle'></i> Error al subir la imagen.
                                  </div>";
                        }
                    } else {
                        echo "<div class='alert alert-danger' role='alert'>
                                <i class='fas fa-exclamation-circle'></i> Tipo de archivo no permitido. Solo se permiten imágenes (JPG, PNG, GIF, WEBP).
                              </div>";
                    }
                }
                
                $foto = escaparString($foto);
                
                $sql = "UPDATE veterinarias SET 
                        nombre = '$nombre',
                        direccion = '$direccion',
                        telefono = '$telefono',
                        correo = '$correo',
                        foto = '$foto'
                        WHERE id_veterinaria = $id";
                
                if (ejecutarConsulta($sql)) {
                    echo '<div class="alert alert-success" role="alert">
                            <i class="fas fa-check-circle"></i> Veterinaria actualizada exitosamente. 
                            <a href="listar.php" class="alert-link">Ver lista de veterinarias</a>
                          </div>';
                } else {
                    echo '<div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-circle"></i> Error al actualizar la veterinaria. Inténtalo de nuevo.
                          </div>';
                }
            }
            ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">
                            <i class="fas fa-hospital"></i> Nombre de la Veterinaria
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-hospital"></i>
                            </span>
                            <input type="text" class="form-control with-icon" id="nombre" name="nombre" 
                                   value="<?php echo htmlspecialchars($veterinaria['nombre']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">
                            <i class="fas fa-phone"></i> Teléfono
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-phone"></i>
                            </span>
                            <input type="tel" class="form-control with-icon" id="telefono" name="telefono" 
                                   value="<?php echo htmlspecialchars($veterinaria['telefono']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">
                        <i class="fas fa-map-marker-alt"></i> Dirección
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-map-marker-alt"></i>
                        </span>
                        <input type="text" class="form-control with-icon" id="direccion" name="direccion" 
                               value="<?php echo htmlspecialchars($veterinaria['direccion']); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">
                        <i class="fas fa-envelope"></i> Correo Electrónico
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control with-icon" id="correo" name="correo" 
                               value="<?php echo htmlspecialchars($veterinaria['correo']); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">
                        <i class="fas fa-camera"></i> Foto de la Veterinaria
                    </label>
                    <?php if (!empty($veterinaria['foto'])): ?>
                        <div class="mb-2">
                            <img src="fotos/<?= $veterinaria['foto'] ?>" 
                                 alt="Foto actual" 
                                 style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px; border: 2px solid #4CAF50;">
                            <p class="text-muted small">Foto actual</p>
                        </div>
                    <?php endif; ?>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-camera"></i>
                        </span>
                        <input type="file" class="form-control with-icon" id="foto" name="foto" 
                               accept="image/*">
                    </div>
                    <small class="form-text text-muted">Formatos permitidos: JPG, PNG, GIF, WEBP (máximo 5MB). Deja vacío para mantener la foto actual.</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="listar.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a la Lista
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar Veterinaria
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación del formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const direccion = document.getElementById('direccion').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const correo = document.getElementById('correo').value.trim();
            
            if (!nombre) {
                alert('El nombre de la veterinaria es obligatorio');
                e.preventDefault();
                return;
            }
            
            if (!direccion) {
                alert('La dirección es obligatoria');
                e.preventDefault();
                return;
            }
            
            if (!telefono) {
                alert('El teléfono es obligatorio');
                e.preventDefault();
                return;
            }
            
            if (!correo) {
                alert('El correo electrónico es obligatorio');
                e.preventDefault();
                return;
            }
            
            // Validar formato de email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(correo)) {
                alert('Por favor ingresa un correo electrónico válido');
                e.preventDefault();
                return;
            }
        });

        // Formatear teléfono mientras se escribe
        document.getElementById('telefono').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.length <= 3) {
                    value = value;
                } else if (value.length <= 6) {
                    value = value.slice(0, 3) + '-' + value.slice(3);
                } else {
                    value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                }
            }
            e.target.value = value;
        });
    </script>
</body>
</html>
