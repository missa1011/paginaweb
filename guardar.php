<?php
if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $nombre = $_POST['nombre'];
        $domicilio = $_POST['domicilio'];
        $giro = $_POST['giro'];
        $razon_social = $_POST['razon_social'];

        $server = "localhost";
        $user = "root";
        $pass = "";
        $bd = "mipagina";

        $conexion = new mysqli($server,$user,$pass,$bd);

        if($conexion->connect_error){
            die("conexion fallida: " . $conexion->connect_error);
        }
        else{
            echo "conexion exitosa";
        }

        $sql = "INSERT INTO clientes (nombre, domicilio, giro, razon_social) VALUES ('".$nombre."','".$domicilio."','".$giro."','".$razon_social."')";
        if($conexion ->query($sql) === TRUE){
            $mensaje = "Nuevo registro creado exitosamente";
        }
        else {
            $mensaje = "Error: " . $sql . "<br>" . $conexion->error;
        }

        $conexion->close();
        echo "<br><br> Si se ejecuto";
        header("Location: index.php?mensaje=" . urlencode($mensaje));
    }
    else
    {
        echo "Error: La pagina solo carga POST";
        exit;
    }