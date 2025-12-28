<!DOCTYPE html>
<html lang="th" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nova OS')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/css/adminlte.min.css">

    <style>
        /* --- NOVA OS CUSTOM STYLE (Glassmorphism) --- */
        :root {
            --glass-bg: rgba(255, 255, 255, 0.45);
            --glass-border: 1px solid rgba(255, 255, 255, 0.3);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
            --sidebar-bg: rgba(40, 40, 50, 0.9);
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        [data-bs-theme="dark"] {
            --glass-bg: rgba(20, 20, 20, 0.6);
            --glass-border: 1px solid rgba(255, 255, 255, 0.05);
            --glass-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            --sidebar-bg: rgba(10, 10, 10, 0.95);
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: url('https://images.unsplash.com/photo-1557683316-973673baf926?q=80&w=2029&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
        }

        /* Glassmorphism Classes */
        .app-header,
        .app-sidebar,
        .card,
        .info-box,
        .dropdown-menu {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(30px) !important;
            -webkit-backdrop-filter: blur(30px) !important;
            border: var(--glass-border) !important;
            box-shadow: var(--glass-shadow) !important;
        }

        /* Sidebar Customization */
        .app-sidebar {
            background: var(--sidebar-bg) !important;
        }

        .sidebar-brand {
            background: transparent !important;
        }

        .sidebar-wrapper .nav-link {
            margin: 5px 15px 0 10px !important;
            border-radius: 15px !important;
            transition: all 0.3s ease;
        }

        .sidebar-wrapper .nav-link.active {
            background: var(--primary-gradient) !important;
            color: white !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Utils */
        .btn-primary {
            background: var(--primary-gradient) !important;
            border: none;
        }

        .theme-toggle-btn {
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        <nav class="app-header navbar navbar-expand navbar-light">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i
                                class="bi bi-list"></i></a>
                    </li>
                    <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">หน้าแรก</a></li>
                </ul>

                <ul class="navbar-nav ms-auto gap-2 align-items-center">
                    <li class="nav-item">
                        <div class="theme-toggle-btn" id="themeToggle">
                            <i class="bi bi-moon-stars-fill"></i>
                        </div>
                    </li>

                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                            data-bs-toggle="dropdown">
                            <div
                                style="width:35px; height:35px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius:50%;">
                            </div>
                            <span class="d-none d-md-inline">Admin Nova</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end border-0">
                            <li class="user-header text-center pt-3">
                                <p>Admin Nova Krabi<small>Administrator</small></p>
                            </li>
                            <li class="user-footer p-2 text-center">
                                <a href="#" class="btn btn-outline-danger btn-sm rounded-pill px-4">ออกจากระบบ</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar shadow-lg">
            <div class="sidebar-brand">
                <a href="#" class="brand-link text-decoration-none p-3">
                    <span class="brand-text fw-bold text-white">Nova OS</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                        <li class="nav-header opacity-50">เมนูหลัก</li>
                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}" class="nav-link active">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>ภาพรวม</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-people"></i>
                                <p>จัดการพนักงาน</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main bg-transparent">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('header')</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </main>

    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>

    <script>
        // Dark Mode Logic
        const toggle = document.getElementById('themeToggle');
        const icon = toggle.querySelector('i');
        toggle.addEventListener('click', () => {
            const html = document.documentElement;
            const current = html.getAttribute('data-bs-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', next);
            icon.className = next === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
        });
    </script>
</body>

</html>