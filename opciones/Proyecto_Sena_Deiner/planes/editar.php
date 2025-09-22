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
    <title>Editar Plan - Animalia</title>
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

        .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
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
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-section">
            <h1><i class="fas fa-edit"></i> Editar Plan</h1>
            <p>Modifica la información del plan seleccionado</p>
        </div>

        <div class="form-container">
            <?php
            require_once '../db.php';
            
            $id = $_GET['id'] ?? '';
            
            if (!$id) {
                echo '<div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> ID de plan no válido.
                        <a href="listar.php" class="alert-link">Volver a la lista</a>
                      </div>';
                exit;
            }
            
            // Obtener datos del plan
            $sql = "SELECT * FROM planes WHERE id_plan = $id";
            $resultado = ejecutarConsulta($sql);
            $plan = $resultado->fetch_assoc();
            
            if (!$plan) {
                echo '<div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> Plan no encontrado.
                        <a href="listar.php" class="alert-link">Volver a la lista</a>
                      </div>';
                exit;
            }
            
            if ($_POST) {
                $nombre_plan = escaparString($_POST['nombre_plan']);
                $descripcion = escaparString($_POST['descripcion']);
                $precio_mensual = floatval($_POST['precio_mensual']);
                $precio_anual = floatval($_POST['precio_anual']);
                $tipo_mascota = escaparString($_POST['tipo_mascota']);
                
                $sql = "UPDATE planes SET 
                        nombre_plan = '$nombre_plan',
                        descripcion = '$descripcion',
                        precio_mensual = $precio_mensual,
                        precio_anual = $precio_anual,
                        tipo_mascota = '$tipo_mascota'
                        WHERE id_plan = $id";
                
                if (ejecutarConsulta($sql)) {
                    echo '<div class="alert alert-success" role="alert">
                            <i class="fas fa-check-circle"></i> Plan actualizado exitosamente. 
                            <a href="listar.php" class="alert-link">Ver lista de planes</a>
                          </div>';
                } else {
                    echo '<div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-circle"></i> Error al actualizar el plan. Inténtalo de nuevo.
                          </div>';
                }
            }
            ?>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre_plan" class="form-label">
                            <i class="fas fa-tag"></i> Nombre del Plan
                        </label>
                        <input type="text" class="form-control" id="nombre_plan" name="nombre_plan" 
                               value="<?php echo htmlspecialchars($plan['nombre_plan']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="tipo_mascota" class="form-label">
                            <i class="fas fa-paw"></i> Tipo de Mascota
                        </label>
                        <select class="form-select" id="tipo_mascota" name="tipo_mascota" required>
                            <option value="">Selecciona un tipo</option>
                            <option value="gato" <?php echo $plan['tipo_mascota'] == 'gato' ? 'selected' : ''; ?>>Gato</option>
                            <option value="perro" <?php echo $plan['tipo_mascota'] == 'perro' ? 'selected' : ''; ?>>Perro</option>
                            <option value="otro" <?php echo $plan['tipo_mascota'] == 'otro' ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">
                        <i class="fas fa-align-left"></i> Descripción
                    </label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" 
                              placeholder="Describe los servicios incluidos en este plan..."><?php echo htmlspecialchars($plan['descripcion']); ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="precio_mensual" class="form-label">
                            <i class="fas fa-calendar-day"></i> Precio Mensual ($)
                        </label>
                        <input type="number" class="form-control" id="precio_mensual" name="precio_mensual" 
                               step="0.01" min="0" value="<?php echo $plan['precio_mensual']; ?>" placeholder="0.00">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="precio_anual" class="form-label">
                            <i class="fas fa-calendar-alt"></i> Precio Anual ($)
                        </label>
                        <input type="number" class="form-control" id="precio_anual" name="precio_anual" 
                               step="0.01" min="0" value="<?php echo $plan['precio_anual']; ?>" placeholder="0.00">
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="listar.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a la Lista
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar Plan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación del formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre_plan').value.trim();
            const tipo = document.getElementById('tipo_mascota').value;
            const precioMensual = parseFloat(document.getElementById('precio_mensual').value);
            const precioAnual = parseFloat(document.getElementById('precio_anual').value);
            
            if (!nombre) {
                alert('El nombre del plan es obligatorio');
                e.preventDefault();
                return;
            }
            
            if (!tipo) {
                alert('Debes seleccionar un tipo de mascota');
                e.preventDefault();
                return;
            }
            
            if (precioMensual < 0 || precioAnual < 0) {
                alert('Los precios no pueden ser negativos');
                e.preventDefault();
                return;
            }
        });

        // Auto-calcular precio anual basado en mensual
        document.getElementById('precio_mensual').addEventListener('input', function() {
            const precioMensual = parseFloat(this.value);
            if (precioMensual > 0) {
                const precioAnual = precioMensual * 12;
                document.getElementById('precio_anual').value = precioAnual.toFixed(2);
            }
        });
    </script>
</body>
</html>
