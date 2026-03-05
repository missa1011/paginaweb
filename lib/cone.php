<?php

    
        $sevidor = "localhost";
        $user = "root";
        $pass = "";
        $bd = "mipagina";

        $cone = new mysqli($sevidor,$user,$pass,$bd);

        if($cone->connect_error){
            die("conexion fallida: " . $cone->connect_error);
        }
        else{
            
        }