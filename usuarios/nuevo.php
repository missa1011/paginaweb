<?php
    if(isset($_GET['error'])){
        $error = $_GET['error'];
        echo "<p style='color: red; text-align: center;'>$error</p>";
    }

    if(isset($_GET['exito'])){
        $exito = $_GET['exito'];
        echo "<p style='color: green; text-align: center;'>$exito</p>";
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuarios</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #c41e3a 0%, #8b1428 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #c41e3a;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #c41e3a;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #c41e3a;
            box-shadow: 0 0 5px rgba(196, 30, 58, 0.2);
        }
        
        .checkbox-group {
            background: #fff5f5;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #c41e3a;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .checkbox-item:last-child {
            margin-bottom: 0;
        }
        
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            cursor: pointer;
            accent-color: #c41e3a;
        }
        
        .checkbox-item label {
            margin: 0;
            font-weight: 500;
            cursor: pointer;
            color: #333;
        }
        
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #c41e3a 0%, #8b1428 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 20px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(196, 30, 58, 0.4);
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        .footer-text {
            text-align: center;
            margin-top: 15px;
            color: #666;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Registro de Usuario</h1>
            <p>Crea tu cuenta nueva</p>
        </div>
        
        <form method="POST" action="crear.php">
            <div class="form-group">
                <label for="nombre">Nombre de Usuario <span style="color: #c41e3a;">*</span></label>
                <input type="text" id="nombre" name="nombre" required placeholder="Ingresa tu nombre de usuario">
            </div>
            
            <div class="form-group">
                <label for="correo">Correo Electrónico <span style="color: #c41e3a;">*</span></label>
                <input type="email" id="correo" name="correo" required placeholder="tu@email.com">
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña <span style="color: #c41e3a;">*</span></label>
                <input type="password" id="password" name="password" required placeholder="Ingresa tu contraseña">
            </div>
            
            <div class="form-group">
                <label for="confirmar_password">Confirmar Contraseña <span style="color: #c41e3a;">*</span></label>
                <input type="password" id="confirmar_password" name="confirmar_password" required placeholder="Confirma tu contraseña">
            </div>
            
            <div class="form-group">
                <label>Tipo de Usuario <span style="color: #c41e3a;">*</span></label>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" id="user" name="tipo_usuario" value="user">
                        <label for="user">Usuario</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="admin" name="tipo_usuario" value="admin">
                        <label for="admin">Administrador</label>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">Registrar</button>
        </form>
        
        <div class="footer-text">
            ¿Ya tienes cuenta? <a href="login.php" style="color: #c41e3a; text-decoration: none; font-weight: 600;">Inicia sesión aquí</a>
        </div>
    </div>
</body>
</html>