<?php


//valida que el formulario se haya eenviado por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // tomar los datos del formulario
    $email = $_POST["email"];
    $password = $_POST["password"];

    //valiadar que los campos no esten vacios
    if (empty($email) || empty($password)) {
        echo "Por favor, complete todos los campos.";
    } else {
    
    //conexion a la base de datos
    include("lib/cone.php");
    //encriptar la contraseña usando md5
    $password = md5($password);
    // consulta para verificar el usuario usando prepared statements para evitar inyeccion sql
    $stmt = mysqli_prepare($cone, "SELECT * FROM usuarios WHERE correo = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    //consulta para verificar el usuario
    $sql = "SELECT * FROM usuarios WHERE correo = '$email' AND password = '$password'";
    $result = mysqli_query($cone, $sql);
    
    // verificar si se encontro un usuario con las credenciales proporcionadas
    if (mysqli_num_rows($result) == 1) {
        // iniciar sesión y redirigir al usuario a la página de inicio
        session_start();
        $_SESSION["usuario"] = $result->fetch_assoc()["nombre"];
        header("Location: usuarios/index.php");
        

        exit();
    } else {
        // mostrar un mensaje de error si las credenciales son incorrectas
        echo "Correo electrónico o contraseña incorrectos.";
    }

    } 
}
?>
