<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../db.php';

$id_mascota = $_GET['id'];
$mascota = $conexion->query("SELECT * FROM mascotas WHERE id_mascota = $id_mascota")->fetch_assoc();
$usuarios = $conexion->query("SELECT id, nombre FROM usuarios");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_POST['id_usuario'];
    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];

    if ($conexion->query("UPDATE mascotas SET id_usuario='$id_usuario', nombre='$nombre', especie='$especie', raza='$raza', edad='$edad', sexo='$sexo' WHERE id_mascota=$id_mascota")) {
        header('Location: listar.php?action=updated');
        exit;
    } else {
        header('Location: listar.php?action=error&message=' . urlencode($conexion->error));
        exit;
    }
}
?>

<h2>Editar Mascota</h2>
<form method="post">
    <label>Dueño:</label><br>
    <select name="id_usuario" required>
        <?php while($u = $usuarios->fetch_assoc()): ?>
            <option value="<?= $u['id'] ?>" <?= $u['id'] == $mascota['id_usuario'] ? 'selected' : '' ?>><?= $u['nombre'] ?></option>
        <?php endwhile; ?>
    </select><br><br>
    <input name="nombre" value="<?= $mascota['nombre'] ?>" required><br><br>
    <input name="especie" value="<?= $mascota['especie'] ?>"><br><br>
    <input name="raza" value="<?= $mascota['raza'] ?>"><br><br>
    <input name="edad" type="number" value="<?= $mascota['edad'] ?>"><br><br>
    <label>Sexo:</label>
    <select name="sexo">
        <option value="M" <?= $mascota['sexo'] == 'M' ? 'selected' : '' ?>>Macho</option>
        <option value="F" <?= $mascota['sexo'] == 'F' ? 'selected' : '' ?>>Hembra</option>
    </select><br><br>
    <button type="submit">Actualizar</button>
</form>