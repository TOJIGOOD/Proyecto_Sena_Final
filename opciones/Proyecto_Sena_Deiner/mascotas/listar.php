<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Mascotas - Animalia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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

        .btn-primary {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            border: none;
            border-radius: 20px;
            padding: 8px 15px;
            transition: all 0.3s ease;
        }

        .btn-danger {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            border: none;
            border-radius: 20px;
            padding: 8px 15px;
            transition: all 0.3s ease;
        }

        .btn-warning:hover, .btn-danger:hover {
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
            color: white;
            text-decoration: none;
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .table thead {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .table thead th {
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(76, 175, 80, 0.05);
            transform: scale(1.01);
        }

        .pet-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid #4CAF50;
        }

        .pet-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }

        .no-photo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 24px;
        }

        .badge {
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 500;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%) !important;
        }

        .badge.bg-info {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%) !important;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            animation: slideInRight 0.5s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .notification.success {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .notification.error {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            color: white;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 20px;
            border: 2px solid #e0e0e0;
            padding: 8px 15px;
            transition: all 0.3s ease;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-section">
            <h1><i class="fas fa-paw"></i> Gestión de Mascotas</h1>
            <p>Administra las mascotas registradas en el sistema</p>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="../dashboard.php" class="btn btn-secondary me-3">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <h3 class="d-inline-block"><i class="fas fa-list"></i> Lista de Mascotas</h3>
            </div>
            <a href="crear.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Mascota
            </a>
        </div>

        <div class="table-responsive">
            <table id="mascotasTable" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Especie</th>
                        <th>Raza</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Dueño</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../db.php';
                    $resultado = ejecutarConsulta("SELECT m.*, u.nombre AS dueño FROM mascotas m LEFT JOIN usuarios u ON m.id_usuario = u.id ORDER BY m.id_mascota ASC");
                    while($fila = $resultado->fetch_assoc()): 
                        $especie_badge = '';
                        switch($fila['especie']) {
                            case 'perro':
                                $especie_badge = '<span class="badge bg-success">Perro</span>';
                                break;
                            case 'gato':
                                $especie_badge = '<span class="badge bg-info">Gato</span>';
                                break;
                            default:
                                $especie_badge = '<span class="badge bg-warning">' . ucfirst($fila['especie']) . '</span>';
                                break;
                        }
                    ?>
                        <tr>
                            <td><strong><?= $fila['id_mascota'] ?></strong></td>
                            <td>
                                <?php if(!empty($fila['foto'])): ?>
                                    <img src="fotos/<?= $fila['foto']; ?>" 
                                         class="pet-avatar" 
                                         data-src="fotos/<?= $fila['foto']; ?>" 
                                         alt="Foto de <?= htmlspecialchars($fila['nombre']); ?>">
                                <?php else: ?>
                                    <div class="no-photo">
                                        <i class="fas fa-paw"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($fila['nombre']) ?></strong></td>
                            <td><?= $especie_badge ?></td>
                            <td><?= htmlspecialchars($fila['raza']) ?></td>
                            <td><?= $fila['edad'] ?> años</td>
                            <td><?= ucfirst($fila['sexo']) ?></td>
                            <td><?= $fila['dueño'] ? htmlspecialchars($fila['dueño']) : 'Sin dueño' ?></td>
                            <td>
                                <a href="editar.php?id=<?= $fila['id_mascota'] ?>" class="btn btn-warning btn-sm me-2">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <a href="eliminar.php?id=<?= $fila['id_mascota'] ?>" class="btn btn-danger btn-sm" 
                                   onclick="return confirm('¿Estás seguro de eliminar esta mascota?');">
                                    <i class="fas fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para ver imagen -->
    <div id="modalImagen" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
        background: rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:1000;">
        <span onclick="cerrarModal()" 
              style="position:absolute; top:20px; right:30px; font-size:30px; color:white; cursor:pointer;">&times;</span>
        <img id="imagenGrande" src="" style="max-width:90%; max-height:90%; border-radius: 10px;">
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#mascotasTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                "pageLength": 10,
                "order": [[0, "asc"]],
                "columnDefs": [
                    { "orderable": false, "targets": [1, 8] }
                ],
                "responsive": true
            });
        });

        // Función para mostrar notificaciones
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <div class="d-flex align-items-center p-3">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Mostrar notificación si hay parámetros en la URL
        const urlParams = new URLSearchParams(window.location.search);
        const action = urlParams.get('action');
        
        if (action === 'created') {
            showNotification('Mascota registrada exitosamente', 'success');
        } else if (action === 'updated') {
            showNotification('Mascota actualizada exitosamente', 'success');
        } else if (action === 'deleted') {
            showNotification('Mascota eliminada exitosamente', 'success');
        } else if (action === 'error') {
            showNotification('Error al procesar la solicitud', 'error');
        }

        // Modal de imagen
        document.querySelectorAll('.pet-avatar').forEach(function(img) {
            img.addEventListener('click', function() {
                var src = this.getAttribute('data-src');
                document.getElementById('imagenGrande').src = src;
                document.getElementById('modalImagen').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        });

        function cerrarModal() {
            document.getElementById('modalImagen').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('click', function(e) {
            if (e.target.id === 'modalImagen') {
                cerrarModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarModal();
            }
        });
    </script>
</body>
</html>

<div id="modalImagen" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
    background: rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:1000;">
  <span onclick="cerrarModal()" 
        style="position:absolute; top:20px; right:30px; font-size:30px; color:white; cursor:pointer;">&times;</span>
  <img id="imagenGrande" src="" style="max-width:90%; max-height:90%;">
</div>

<script>
  // Esperar a que el DOM esté completamente cargado
  document.addEventListener('DOMContentLoaded', function() {
    // Abre el modal al hacer click en la imagen
    document.querySelectorAll('.img-thumb').forEach(function(img) {
      img.addEventListener('click', function() {
        var src = this.getAttribute('data-src');
        console.log('Click en imagen, src:', src); // Para debug
        document.getElementById('imagenGrande').src = src;
        document.getElementById('modalImagen').style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Prevenir scroll
      });
    });
  });

  // Cierra el modal
  function cerrarModal() {
    document.getElementById('modalImagen').style.display = 'none';
    document.body.style.overflow = 'auto'; // Restaurar scroll
  }

  // Cerrar modal al hacer clic fuera de la imagen
  document.addEventListener('click', function(e) {
    if (e.target.id === 'modalImagen') {
      cerrarModal();
    }
  });

  // Cerrar modal con tecla ESC
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      cerrarModal();
    }
  });
</script>