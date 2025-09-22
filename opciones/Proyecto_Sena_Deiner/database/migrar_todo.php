<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migración Completa - Animalia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        h1 {
            color: #4CAF50;
            text-align: center;
            margin-bottom: 30px;
        }
        .step {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #4CAF50;
        }
        .btn {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }
        .btn-danger {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
        }
        .btn-warning {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        }
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
        }
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-database"></i> Migración Completa del Proyecto Animalia</h1>
        
        <div class="alert alert-info">
            <strong>Información:</strong> Este proceso verificará y configurará el proyecto para usar la base de datos <code>crud_estudiantes</code> donde están todos los datos existentes.
        </div>

        <div class="step">
            <h3>Paso 1: Verificar Base de Datos</h3>
            <p>Verifica la estructura y datos en la base de datos crud_estudiantes.</p>
            <a href="verificar_crud_estudiantes.php" class="btn" target="_blank">Verificar crud_estudiantes</a>
        </div>

        <div class="step">
            <h3>Paso 2: Migrar Tabla Planes (si es necesario)</h3>
            <p>Si la tabla planes no existe en crud_estudiantes, la migra desde eps_mascotas.</p>
            <a href="migrar_planes_a_crud_estudiantes.php" class="btn" target="_blank">Migrar Planes</a>
        </div>

        <div class="step">
            <h3>Paso 3: Copiar Fotos</h3>
            <p>Copia todas las fotos de usuarios y mascotas a los directorios correctos.</p>
            <a href="copiar_fotos.php" class="btn" target="_blank">Copiar Fotos</a>
        </div>

        <div class="step">
            <h3>Paso 4: Probar CRUDs</h3>
            <p>Verifica que todos los CRUDs funcionen correctamente con los datos migrados.</p>
            <a href="../index.php" class="btn">Ir al Proyecto</a>
            <a href="../planes/listar.php" class="btn btn-warning">Probar Planes</a>
            <a href="../usuarios/listar.php" class="btn btn-warning">Probar Usuarios</a>
            <a href="../mascotas/listar.php" class="btn btn-warning">Probar Mascotas</a>
        </div>

        <div class="alert alert-warning">
            <strong>Importante:</strong> 
            <ul>
                <li>Ejecuta los pasos en orden</li>
                <li>Verifica que cada paso se complete exitosamente antes de continuar</li>
                <li>Haz una copia de seguridad de tu base de datos antes de migrar</li>
            </ul>
        </div>

        <div class="alert alert-success">
            <strong>Estado Actual:</strong>
            <ul>
                <li>✅ Base de datos configurada: crud_estudiantes</li>
                <li>✅ Funciones de base de datos creadas</li>
                <li>✅ CRUDs actualizados para usar las nuevas funciones</li>
                <li>⏳ Verificar si existe tabla planes</li>
                <li>⏳ Fotos pendientes de copiar</li>
            </ul>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="../index.php" class="btn">Volver al Inicio</a>
        </div>
    </div>
</body>
</html>
