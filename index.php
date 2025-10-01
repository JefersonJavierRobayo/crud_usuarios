<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Listado de Usuarios</h2>
    <a class="btn" href="crear.php">➕ Crear Usuario</a>
    <br><br>
    <?php
    // Listar usuarios activos ordenados A-Z por apellidos, luego nombres
    $sql = "SELECT id, nombres, apellidos, telefono, email, fecha_registro, fecha_modificacion FROM usuarios WHERE estado='Activo' ORDER BY apellidos ASC, nombres ASC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<table>">
             "<tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Registro</th><th>Última Modificación</th><th>Acciones</th></tr>";
        while ($row = $result->fetch_assoc()) {
            $nombre = htmlspecialchars($row['nombres'] . ' ' . $row['apellidos'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            echo "<tr>".
                 "<td>{$row['id']}</td>".
                 "<td>{$nombre}</td>".
                 "<td>".htmlspecialchars($row['telefono'])."</td>".
                 "<td>".htmlspecialchars($row['email'])."</td>".
                 "<td>".htmlspecialchars($row['fecha_registro'])."</td>".
                 "<td>".htmlspecialchars($row['fecha_modificacion'])."</td>".
                 "<td><a class='small' href='editar.php?id={$row['id']}'>✏️ Editar</a> | <a class='small danger' href='eliminar.php?id={$row['id']}' onclick=\"return confirm('¿Seguro que desea eliminar este usuario?')\">🗑️ Eliminar</a></td>".
                 "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hay usuarios registrados.</p>";
    }
    ?>
</body>
</html>
