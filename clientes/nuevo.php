<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Cliente | Sistema</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background-color: #ffffff; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .card { 
            width: 400px; 
            padding: 40px; 
            border: 3px solid #000; 
            box-shadow: 12px 12px 0px #e63946; 
        }
        h2 { 
            text-transform: uppercase; 
            font-weight: 900; 
            margin-bottom: 25px; 
            border-left: 10px solid #e63946; 
            padding-left: 15px; 
        }
        label { 
            display: block; 
            font-weight: bold; 
            text-transform: uppercase; 
            font-size: 11px; 
            margin-bottom: 5px; 
        }
        input { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 20px; 
            border: 2px solid #000; 
            box-sizing: border-box; 
            outline: none; 
        }
        input:focus { 
            border-color: #e63946; 
        }
        .btn { 
            width: 100%; 
            padding: 15px; 
            background: #000; 
            color: #fff; 
            border: none; 
            font-weight: bold; 
            text-transform: uppercase; 
            cursor: pointer; 
            transition: 0.3s; 
        }
        .btn:hover { 
            background: #e63946; 
        }
        .back { 
            display: block; 
            text-align: center; 
            margin-top: 15px; 
            color: #000; 
            text-decoration: none; 
            font-size: 12px; 
            font-weight: bold; 
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Nuevo <span>Cliente</span></h2>
    <form action="guardar.php" method="POST">
        <label>Nombre Comercial</label>
        <input type="text" name="nombre" required>

        <label>Domicilio</label>
        <input type="text" name="domicilio" required>

        <label>Giro</label>
        <input type="text" name="giro" required>

        <label>Razón Social</label>
        <input type="text" name="razon_social" required>

        <button type="submit" class="btn">Guardar Registro</button>
        <a href="index.php" class="back">← Cancelar y regresar</a>
    </form>
</div>

</body>
</html>