<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir datos
    $nombre = $_POST['nombre'];
    $domicilio = $_POST['domicilio'];
    $giro = $_POST['giro'];
    $razon_social = $_POST['razon_social'];

    include_once("../lib/cone.php");

    // Preparar la consulta (usando la variable $cone que usaste antes)
    $sql = "INSERT INTO clientes (nombre, domicilio, giro, razon_social) 
            VALUES ('$nombre', '$domicilio', '$giro', '$razon_social')";

    if ($cone->query($sql) === TRUE) {
        $mensaje = "Cliente registrado con éxito";
    } else {
        $mensaje = "Error al registrar: " . $cone->error;
    }

    $cone->close();

    // REDIRECCIÓN: Te manda de vuelta al index con el mensaje
    header("Location: index.php?mensaje=" . urlencode($mensaje));
    exit;
} else {
    echo "Acceso no permitido";
    exit;
}
?>