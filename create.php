<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);

    if (!empty($nombre) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO estudiantes (nombre, email, telefono) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $email, $telefono);
        if ($stmt->execute()) {
            header("Location: inicio.php");
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Datos inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Estudiante</title>
    <link rel="stylesheet" href="recursos/style.css">
</head>
<body>
    <div class="container">
    <h1>Agregar Estudiante</h1>

    <?php if (!empty($error)): ?>
        <div style="background:#dc3545;color:white;padding:10px;border-radius:5px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="text" name="telefono" placeholder="Teléfono">
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="inicio.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>
