<?php
session_start();

// 1. Verificar sesión
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

// 2. Conexión a la base de datos
include '../lib/cone.php'; 

// 3. Validar que se recibió un ID válido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 4. Consultar los datos del usuario (sin traer la contraseña por seguridad)
$sql = "SELECT id, nombre, correo, es_admin FROM usuarios WHERE id = ?";
$stmt = $cone->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

// Si el usuario no existe en la base de datos
if (!$usuario) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Usuario - <?php echo htmlspecialchars($usuario['nombre']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Reutilizando tus variables de color para mantener consistencia */
        :root {
            --bg-fondo: #f4f7f6;
            --bg-tarjeta: #ffffff;
            --texto-principal: #333333;
            --texto-secundario: #6b7280;
            --borde: #e5e7eb;
            --primario: #4f46e5;
            --info: #0ea5e9;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-fondo);
            margin: 0;
            padding: 2rem 1rem;
        }

        .container-view {
            max-width: 600px;
            margin: 0 auto;
            background-color: var(--bg-tarjeta);
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 1.5rem;
            border-bottom: 2px solid var(--borde);
            padding-bottom: 1rem;
            margin-bottom: 2rem;
            color: var(--texto-principal);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--texto-secundario);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        /* Estilo de solo lectura */
        .read-only-field {
            display: block;
            width: 100%;
            padding: 0.75rem;
            background-color: #f9fafb;
            border: 1px solid var(--borde);
            border-radius: 6px;
            color: var(--texto-principal);
            font-size: 1rem;
            box-sizing: border-box;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .badge-admin { background-color: #ddd6fe; color: #5b21b6; }
        .badge-user { background-color: #e5e7eb; color: #374151; }

        .btn-back {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.75rem 1.5rem;
            background-color: var(--primario);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .btn-back:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <div class="container-view">
        <h1>Información del Usuario</h1>

        <div class="form-group">
            <label>ID de Registro</label>
            <div class="read-only-field"><?php echo $usuario['id']; ?></div>
        </div>

        <div class="form-group">
            <label>Nombre Completo</label>
            <div class="read-only-field"><?php echo htmlspecialchars($usuario['nombre']); ?></div>
        </div>

        <div class="form-group">
            <label>Correo Electrónico</label>
            <div class="read-only-field"><?php echo htmlspecialchars($usuario['correo']); ?></div>
        </div>

        <div class="form-group">
            <label>Rol asignado</label>
            <div>
                <?php if ($usuario['es_admin']): ?>
                    <span class="badge badge-admin">Administrador del Sistema</span>
                <?php else: ?>
                    <span class="badge badge-user">Usuario Estándar</span>
                <?php endif; ?>
            </div>
        </div>

        <div style="margin-top: 2rem; border-top: 1px solid var(--borde); padding-top: 1.5rem;">
            <a href="index.php" class="btn-back">← Volver al Listado</a>
        </div>
    </div>

</body>
</html>