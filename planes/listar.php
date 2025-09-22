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
    <title>Gestión de Planes - Animalia</title>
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

        .header-section p {
            font-size: 1.1rem;
            opacity: 0.9;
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

        .badge {
            border-radius: 20px;
            padding: 8px 15px;
            font-weight: 500;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%) !important;
        }

        .badge.bg-info {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%) !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin: 20px 0;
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

        .notification.warning {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-section">
            <h1><i class="fas fa-clipboard-list"></i> Gestión de Planes</h1>
            <p>Administra los planes de atención para mascotas</p>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="../dashboard.php" class="btn btn-secondary me-3">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <h3 class="d-inline-block"><i class="fas fa-list"></i> Lista de Planes</h3>
            </div>
            <a href="crear.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Plan
            </a>
        </div>

        <div class="table-responsive">
            <table id="planesTable" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Plan</th>
                        <th>Descripción</th>
                        <th>Precio Mensual</th>
                        <th>Precio Anual</th>
                        <th>Tipo de Mascota</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require_once '../db.php';
                    
                    $sql = "SELECT * FROM planes ORDER BY id_plan ASC";
                    $resultado = ejecutarConsulta($sql);
                    
                    while ($fila = $resultado->fetch_assoc()) {
                        $precio_mensual = $fila['precio_mensual'] > 0 ? '$' . number_format($fila['precio_mensual'], 0, ',', '.') : 'No disponible';
                        $precio_anual = $fila['precio_anual'] > 0 ? '$' . number_format($fila['precio_anual'], 0, ',', '.') : 'No disponible';
                        
                        $tipo_badge = '';
                        switch($fila['tipo_mascota']) {
                            case 'gato':
                                $tipo_badge = '<span class="badge bg-success">Gato</span>';
                                break;
                            case 'perro':
                                $tipo_badge = '<span class="badge bg-warning">Perro</span>';
                                break;
                            case 'otro':
                                $tipo_badge = '<span class="badge bg-info">Otro</span>';
                                break;
                        }
                        
                        echo "<tr>";
                        echo "<td>{$fila['id_plan']}</td>";
                        echo "<td><strong>{$fila['nombre_plan']}</strong></td>";
                        echo "<td>" . ($fila['descripcion'] ? $fila['descripcion'] : 'Sin descripción') . "</td>";
                        echo "<td>{$precio_mensual}</td>";
                        echo "<td>{$precio_anual}</td>";
                        echo "<td>{$tipo_badge}</td>";
                        echo "<td>";
                        echo "<a href='editar.php?id={$fila['id_plan']}' class='btn btn-warning btn-sm me-2'>";
                        echo "<i class='fas fa-edit'></i> Editar";
                        echo "</a>";
                        echo "<a href='eliminar.php?id={$fila['id_plan']}' class='btn btn-danger btn-sm' ";
                        echo "onclick='return confirm(\"¿Estás seguro de eliminar este plan?\");'>";
                        echo "<i class='fas fa-trash'></i> Eliminar";
                        echo "</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#planesTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                "pageLength": 10,
                "order": [[0, "asc"]],
                "columnDefs": [
                    { "orderable": false, "targets": 6 }
                ],
                "responsive": true,
                "dom": 'Bfrtip',
                "buttons": [
                    'excel', 'pdf', 'print'
                ]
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
            showNotification('Plan creado exitosamente', 'success');
        } else if (action === 'updated') {
            showNotification('Plan actualizado exitosamente', 'success');
        } else if (action === 'deleted') {
            showNotification('Plan eliminado exitosamente', 'success');
        } else if (action === 'error') {
            showNotification('Error al procesar la solicitud', 'error');
        }
    </script>
</body>
</html>
