<?php
// dashboard.php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$userName = $_SESSION['user_name'] ?? 'Usuario';
include '../lib/cone.php'; 

$sql = "SELECT id, nombre, correo, es_admin FROM usuarios ORDER BY id DESC";
$result = $cone->query($sql);
$usuarios = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Usuarios</title>
    <style>
        /* Paleta: Azul Real (#1e40af), Azul Cielo (#eff6ff), Blanco (#ffffff) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .header {
            background-color: #1e40af;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .sidebar {
            width: 250px;
            background-color: #ffffff;
            padding: 20px 0;
            border-right: 1px solid #e2e8f0;
        }

        .sidebar a {
            display: block;
            color: #475569;
            text-decoration: none;
            padding: 12px 25px;
            transition: all 0.2s;
            font-weight: 500;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #eff6ff;
            color: #1e40af;
            border-left-color: #1e40af;
        }

        .container { display: flex; flex: 1; }
        .main-content { flex: 1; padding: 40px; }

        .content-area {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }

        /* --- NUEVO ESTILO PARA ALINEAR EL BOTÓN A LA DERECHA --- */
        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 { color: #1e40af; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 5px; }
        h1 { color: #1e293b; margin-bottom: 0; } /* Ajustado color y margen */

        .table {
            width: 100%;
            border-collapse: collapse;
            color: #334155;
        }

        .table th {
            background-color: #f1f5f9;
            color: #1e40af;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #e2e8f0;
            font-size: 0.85rem;
        }

        .table td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tr:hover { background-color: #f8fafc; }

        .btn {
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary { background-color: #1e40af; color: white; }
        .btn-primary:hover { background-color: #0b0b0b; transform: translateY(-1px); }

        .btn-info { background-color: #eff6ff; color: #1e40af; }
        .btn-warning { background-color: #fefce8; color: #a16207; }
        .btn-danger { background-color: #fef2f2; color: #b91c1c; }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-admin { background-color: #dbeafe; color: #1e40af; }
        .badge-user { background-color: #f1f5f9; color: #64748b; }

        .alert-success {
            background-color: #f0fdf4;
            color: #166534;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 5px solid #22c55e;
        }
    </style>
</head>
<body>
    <?php include('../templates/header.php') ?>
    
    <div class="container">
        <?php include('../templates/sidebar.php') ?>

        <main class="main-content">
            <div class="content-area">
                <h2>Administración</h2>
                
                <div class="header-flex">
                    <h1>Gestión de Usuarios</h1>
                    <a href="nuevo.php" class="btn btn-primary">+ Agregar Nuevo Usuario</a>
                </div>

                <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="alert-success">
                        ✅ El usuario ha sido actualizado con éxito.
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre Completo</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td style="color: #64748b;">#<?php echo $usuario['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($usuario['nombre']); ?></strong></td>
                                <td><?php echo htmlspecialchars($usuario['correo']); ?></td>
                                <td>
                                    <span class="badge <?php echo $usuario['es_admin'] ? 'badge-admin' : 'badge-user'; ?>">
                                        <?php echo $usuario['es_admin'] ? 'Administrador' : 'Usuario'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="ver.php?id=<?php echo $usuario['id']; ?>" class="btn btn-info">Ver</a>
                                    <a href="editar.php?id=<?php echo $usuario['id']; ?>" class="btn btn-warning">Editar</a>
                                    <a href="eliminar.php?id=<?php echo $usuario['id']; ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('¿Borrar usuario?')">Borrar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <?php include('../templates/footer.php') ?>
</body>
</html>