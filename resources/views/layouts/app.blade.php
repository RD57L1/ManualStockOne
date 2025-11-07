{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StockOne - Sistema de Gestão')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-red: #e90d1f;
            --secondary-red: #ff4d5a;
            --dark-bg: #1a1a1a;
            --sidebar-bg: #2d2d2d;
            --card-bg: #ffffff;
            --text-light: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #550b0bff 100%);
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 0 20px 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: white;
            padding: 10px;
            object-fit: contain;
        }

        .sidebar-logo h4 {
            color: white;
            margin-top: 15px;
            font-weight: 600;
            font-size: 20px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            margin: 5px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(90deg, var(--primary-red), var(--secondary-red));
            color: white;
        }

        .sidebar-menu a i {
            margin-right: 12px;
            font-size: 18px;
            width: 20px;
        }

        .menu-section {
            color: rgba(255, 255, 255, 0.4);
            font-size: 11px;
            text-transform: uppercase;
            padding: 20px 20px 10px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar h2 {
            margin: 0;
            color: var(--dark-bg);
            font-size: 24px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-red), var(--secondary-red));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        /* Content Card */
        .content-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Mobile Toggle Button */
        .sidebar-toggle {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-red), var(--secondary-red));
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 24px;
            box-shadow: 0 4px 15px rgba(233, 13, 31, 0.4);
            z-index: 999;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .sidebar-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .top-bar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('img/Logo_StockOne.png') }}" alt="StockOne Logo">
            <h4>StockOne</h4>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>

            <div class="menu-section">Guia para Gestores</div>
            <li>
                <a href="{{ route('insumos.index') }}" class="{{ request()->routeIs('insumos.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Insumos
                </a>
            </li>
            <li>
                <a href="{{ route('fichas.index') }}" class="{{ request()->routeIs('fichas.*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Fichas Técnicas
                </a>
            </li>
            <li>
                <a href="{{ route('cardapio.index') }}" class="{{ request()->routeIs('cardapio.*') ? 'active' : '' }}">
                    <i class="bi bi-menu-button-wide"></i> Cardápio Dinâmico
                </a>
            </li>
            <li>
                <a href="{{ route('alertas.index') }}" class="{{ request()->routeIs('alertas.*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i> Alertas e Sugestões
                </a>
            </li>

            <div class="menu-section">Guia para a Cozinha</div>
            <li>
                <a href="{{ route('fila.index') }}" class="{{ request()->routeIs('fila.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Fila de Produção
                </a>
            </li>

            <div class="menu-section">Ajuda</div>
            <li>
                <a href="{{ route('faq.index') }}" class="{{ request()->routeIs('faq.*') ? 'active' : '' }}">
                    <i class="bi bi-question-circle"></i> Perguntas Frequentes
                </a>
            </li>
        </ul>
    </aside>

    <!-- Mobile Toggle -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h2>@yield('page-title', 'Dashboard')</h2>
            <div class="user-info">
                <div class="text-end">
                    <strong>Olá, Gestor!</strong>
                    <p class="mb-0 text-muted" style="font-size: 13px;">
                        {{ \Carbon\Carbon::now('America/Sao_Paulo')->format('d/m/Y') }}</p>
                </div>
                <div class="user-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Mobile sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                        sidebar.classList.remove('active');
                    }
                }
            });
        }
    </script>

    @stack('scripts')
</body>

</html>
