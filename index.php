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
            max-width: 1800px;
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
            margin-right: 350px;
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
            padding: 50px 0;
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
            display: flex;
            flex-direction: column;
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
        .carrusel {
            position: relative;
            max-width: 100%;
            height: 300px;
            overflow: hidden;
            background-color: black;
        }
        .carrusel{
            width: 100%;
            max-width: 100%;
        }
        .carrusel img.active {
            display: block;
            animation: fade 1.5s;
        }
        .carrusel img {
            width: 70vw !important;
            max-width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;
            margin: 0 auto;
        }


        @keyframes fade {
            from { opacity: 0.4; }
            to { opacity: 1; }
        }

        /* Botones del carrusel */
        .prev, .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0,0,0,0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            font-size: 18px;
            border-radius: 5px;
            transition: background 0.3s;
            z-index: 2;
        }

        .prev:hover, .next:hover {
            background-color: rgba(0,0,0,0.8);
        }

        .prev { left: 10px; }
        .next { right: 10px; }

        /* Indicadores de puntos */
        .dots {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            z-index: 2;
        }

        .dot {
            height: 12px;
            width: 12px;
            margin: 0 5px;
            background-color: rgba(255,255,255,0.7);
            border-radius: 50%;
            display: inline-block;
            cursor: pointer;
            transition: background 0.3s;
        }

        .dot.active {
            background-color: #ff6600;
        }

    /* Fondo oscuro */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(3px);
        animation: fadeIn 0.3s ease-in-out;
    }

    /* Caja del modal */
    .modal-content {
        background: #fff;
        margin: 5% auto;
        padding: 25px;
        border-radius: 16px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0px 10px 30px rgba(0,0,0,0.3);
        animation: slideIn 0.3s ease-in-out;
        position: relative;
        font-family: "Segoe UI", sans-serif;
    }

    /* Botón de cerrar */
    .close {
        position: absolute;
        top: 15px;
        right: 20px;
        color: #555;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
    }
    .close:hover {
        color: #e63946;
    }

    /* Imagen */
    .modal-content img {
        width: 100%;
        max-width: 350px;
        border-radius: 12px;
        display: block;
        margin: 0 auto 20px auto;
        box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
    }

    /* Títulos */
    .modal-content h2 {
        color: #2e7d32; /* Verde principal */
        margin-bottom: 10px;
        text-align: center;
    }
    .modal-content p {
        margin: 10px 0;
        line-height: 1.5;
        color: #333;
    }

    /* Precios */
    .plan-prices {
        margin-top: 15px;
        padding: 10px;
        border-radius: 10px;
        background: #f5fef5;
        border: 1px solid #c8e6c9;
    }
    .plan-prices .price-item {
        margin: 5px 0;
        color: #2e7d32;
        font-weight: bold;
    }

    /* Animaciones */
    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }
    @keyframes slideIn {
        from {transform: translateY(-30px); opacity:0;}
        to {transform: translateY(0); opacity:1;}
    }

    /* Modal más grande */
    .modal-large {
        max-width: 900px; /* más ancho que el modal normal */
        width: 95%;
        padding: 30px;
    }
    .modal-large h2 {
        text-align: center;
        color: #2e7d32;
        margin-bottom: 20px;
    }
    .all-plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    .all-plans-item {
        background: #f9fff9;
        border: 1px solid #c8e6c9;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0px 5px 10px rgba(0,0,0,0.1);
    }
    .all-plans-item h4 {
        margin-top: 0;
        color: #2e7d32;
    }


    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <img class="fas fa-paw" src="animalia.png" width="100px" height="70px">
            <h1>Animalia</h1>
            </div>
            
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-content">
            <h1><i class="fas fa-paw"></i> Animalia</h1>
            <p>Sistema de Gestión de Mascotas y Veterinarias</p>
        </div>
    </section>

    <div class="carrusel">
        <img src="imagenes_carrusel/Gato1.webp" class="active" alt="Gato" height="50px">
        <img src="imagenes_carrusel/gatocurioso1.png" alt="Gato curioso">
        <img src="imagenes_carrusel/loro1.png" alt="Loro" width="100px">
        <img src="imagenes_carrusel/perrofeliz.webp" alt="Perro feliz">
        <img src="imagenes_carrusel/conejo1.webp" alt="White rabbit sitting calmly on green grass, surrounded by soft sunlight in a peaceful outdoor setting">

        <button class="prev" onclick="cambiarSlide(-1)">&#10094;</button>
        <button class="next" onclick="cambiarSlide(1)">&#10095;</button>

        <!-- Indicadores -->
        <div class="dots">
            <span class="dot active" onclick="irASlide(0)"></span>
            <span class="dot" onclick="irASlide(1)"></span>
            <span class="dot" onclick="irASlide(2)"></span>
            <span class="dot" onclick="irASlide(3)"></span>
            <span class="dot" onclick="irASlide(4)"></span>
        </div>
    </div>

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
                        <div class="plan-item-compact" 
                            data-descripcion="<?= htmlspecialchars($plan['descripcion']) ?>">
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
                <button type="button" id="btn-view-all" class="btn-view-all">
                    <i class="fas fa-eye"></i> Ver todos los planes
                </button>
            </div>
        <?php endif; ?>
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
    
    <!-- Modal -->
        </div> <!-- cierre de .cards-grid u otro contenedor -->
    
    <!-- Modal -->
    <div id="infoModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
        <div id="modal-body">
            <!-- Aquí se cargará el contenido dinámico -->
        </div>
        </div>
    </div>
            <!-- Modal grande para todos los planes -->
    <div id="allPlansModal" class="modal">
        <div class="modal-content modal-large">
            <span class="close-all">&times;</span>
            <div id="all-plans-body">
            <!-- Aquí se cargarán todos los planes -->
            </div>
        </div>
    </div>


</body>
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
        let index = 0;
        const images = document.querySelectorAll(".carrusel img");
        const dots = document.querySelectorAll(".dot");
        let autoSlide = setInterval(showSlide, 3000);

        function showSlide() {
            cambiarImagen(index + 1);
        }

        function cambiarSlide(n) {
            cambiarImagen(index + n);
        }

        function irASlide(n) {
            cambiarImagen(n);
        }

        function cambiarImagen(n) {
            clearInterval(autoSlide); // Pausar automático
            images.forEach(img => img.classList.remove("active"));
            dots.forEach(dot => dot.classList.remove("active"));

            index = (n + images.length) % images.length;
            images[index].classList.add("active");
            dots[index].classList.add("active");

            autoSlide = setInterval(showSlide, 3000); // Reiniciar automático
        }
        function abrirModal() {
            document.getElementById('modalLogin').style.display = 'block';
        }
        function cerrarModal() {
            document.getElementById('modalLogin').style.display = 'none';
        }
        // Cierra el modal si se hace clic fuera del contenido
        window.onclick = function(event) {
            var modal = document.getElementById('modalLogin');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }


    document.addEventListener("DOMContentLoaded", function() {
        const modal = document.getElementById("infoModal");
        const modalBody = document.getElementById("modal-body");
        const closeBtn = document.querySelector(".close");

    // Cerrar modal
    closeBtn.onclick = function() {
        modal.style.display = "none";
    }
    window.onclick = function(event) {
        if (event.target == modal) {
        modal.style.display = "none";
        }
    }

    // Veterinarias
    document.querySelectorAll(".veterinaria-item").forEach(item => {
        item.addEventListener("click", function() {
        const nombre = this.querySelector("h4").innerText;
        const direccion = this.querySelector("p:nth-child(2)").innerText;
        const telefono = this.querySelector("p:nth-child(3)").innerText;
        const correo = this.querySelector("p:nth-child(4)").innerText;
        const imagen = this.querySelector("img")?.src || "https://via.placeholder.com/150";

        modalBody.innerHTML = `
            <h2>${nombre}</h2>
            <img src="${imagen}" alt="${nombre}">
            <p><strong>Dirección:</strong> ${direccion}</p>
            <p><strong>Teléfono:</strong> ${telefono}</p>
            <p><strong>Correo:</strong> ${correo}</p>
        `;
        modal.style.display = "block";
        });
    });

    // Planes
    document.querySelectorAll(".plan-item-compact").forEach(item => {
        item.addEventListener("click", function() {
        const titulo = this.querySelector("h5").innerText;
        const tipo = this.querySelector(".plan-type").innerText;
        const descripcion = this.dataset.descripcion; // usamos la descripción completa
        const precios = this.querySelector(".plan-prices").innerHTML;

        const imagen = (tipo.toLowerCase().includes("gato")) 
            ? "img/gato.png" 
            : "img/perro.png";

        modalBody.innerHTML = `
            <h2>${titulo} (${tipo})</h2>
            <img src="${imagen}" alt="${tipo}">
            <p><strong>Descripción:</strong> ${descripcion}</p>
            <div class="plan-prices">${precios}</div>
        `;
        modal.style.display = "block";
        });
    });
    });

    document.addEventListener("DOMContentLoaded", function() {
    const allPlansModal = document.getElementById("allPlansModal");
    const allPlansBody = document.getElementById("all-plans-body");
    const closeAllBtn = document.querySelector(".close-all");
    const viewAllBtn = document.getElementById("btn-view-all");

    // Cerrar modal
    closeAllBtn.onclick = function() {
        allPlansModal.style.display = "none";
    }
    window.onclick = function(event) {
        if (event.target == allPlansModal) {
        allPlansModal.style.display = "none";
        }
    }

    // Abrir modal con todos los planes
    if (viewAllBtn) {
        viewAllBtn.addEventListener("click", function() {
        fetch("obtener_todos_planes.php")
            .then(response => response.text())
            .then(data => {
            allPlansBody.innerHTML = `
                <h2>Todos los planes disponibles</h2>
                <div class="all-plans-grid">
                ${data}
                </div>
            `;
            allPlansModal.style.display = "block";
            });
        });
    }
    });

    </script>
</body>
</html>