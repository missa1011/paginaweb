<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

include '../lib/cone.php'; 

$sql = "SELECT id, nombre, domicilio, giro, razon_social FROM clientes ORDER BY id DESC";
$result = $cone->query($sql);

if (!$result) {
    die("Error en la consulta: " . $cone->error);
}

$clientes = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Clientes - Gestión</title>
    <style>
        :root {
            --bg-site: #ffffff;
            --bg-header: #000000;
            --text-main: #000000;
            --text-muted: #555555;
            --accent-red: #e63946;
            --border-color: #dddddd;
            --hover-row: #fff8f8;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-site);
            color: var(--text-main);
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid var(--text-main);
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        h1 { margin: 0; text-transform: uppercase; font-weight: 900; letter-spacing: -1px; }
        h1 span { color: var(--accent-red); }

        .btn-add {
            background-color: var(--accent-red);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            transition: 0.3s;
            border: 2px solid var(--accent-red);
        }

        .btn-add:hover { background-color: transparent; color: var(--accent-red); }

        .table-container {
            border: 2px solid var(--text-main);
            overflow: hidden;
            box-shadow: 10px 10px 0px #f0f0f0;
        }

        table { width: 100%; border-collapse: collapse; }
        th { background-color: var(--bg-header); color: white; text-align: left; padding: 15px; font-size: 11px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid var(--border-color); font-size: 14px; color: var(--text-muted); }
        tr:hover td { background-color: var(--hover-row); }

        .font-black { color: var(--text-main); font-weight: 700; }
        .razon-box { color: var(--accent-red); font-weight: 600; font-style: italic; }

        .link-action {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            margin-right: 15px;
            border-bottom: 2px solid transparent;
        }

        .link-action:hover { color: var(--accent-red); border-bottom-color: var(--accent-red); }

        .alert-box {
            background-color: var(--text-main);
            color: white;
            padding: 15px;
            margin-bottom: 25px;
            border-left: 10px solid var(--accent-red);
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert-box">
            SISTEMA: <?php echo htmlspecialchars($_GET['mensaje']); ?>
        </div>
    <?php endif; ?>

    <header>
        <h1>Gestión de <span>Clientes</span></h1>
        <a href="../clientes/nuevo.php" class="btn-add">+ Registrar Nuevo Cliente</a>
    </header>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Comercial</th>
                    <th>Razón Social</th> 
                    <th>Giro / Actividad</th>
                    <th>Ubicación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($clientes) > 0): ?>
                    <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><strong>#<?php echo $cliente['id']; ?></strong></td>
                        <td class="font-black"><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                        <td class="razon-box"><?php echo htmlspecialchars($cliente['razon_social']); ?></td> 
                        <td><?php echo htmlspecialchars($cliente['giro']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['domicilio']); ?></td>
                        <td>
                            <a href="editar.php?id=<?php echo $cliente['id']; ?>" class="link-action">Editar</a>
                            <a href="eliminar.php?id=<?php echo $cliente['id']; ?>" 
                               class="link-action" 
                               style="color: var(--accent-red)"
                               onclick="return confirm('¿Seguro que desea eliminar este registro?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 50px;">No hay clientes registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>