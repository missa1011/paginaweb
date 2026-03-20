<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

// Obtener ID de la URL
$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;
include '../lib/cone.php'; // Tu archivo de conexión

// 1. ACTUALIZACIÓN: Se agregó "es_admin" a la consulta para obtener el rol actual
$sql = "SELECT nombre, correo, es_admin FROM usuarios WHERE id = ?";
$stmt = $cone->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

if (!$usuario) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 400px; }
        h2 { color: #4f46e5; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .field { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        /* Estilo para input y select para que se vean iguales */
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 1rem; }
        select { background-color: white; cursor: pointer; }
        .btn-update { background: #4f46e5; color: white; border: none; width: 100%; padding: 12px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .btn-update:hover { background: #4338ca; }
        .back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Editar Usuario</h2>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id_user; ?>">

            <div class="field">
                <label>Nombre:</label>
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
</body>
</html>