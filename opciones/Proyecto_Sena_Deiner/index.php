<?php
// Incluir la conexión a la base de datos
include 'db.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animalia - Sistema de Gestión de Mascotas</title>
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

        .login-link {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .login-link:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            transform: translateY(-2px);
        }

        .hero-section {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .section-title p {
            color: #666;
            font-size: 1.2rem;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .info-card h3 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-card i {
            color: #4CAF50;
            font-size: 2rem;
        }

        .veterinaria-item {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #4CAF50;
            transition: all 0.3s ease;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .veterinaria-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .veterinaria-image {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid #4CAF50;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .veterinaria-image:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }

        .veterinaria-no-image {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 2rem;
            border: 3px solid #4CAF50;
            flex-shrink: 0;
        }

        .veterinaria-content {
            flex: 1;
        }

        .veterinaria-item h4 {
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .veterinaria-item p {
            color: #666;
            margin: 5px 0;
            font-size: 0.9rem;
        }

        .veterinaria-item i {
            color: #4CAF50;
            margin-right: 8px;
        }


        .planes-container {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .planes-container::-webkit-scrollbar {
            width: 6px;
        }

        .planes-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .planes-container::-webkit-scrollbar-thumb {
            background: #4CAF50;
            border-radius: 3px;
        }

        .planes-container::-webkit-scrollbar-thumb:hover {
            background: #45a049;
        }

        .plan-category {
            margin-bottom: 25px;
        }

        .category-title {
            color: #4CAF50;
            font-size: 1.2rem;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px;
        }

        .plan-item-compact {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            border-left: 4px solid #4CAF50;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .plan-item-compact:hover {
            background: #e9ecef;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .plan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .plan-header h5 {
            color: #333;
            margin: 0;
            font-weight: 600;
            font-size: 1rem;
        }

        .plan-type {
            background: #4CAF50;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .plan-content {
            margin-top: 10px;
        }

        .plan-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .plan-description i {
            color: #4CAF50;
            margin-right: 6px;
        }

        .plan-prices {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .price-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #555;
        }

        .price-item i {
            color: #4CAF50;
            width: 14px;
        }

        .more-plans {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            margin-top: 20px;
        }

        .more-plans p {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .more-plans i {
            color: #4CAF50;
            margin-right: 6px;
        }

        .btn-view-all {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-view-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(76, 175, 80, 0.3);
            color: white;
        }

        .stats-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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

        .cta-section {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 60px 40px;
            border-radius: 20px;
            text-align: center;
            margin-top: 60px;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .cta-btn {
            background: white;
            color: #4CAF50;
            padding: 15px 40px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,255,255,0.3);
            color: #4CAF50;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .plans-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-paw"></i>
        <h1>Animalia</h1>
            </div>
            <a href="login.php" class="login-link">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </a>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-content">
            <h1><i class="fas fa-paw"></i> Animalia</h1>
            <p>Sistema de Gestión de Mascotas y Veterinarias</p>
        </div>
    </section>

    <div class="main-container">
        <?php
        // Obtener estadísticas
        $usuarios = ejecutarConsulta("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
        $planes = ejecutarConsulta("SELECT COUNT(*) as total FROM planes")->fetch_assoc()['total'];
        $veterinarias = ejecutarConsulta("SELECT COUNT(*) as total FROM veterinarias")->fetch_assoc()['total'];
        ?>

        <div class="stats-section">
            <h3 class="section-title"><i class="fas fa-chart-bar"></i> Estadísticas del Sistema</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h4><?= $usuarios ?></h4>
                    <p>Usuarios Registrados</p>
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

        <div class="cards-grid">
            <!-- Veterinarias -->
            <div class="info-card">
                <h3><i class="fas fa-hospital"></i> Veterinarias Asociadas</h3>
                <?php
                $veterinarias_data = ejecutarConsulta("SELECT * FROM veterinarias ORDER BY nombre ASC LIMIT 5");
                while($vet = $veterinarias_data->fetch_assoc()):
                ?>
                    <div class="veterinaria-item">
                        <?php if(!empty($vet['foto'])): ?>
                            <img src="veterinarias/fotos/<?= htmlspecialchars($vet['foto']) ?>" 
                                 class="veterinaria-image" 
                                 alt="Foto de <?= htmlspecialchars($vet['nombre']) ?>">
                        <?php else: ?>
                            <div class="veterinaria-no-image">
                                <i class="fas fa-hospital"></i>
                            </div>
                        <?php endif; ?>
                        <div class="veterinaria-content">
                            <h4><?= htmlspecialchars($vet['nombre']) ?></h4>
                            <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($vet['direccion']) ?></p>
                            <p><i class="fas fa-phone"></i> <?= htmlspecialchars($vet['telefono']) ?></p>
                            <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($vet['correo']) ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Planes -->
            <div class="info-card">
                <h3><i class="fas fa-clipboard-list"></i> Planes Disponibles</h3>
                <div class="planes-container">
                    <?php
                    // Obtener total de planes
                    $total_planes = ejecutarConsulta("SELECT COUNT(*) as total FROM planes")->fetch_assoc()['total'];
                    
                    // Obtener planes organizados por tipo y precio
                    $planes_data = ejecutarConsulta("SELECT * FROM planes ORDER BY tipo_mascota ASC, precio_mensual ASC LIMIT 6");
                    $planes_array = [];
                    while($plan = $planes_data->fetch_assoc()) {
                        $planes_array[] = $plan;
                    }
                    
                    // Agrupar por tipo de mascota
                    $planes_por_tipo = [];
                    foreach($planes_array as $plan) {
                        $planes_por_tipo[$plan['tipo_mascota']][] = $plan;
                    }
                    
                    // Mostrar planes organizados
                    foreach($planes_por_tipo as $tipo => $planes_tipo):
                    ?>
                        <div class="plan-category">
                            <h4 class="category-title">
                                <i class="fas fa-paw"></i> 
                                Planes para <?= ucfirst($tipo) ?>s
                            </h4>
                            <div class="plans-grid">
                                <?php foreach($planes_tipo as $plan): ?>
                                    <div class="plan-item-compact">
                                        <div class="plan-header">
                                            <h5><?= htmlspecialchars($plan['nombre_plan']) ?></h5>
                                            <span class="plan-type"><?= ucfirst($plan['tipo_mascota']) ?></span>
                                        </div>
                                        <div class="plan-content">
                                            <p class="plan-description">
                                                <i class="fas fa-file-alt"></i> 
                                                <?= htmlspecialchars(substr($plan['descripcion'], 0, 50)) ?>
                                                <?= strlen($plan['descripcion']) > 50 ? '...' : '' ?>
                                            </p>
                                            <div class="plan-prices">
                                                <div class="price-item">
                                                    <i class="fas fa-calendar-day"></i>
                                                    <span>Mensual: $<?= number_format($plan['precio_mensual'], 0, ',', '.') ?></span>
                                                </div>
                                                <div class="price-item">
                                                    <i class="fas fa-calendar"></i>
                                                    <span>Anual: $<?= number_format($plan['precio_anual'], 0, ',', '.') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if($total_planes > 6): ?>
                        <div class="more-plans">
                            <p><i class="fas fa-info-circle"></i> Mostrando 6 de <?= $total_planes ?> planes disponibles</p>
                            <a href="login.php" class="btn-view-all">
                                <i class="fas fa-eye"></i> Ver todos los planes
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="cta-section">
            <h2><i class="fas fa-cog"></i> ¿Necesitas Gestionar el Sistema?</h2>
            <p>Accede al panel de administración para gestionar usuarios, mascotas, planes y veterinarias</p>
            <a href="login.php" class="cta-btn">
                <i class="fas fa-sign-in-alt"></i> Acceder al Dashboard
            </a>
        </div>
    </div>

    <!-- Modal para ver imagen de veterinaria -->
    <div id="modalImagen" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
        background: rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:1000;">
        <span onclick="cerrarModal()" 
              style="position:absolute; top:20px; right:30px; font-size:30px; color:white; cursor:pointer;">&times;</span>
        <img id="imagenGrande" src="" style="max-width:90%; max-height:90%; border-radius: 10px;">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Modal de imagen para veterinarias
        document.querySelectorAll('.veterinaria-image').forEach(function(img) {
            img.addEventListener('click', function() {
                document.getElementById('imagenGrande').src = this.src;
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