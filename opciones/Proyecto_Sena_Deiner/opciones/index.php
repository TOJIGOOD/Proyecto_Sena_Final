<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EPS mascotas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <h1 class="titulo_web">Animalia: EPS para mascotas</h1>
        <ul class="nav__lista">
            <li class="nav__item">
                <a href="" class="nav__link"> Inicio </a>
            </li>
            <li class="nav__item">
                <a href="que_ofrecemos.html" class="nav__link"> ¿Que ofrecemos? </a>
            </li>
            <li class="nav__item">
                <button class="nav__link link--log_in" onclick="document.getElementById('contenido').src='mascotas/listar.php'"> Mascotas </button>
            </li>
            <li class="nav__item">
                <a href="" class="nav__link"> Contáctanos </a>
            </li>
            <li class="nav__element">
                <button class="nav__link link__log_in" onclick="document.getElementById('contenido').src='usuarios/listar.php'"> Iniciar Sesion </button>
            </li>
        </ul>
    </header>
    <div class="logo_nav-container">
        <img src="logo.jpeg" class="logo_nav">
    </div>
    <section>
        <iframe id="contenido" name="contenido" src="" frameborder="0"></iframe>
    </section>
    <footer>
        <p>Proyecto SENA &copy; 2025</p>
    </footer>
</body>
</html>