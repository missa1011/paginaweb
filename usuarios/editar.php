<?php
// dashboard.php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$userName = $_SESSION['user_name'] ?? 'Usuario';
$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;
include '../lib/cone.php'; 

$sql = "SELECT nombre, correo, es_admin FROM usuarios WHERE id = ?";
$stmt = $cone->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Editar</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- TUS ESTILOS ORIGINALES (Mantenidos) --- */
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .container { display: flex; flex: 1; }
        .sidebar {
            width: 250px;
            background-color: #34495e;
            color: white;
            padding: 20px 0;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover { background-color: #2c3e50; border-left-color: #3498db; }
        
        .main-content { flex: 1; padding: 30px; }

        /* --- NUEVO DISEÑO VISUAL PARA EL CONTENIDO --- */
        .content-area {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            max-width: 600px;
            margin: 0 auto; /* Centra la tarjeta */
        }

        .content-area h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
            font-size: 1.5rem;
        }

        .field { margin-bottom: 20px; }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        .field input, .field select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .field input:focus {
            outline: none;
            border-color: #3498db;
        }

        .btn-update {
            background-color: #3498db;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            width: 100%;
            transition: background 0.3s;
        }

        .btn-update:hover { background-color: #2980b9; }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .back:hover { color: #3498db; }

        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <?php include('../templates/header.php'); ?>
    
    <div class="container">
        <?php include('../templates/sidebar.php'); ?>

        <main class="main-content">
            <div class="content-area">
                <h2>Editar Usuario</h2>
                
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $id_user; ?>">

                    <div class="field">
                        <label>Nombre Completo:</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    </div>

                    <div class="field">
                        <label>Correo Electrónico:</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
                    </div>

                    <div class="field">
                        <label>Rol del Usuario:</label>
                        <select name="es_admin">
                            <option value="0" <?php echo ($usuario['es_admin'] == 0) ? 'selected' : ''; ?>>Usuario</option>
                            <option value="1" <?php echo ($usuario['es_admin'] == 1) ? 'selected' : ''; ?>>Administrador</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Nueva Contraseña (Opcional):</label>
                        <input type="password" name="password" placeholder="Dejar en blanco para no cambiar">
                    </div>

                    <button type="submit" class="btn-update">Guardar Cambios</button>
                    <a href="index.php" class="back">← Volver a la lista</a>
                </form>
            </div>
        </main>
    </div>

    <?php include('../templates/footer.php'); ?>
</body>
</html>