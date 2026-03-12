<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

// Conexión a la base de datos
include '../lib/cone.php'; 

$sql = "SELECT id, nombre, correo, es_admin FROM usuarios ORDER BY id DESC";
$result = $cone->query($sql);

if (!$result) {
    die("Error en la consulta: " . $cone->error);
}

$usuarios = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="../css/style.css">
    
    <style>
        /* --- VARIABLES DE COLOR --- */
        :root {
            --bg-fondo: #f4f7f6;
            --bg-tarjeta: #ffffff;
            --texto-principal: #333333;
            --texto-secundario: #6b7280;
            --borde: #e5e7eb;
            --primario: #4f46e5;
            --primario-hover: #4338ca;
            --info: #0ea5e9;
            --warning: #f59e0b;
            --danger: #ef4444;
            --success-bg: #d1fae5;
            --success-text: #065f46;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-fondo);
            color: var(--texto-principal);
            margin: 0;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background-color: var(--bg-tarjeta);
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-top: 0;
            border-bottom: 2px solid var(--borde);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid #10b981;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-container {
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: flex-end;
        }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary { background-color: var(--primario); color: white; }
        .btn-primary:hover { background-color: var(--primario-hover); transform: translateY(-1px); }

        .acciones { display: flex; gap: 0.5rem; }
        
        .btn-info { background-color: #e0f2fe; color: var(--info); }
        .btn-info:hover { background-color: #bae6fd; }
        .btn-warning { background-color: #fef3c7; color: var(--warning); }
        .btn-danger { background-color: #fee2e2; color: var(--danger); }

        .table-responsive { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--borde); }
        .table th { background-color: #f9fafb; color: var(--texto-secundario); font-size: 0.8rem; text-transform: uppercase; }
        .table tbody tr:hover { background-color: #f9fafb; }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
        }
        .badge-admin { background-color: #ddd6fe; color: #5b21b6; }
        .badge-user { background-color: #e5e7eb; color: #374151; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestión de Usuarios</h1>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert-success">
                <span>✅</span> Usuario actualizado correctamente.
            </div>
        <?php endif; ?>
        
        <div class="btn-container">
            <a href="nuevo.php" class="btn btn-primary">+ Agregar Usuario</a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo Electrónico</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($usuarios) > 0): ?>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?php echo $usuario['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($usuario['nombre']); ?></strong></td>
                            <td><?php echo htmlspecialchars($usuario['correo']); ?></td>
                            <td>
                                <?php if ($usuario['es_admin']): ?>
                                    <span class="badge badge-admin">Administrador</span>
                                <?php else: ?>
                                    <span class="badge badge-user">Usuario</span>
                                <?php endif; ?>
                            </td>
                            <td class="acciones">
                                <a href="ver.php?id=<?php echo $usuario['id']; ?>" class="btn btn-info">Ver</a>
                                
                                <a href="editar.php?id=<?php echo $usuario['id']; ?>" class="btn btn-warning">Editar</a>
                                <a href="eliminar.php?id=<?php echo $usuario['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('¿Seguro que deseas eliminar a <?php echo htmlspecialchars($usuario['nombre']); ?>?')">
                                   Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No hay usuarios registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>