<?php include 'db.php'; ?>
<?php
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}
// Soft delete: cambiar estado a 'Inactivo'
$stmt = $conn->prepare("UPDATE usuarios SET estado='Inactivo' WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    echo "<script>alert('Usuario eliminado correctamente'); window.location='index.php';</script>";
    exit;
} else {
    echo "Error: " . htmlspecialchars($conn->error);
}
?>
