<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Animalia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo i {
            font-size: 2.5rem;
        }

        .logo h1 {
            font-size: 2rem;
            font-weight: 600;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info span {
            font-size: 1.1rem;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            transform: translateY(-2px);
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .welcome-section h2 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .welcome-section p {
            color: #666;
            font-size: 1.2rem;
            margin-bottom: 40px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .action-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
        }

        .action-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .action-card i {
            font-size: 3rem;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        .action-card h3 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .action-card p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .action-btn {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
            color: white;
        }

        .stats-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        .stats-title {
            text-align: center;
            color: #333;
            font-size: 2rem;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .stat-card {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .stat-card i {
            font-size: 2.5rem;
            color: #4CAF50;
            margin-bottom: 15px;
        }

        .stat-card h4 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .stat-card p {
            color: #666;
            margin: 0;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
            }

            .welcome-section h2 {
                font-size: 2rem;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-paw"></i>
                <h1>Animalia Dashboard</h1>
            </div>
            <div class="user-info">
                <span><i class="fas fa-user"></i> Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></span>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </header>

    <div class="main-container">
        <div class="welcome-section">
            <h2><i class="fas fa-tachometer-alt"></i> Panel de Administración</h2>
            <p>Gestiona todos los aspectos de tu sistema de mascotas</p>
        </div>

        <div class="quick-actions">
            <div class="action-card">
                <i class="fas fa-users"></i>
                <h3>Usuarios</h3>
                <p>Gestiona los usuarios del sistema, sus datos personales y permisos de acceso</p>
                <a href="usuarios/listar.php" class="action-btn">Gestionar Usuarios</a>
            </div>

            <div class="action-card">
                <i class="fas fa-paw"></i>
                <h3>Mascotas</h3>
                <p>Administra las mascotas registradas, sus datos médicos y historial</p>
                <a href="mascotas/listar.php" class="action-btn">Gestionar Mascotas</a>
            </div>

            <div class="action-card">
                <i class="fas fa-clipboard-list"></i>
                <h3>Planes</h3>
                <p>Configura los planes de atención médica y servicios disponibles</p>
                <a href="planes/listar.php" class="action-btn">Gestionar Planes</a>
            </div>

            <div class="action-card">
                <i class="fas fa-hospital"></i>
                <h3>Veterinarias</h3>
                <p>Gestiona las veterinarias asociadas y sus datos de contacto</p>
                <a href="veterinarias/listar.php" class="action-btn">Gestionar Veterinarias</a>
            </div>
        </div>

        <?php
        // Obtener estadísticas de la base de datos
        include 'db.php';
        
        $usuarios = ejecutarConsulta("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
        $mascotas = ejecutarConsulta("SELECT COUNT(*) as total FROM mascotas")->fetch_assoc()['total'];
        $planes = ejecutarConsulta("SELECT COUNT(*) as total FROM planes")->fetch_assoc()['total'];
        $veterinarias = ejecutarConsulta("SELECT COUNT(*) as total FROM veterinarias")->fetch_assoc()['total'];
        ?>

        <div class="stats-section">
            <h3 class="stats-title"><i class="fas fa-chart-bar"></i> Estadísticas del Sistema</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h4><?= $usuarios ?></h4>
                    <p>Usuarios Registrados</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-paw"></i>
                    <h4><?= $mascotas ?></h4>
                    <p>Mascotas Registradas</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clipboard-list"></i>
                    <h4><?= $planes ?></h4>
                    <p>Planes Disponibles</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-hospital"></i>
                    <h4><?= $veterinarias ?></h4>
                    <p>Veterinarias Asociadas</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
