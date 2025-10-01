<?php include 'db.php'; ?>
<?php
$error = '';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Obtener usuario
$stmt = $conn->prepare("SELECT id, nombres, apellidos, telefono, email FROM usuarios WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
if (!$user) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres = trim($_POST['nombres'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validaciones
    if ($nombres === '' || $apellidos === '' || $email === '') {
        $error = 'Complete los campos obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email con formato inválido.';
    } elseif ($telefono !== '' && !preg_match('/^[0-9\+\-\s]{6,20}$/', $telefono)) {
        $error = 'Teléfono inválido.';
    } else {
        // Comprobar email duplicado en otro registro
        $chk = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id <> ? LIMIT 1");
        $chk->bind_param('si', $email, $id);
        $chk->execute();
        $chk->store_result();
        if ($chk->num_rows > 0) {
            $error = 'El email pertenece a otro usuario.';
        } else {
            $chk->close();
            $upd = $conn->prepare("UPDATE usuarios SET nombres = ?, apellidos = ?, telefono = ?, email = ? WHERE id = ?");
            $upd->bind_param('ssssi', $nombres, $apellidos, $telefono, $email, $id);
            if ($upd->execute()) {
                echo "<script>alert('Usuario actualizado con éxito'); window.location='index.php';</script>";
                exit;
            } else {
                $error = 'Error al actualizar: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Editar Usuario</h2>
    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form action="" method="POST">
        <label>Nombres:<br><input type="text" name="nombres" required maxlength="100" value="<?php echo htmlspecialchars($_POST['nombres'] ?? $user['nombres']); ?>"></label><br>
        <label>Apellidos:<br><input type="text" name="apellidos" required maxlength="100" value="<?php echo htmlspecialchars($_POST['apellidos'] ?? $user['apellidos']); ?>"></label><br>
        <label>Teléfono:<br><input type="text" name="telefono" pattern="[0-9\+\-\s]{6,20}" value="<?php echo htmlspecialchars($_POST['telefono'] ?? $user['telefono']); ?>"></label><br>
        <label>Email:<br><input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']); ?>"></label><br>
        <button type="submit" class="btn">Actualizar</button>
    </form>
    <br><a href="index.php">⬅ Volver</a>
</body>
</html>
