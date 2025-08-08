<?php
include 'conexion.php';

$id = $_GET['id'] ?? null;
if (!$id) { die("ID no válido."); }

$stmt = $conn->prepare("SELECT * FROM estudiantes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$estudiante = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);

    if (!empty($nombre) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("UPDATE estudiantes SET nombre=?, email=?, telefono=? WHERE id=?");
        $stmt->bind_param("sssi", $nombre, $email, $telefono, $id);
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
    <title>Editar Estudiante</title>
    <link rel="stylesheet" href="recursos/style.css">
</head>
<body>
    <div class="container">
    <h1>Editar Estudiante</h1>

    <?php if (!empty($error)): ?>
        <div style="background:#dc3545;color:white;padding:10px;border-radius:5px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nombre" value="<?= htmlspecialchars($estudiante['nombre']) ?>" required>
        <input type="email" name="email" value="<?= htmlspecialchars($estudiante['email']) ?>" required>
        <input type="text" name="telefono" value="<?= htmlspecialchars($estudiante['telefono']) ?>">
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-warning">Actualizar</button>
            <a href="inicio.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>
