<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    include_once("../lib/cone.php");

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];
    $es_admin = isset($_POST['es_admin']) ? 1 : 0;

    //validaciones en campo vacios y contraseñas
    if(empty($nombre) || empty($correo) || empty($password) || empty($confirmar_password)){
        echo "Todos los campos son obligatorios.";
        exit;
    } elseif($password !== $confirmar_password){
        echo "Las contraseñas no coinciden.";
        exit;
    } else {
        //insertar nuevo usuario 
        $password_encriptada = md5($password);
        $stmt = $cone->prepare("INSERT INTO usuarios (nombre, correo, password, es_admin) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nombre, $correo, $password_encriptada, $es_admin);
        $stmt->execute();

        
        if($stmt->execute() === TRUE){
            echo "Usuario registrado exitosamente.";
        } else {
            echo "Error al registrar usuario: " . $stmt->error;
        }
        $stmt->close();
    }
    //redireciona a la pagina con el mensaje de exito o error
    header("Location: index.php?exito=Usuario registrado exitosamente.");
    exit();
}
?>