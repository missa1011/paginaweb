<?php
session_start();
include '../lib/cone.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        // Actualizar TODO incluyendo contraseña encriptada
        $pass_hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "UPDATE usuarios SET nombre = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $cone->prepare($sql);
        $stmt->bind_param("sssi", $nombre, $email, $pass_hash, $id);
    } else {
        // Actualizar solo nombre y email
        $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?";
        $stmt = $cone->prepare($sql);
        $stmt->bind_param("ssi", $nombre, $email, $id);
    }

    if ($stmt->execute()) {
        header("Location: index.php?status=success");
    } else {
        echo "Error al actualizar: " . $cone->error;
    }
}