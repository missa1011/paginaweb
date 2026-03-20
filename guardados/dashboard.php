<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Autoservicio El Gory</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #c41e3a 0%, #1a1a1a 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-logo h1 {
            font-size: 28px;
            font-weight: bold;
        }

        .header-logo p {
            font-size: 12px;
            opacity: 0.9;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            text-align: right;
        }

        .logout-btn {
            background-color: #c41e3a;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #a01830;
        }

        /* Container */
        .container {
            display: flex;
            min-height: calc(100vh - 80px);
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background-color: #1a1a1a;
            color: white;
            padding: 30px 0;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
        }

        .sidebar-title {
            padding: 0 25px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #c41e3a;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-item {
            padding: 15px 25px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid transparent;
        }

        .menu-item:hover {
            background-color: #2a2a2a;
            border-left-color: #c41e3a;
            color: #c41e3a;
        }

        .menu-item.active {
            background-color: #c41e3a;
            border-left-color: #ff6b6b;
        }

        .menu-icon {
            font-size: 18px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .welcome-section {
            background: linear-gradient(135deg, #c41e3a 0%, #1a1a1a 100%);
            color: white;
            padding: 40px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .welcome-section h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome-section p {
            opacity: 0.9;
        }

        /* Cards */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-top: 4px solid #c41e3a;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(196, 30, 58, 0.2);
        }

        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .card-number {
            font-size: 28px;
            color: #c41e3a;
            font-weight: bold;
        }

        .card-text {
            color: #666;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                display: flex;
                overflow-x: auto;
                padding: 0;
            }

            .menu-item {
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-logo">
            <div>
                <h1>🔧 AUTOSERVICIO EL GORY</h1>
                <p>Taller Mecánico & Llantera</p>
            </div>
        </div>
        <div class="header-user">
            <div class="user-info">
                <p><strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></p>
                <p style="font-size: 12px; opacity: 0.8;">Administrador</p>
            </div>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Cerrar Sesión</button>
            </form>
        </div>
    </header>

    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-title">Menú Principal</div>
            
            <div class="menu-item active" onclick="loadSection('dashboard')">
                <span class="menu-icon">📊</span>
                <span>Dashboard</span>
            </div>
            
            <div class="menu-item" onclick="loadSection('usuarios')">
                <span class="menu-icon">👥</span>
                <span>Usuarios</span>
            </div>
            
            <div class="menu-item" onclick="loadSection('clientes')">
                <span class="menu-icon">🧑‍💼</span>
                <span>Clientes</span>
            </div>
            
            <div class="menu-item" onclick="loadSection('productos')">
                <span class="menu-icon">🛞</span>
                <span>Productos</span>
            </div>
            
            <div class="menu-item" onclick="loadSection('pedidos')">
                <span class="menu-icon">📦</span>
                <span>Pedidos</span>
            </div>
            
            <div class="menu-item" onclick="loadSection('citas')">
                <span class="menu-icon">📅</span>
                <span>Citas</span>
            </div>
            
            <div class="menu-item" onclick="loadSection('servicios')">
                <span class="menu-icon">🔨</span>
                <span>Servicios</span>
            </div>
            
            <div class="menu-item" onclick="loadSection('reportes')">
                <span class="menu-icon">📈</span>
                <span>Reportes</span>
            </div>

            <div class="sidebar-title" style="margin-top: 40px;">Configuración</div>
            
            <div class="menu-item" onclick="loadSection('configuracion')">
                <span class="menu-icon">⚙️</span>
                <span>Configuración</span>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <section class="welcome-section">
                <h2>¡Bienvenido a AUTOSERVICIO EL GORY! 🎉</h2>
                <p>Tu centrale de gestión para el taller mecánico y llantera. Administra clientes, productos, pedidos y citas de forma eficiente.</p>
            </section>

            <div class="cards-grid">
                <div class="card">
                    <div class="card-icon">👥</div>
                    <h3>Clientes</h3>
                    <div class="card-number">24</div>
                    <p class="card-text">Clientes registrados</p>
                </div>

                <div class="card">
                    <div class="card-icon">📅</div>
                    <h3>Citas Hoy</h3>
                    <div class="card-number">5</div>
                    <p class="card-text">Citas programadas</p>
                </div>

                <div class="card">
                    <div class="card-icon">📦</div>
                    <h3>Pedidos</h3>
                    <div class="card-number">12</div>
                    <p class="card-text">Pedidos en proceso</p>
                </div>

                <div class="card">
                    <div class="card-icon">💰</div>
                    <h3>Ingresos</h3>
                    <div class="card-number">$8,500</div>
                    <p class="card-text">Este mes</p>
                </div>
            </div>
        </main>
    </div>

    <script>
        function loadSection(section) {
            // Actualizar menu activo
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });
            event.target.closest('.menu-item').classList.add('active');
            
            // Aquí cargar el contenido dinámico
            console.log('Cargando sección: ' + section);
        }
    </script>
</body>
</html>