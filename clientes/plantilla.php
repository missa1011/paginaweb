<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include '../lib/cone.php'; 

$sql = "SELECT id, nombre, domicilio, giro FROM clientes ORDER BY id DESC";
$result = $cone->query($sql);
$clientes = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Clientes</title>
    <style>
        /* Misma paleta que Usuarios: Azul Real (#1e40af) */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif; /* Misma letra */
            background-color: #f8fafc;
            color: #1e293b;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header con el azul exacto #1e40af */
        .header {
            background-color: #1e40af;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .container { display: flex; flex: 1; }

        /* Sidebar con los mismos tamaños */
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

        .main-content { flex: 1; padding: 40px; }

        .content-area {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 { color: #1e40af; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 5px; }
        h1 { color: #1e293b; font-size: 1.8rem; margin: 0; }

        /* Estilo de Tabla de Usuarios */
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
            font-size: 0.9rem;
        }

        .table tr:hover { background-color: #f8fafc; }

        /* Botones con fondo como en Usuarios */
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
        .btn-primary:hover { background-color: #1e3a8a; transform: translateY(-1px); }

        .btn-warning { background-color: #fefce8; color: #a16207; margin-right: 5px; }
        .btn-danger { background-color: #fef2f2; color: #b91c1c; }
    </style>
</head>
<body>

    <header class="header">
        <div style="font-weight: bold; letter-spacing: 1px;">MI SISTEMA</div>
        <div style="font-size: 0.85rem;">
            Bienvenido: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
        </div>
    </header>
    
    <div class="container">
        <nav class="sidebar">
            <a href="dashboard.php">Dashboard</a>
            <a href="dashboard_clientes.php" class="active">Clientes</a>
            <a href="dashboard_usuarios.php">Usuarios</a>
            <a href="reportes.php">Reportes</a>
            <a href="configuracion.php">Configuración</a>
            <a href="ayuda.php">Ayuda</a>
        </nav>

        <main class="main-content">
            <div class="content-area">
                <h2>Administración</h2>
                
                <div class="header-flex">
                    <h1>Gestión de Clientes</h1>
                    <a href="../clientes/nuevo.php" class="btn btn-primary">+ Agregar Nuevo Cliente</a>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Giro</th>
                            <th>Ubicación</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td style="color: #64748b;">#<?php echo $c['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($c['nombre']); ?></strong></td>
                            <td><?php echo htmlspecialchars($c['giro']); ?></td>
                            <td><?php echo htmlspecialchars($c['domicilio']); ?></td>
                            <td style="text-align: center;">
                                <a href="editar.php?id=<?php echo $c['id']; ?>" class="btn btn-warning">Editar</a>
                                <a href="eliminar.php?id=<?php echo $c['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('¿Borrar cliente?')">Borrar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>