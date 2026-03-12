<?php
session_start();

// 1. Validamos que el ID llegue por la URL (GET)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    
    // 2. Incluimos la conexión (Asegúrate que la ruta sea correcta)
    include ('../lib/cone.php');

    // 3. Eliminamos usando Prepared Statement por seguridad
    $stmt = $cone->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Si se eliminó el registro, redirigimos con un mensaje de éxito
        header('Location: index.php?status=deleted');
        exit;
    } else {
        echo "Error al eliminar: " . $cone->error;
    }
    
    $stmt->close();
    $cone->close();
} else {
    // Si no hay ID, regresamos al index
    header('Location: index.php');
    exit;
}
?>