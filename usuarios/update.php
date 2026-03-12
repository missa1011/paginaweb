<?php
session_start();

// 1. Seguridad: Solo permitir POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

include '../lib/cone.php'; 

// 2. Recolección de datos
$usuario_id = $_POST['id'];
$nombre     = $_POST['nombre']; 
$correo     = $_POST['email']; 
$password   = $_POST['password'];
$es_admin   = $_POST['es_admin']; 

// 3. Validación básica
if (empty($nombre) || empty($correo)) {
    die("Error: El nombre y el correo son obligatorios.");
}

// 4. Lógica de actualización
if (empty($password)) {
    // SIN CAMBIO DE CONTRASEÑA
    // Usamos es_admin tal cual viene de tu tabla (0 o 1)
    $sql = "UPDATE usuarios SET nombre = ?, correo = ?, es_admin = ? WHERE id = ?";
    $stmt = $cone->prepare($sql);
    
    if ($stmt === false) {
        die("Error en la preparación SQL: " . $cone->error);
    }
    
    // "ssii" -> string (nombre), string (correo), int (es_admin), int (id)
    $stmt->bind_param("ssii", $nombre, $correo, $es_admin, $usuario_id);

} else {
    // CON CAMBIO DE CONTRASEÑA
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "UPDATE usuarios SET nombre = ?, correo = ?, password = ?, es_admin = ? WHERE id = ?";
    $stmt = $cone->prepare($sql);
    
    if ($stmt === false) {
        die("Error en la preparación SQL (Pass): " . $cone->error);
    }
    
    // "sssii" -> string, string, string (hash), int, int
    $stmt->bind_param("sssii", $nombre, $correo, $hashed_password, $es_admin, $usuario_id);
}

// 5. Ejecución final
if ($stmt->execute()) {
    $stmt->close();
    header('Location: index.php?status=success');
    exit;
} else {
    echo "Error al guardar los cambios: " . $stmt->error;
}
?>