<?php include 'db.php'; ?>
<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres = trim($_POST['nombres'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validaciones basicas servidor
    if ($nombres === '' || $apellidos === '' || $email === '') {
        $error = 'Complete los campos obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email con formato inválido.';
    } elseif ($telefono !== '' && !preg_match('/^[0-9\+\-\s]{6,20}$/', $telefono)) {
        $error = 'Teléfono inválido.';
    } else {
        // Comprobar email duplicado
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'El email ya está registrado.';
        } else {
            $stmt->close();
            $ins = $conn->prepare("INSERT INTO usuarios (nombres, apellidos, telefono, email) VALUES (?, ?, ?, ?)"); 
            $ins->bind_param('ssss', $nombres, $apellidos, $telefono, $email);
            if ($ins->execute()) {
                echo "<script>alert('Usuario creado con éxito'); window.location='index.php';</script>";
                exit;
            } else {
                $error = 'Error al insertar: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Nuevo Usuario</h2>
    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form action="" method="POST">
        <label>Nombres:<br><input type="text" name="nombres" required maxlength="100" value="<?php echo htmlspecialchars($_POST['nombres'] ?? ''); ?>"></label><br>
        <label>Apellidos:<br><input type="text" name="apellidos" required maxlength="100" value="<?php echo htmlspecialchars($_POST['apellidos'] ?? ''); ?>"></label><br>
        <label>Teléfono:<br><input type="text" name="telefono" pattern="[0-9\+\-\s]{6,20}" value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>"></label><br>
        <label>Email:<br><input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label><br>
        <button type="submit" class="btn">Guardar</button>
    </form>
    <br><a href="index.php">⬅ Volver</a>
</body>
</html>
