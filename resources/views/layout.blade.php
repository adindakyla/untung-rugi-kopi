
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Untung Kopi')</title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
    :root {
    --primary: #79543A;
    --primary-dark: #493020;
    --primary-soft: #E8D8C8;

    --background: #F7F0E7;
    --white: #FFFFFF;

    --text: #35271F;
    --muted: #827164;
    --border: #E3D8CC;

    --success: #27845C;
    --danger: #C4473D;

    --sidebar-width: 255px;
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select, textarea {
            font-family: inherit;
        }


        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--border);
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: width .3s ease, transform .3s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 38px;
            min-height: 45px;
            overflow: hidden;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            background: var(--primary);
            color: white;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon i {
            width: 23px;
            height: 23px;
        }

        .brand-text {
            white-space: nowrap;
        }

        .brand-text h2 {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .brand-text span {
            font-size: 11px;
            color: var(--muted);
        }

        .sidebar-label {
            font-size: 10px;
            font-weight: 700;
            color: #aaa096;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 13px;
            border-radius: 10px;
            color: #786f66;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s ease;
            white-space: nowrap;
            overflow: hidden;
        }

        .nav-item i {
            width: 20px;
            height: 20px;
            min-width: 20px;
            stroke-width: 1.8;
        }

        .nav-item:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .nav-item.active {
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 15px 10px 0;
            border-top: 1px solid var(--border);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            overflow: hidden;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .user-avatar i {
            width: 19px;
            height: 19px;
        }

        .user-info {
            overflow: hidden;
            white-space: nowrap;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
        }

        .user-info span {
            font-size: 10px;
            color: var(--muted);
        }


        .main-area {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        .topbar {
            height: 76px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .menu-toggle {
            border: none;
            background: var(--background);
            color: var(--primary-dark);
            width: 39px;
            height: 39px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .2s;
        }

        .menu-toggle:hover {
            background: var(--primary-soft);
        }

        .menu-toggle i {
            width: 20px;
            height: 20px;
        }

        .page-heading h1 {
            font-size: 17px;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .page-heading p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-user {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 7px;
            border: 1px solid var(--border);
            background: white;
            color: var(--danger);
            padding: 9px 13px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #fff1f1;
            border-color: #f2cccc;
        }

        .logout-btn i {
            width: 16px;
            height: 16px;
        }

        .content {
            padding: 30px;
            max-width: 1600px;
            margin: auto;
        }

        /* ================= CARD ================= */

        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(50, 35, 20, .025);
        }

        .card h2, .card h3 {
            color: var(--primary-dark);
            margin-bottom: 15px;
        }


        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
        }

        .form-control,
        input:not([type="checkbox"]):not([type="radio"]),
        select,
        textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: var(--text);
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .form-control:focus,
        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(121, 88, 62, .08);
        }

        textarea {
            resize: vertical;
        }


        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-danger {
            background: #fff0f0;
            color: var(--danger);
        }

        .btn-secondary {
            background: var(--primary-soft);
            color: var(--primary);
        }

        /* ================= TABLE ================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 560px;
        }

        th {
            background: #faf8f5;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-align: left;
            padding: 13px 15px;
            white-space: nowrap;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
            color: var(--text);
        }

        tr:last-child td {
            border-bottom: none;
        }


        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #eaf7ef;
            color: var(--success);
            border: 1px solid #d2eddd;
        }

        .alert-danger {
            background: #fff0f0;
            color: var(--danger);
            border: 1px solid #f5d6d6;
        }


        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-success {
            background: #eaf7ef;
            color: var(--success);
        }

        .badge-danger {
            background: #fff0f0;
            color: var(--danger);
        }


        .guest-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: var(--background);
        }

        .guest-wrapper .card {
            width: 100%;
            max-width: 430px;
            padding: 35px;
        }


        body.sidebar-collapsed .sidebar {
            width: 82px;
        }

        body.sidebar-collapsed .main-area {
            margin-left: 82px;
        }

        body.sidebar-collapsed .brand-text,
        body.sidebar-collapsed .sidebar-label,
        body.sidebar-collapsed .nav-item span,
        body.sidebar-collapsed .user-info {
            display: none;
        }

        body.sidebar-collapsed .sidebar-brand {
            justify-content: center;
            padding: 0;
        }

        body.sidebar-collapsed .nav-item {
            justify-content: center;
            padding: 13px 0;
        }

        body.sidebar-collapsed .sidebar-bottom {
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-collapsed .sidebar-user {
            justify-content: center;
        }


        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 270px;
                max-width: 85vw;
                transform: translateX(-100%);
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .main-area,
            body.sidebar-collapsed .main-area {
                margin-left: 0;
            }

            body.sidebar-collapsed .sidebar {
                width: 270px;
            }

            body.sidebar-collapsed .brand-text,
            body.sidebar-collapsed .sidebar-label,
            body.sidebar-collapsed .nav-item span,
            body.sidebar-collapsed .user-info {
                display: block;
            }

            body.sidebar-collapsed .sidebar-brand {
                justify-content: flex-start;
                padding: 0 10px;
            }

            body.sidebar-collapsed .nav-item {
                justify-content: flex-start;
                padding: 12px 13px;
            }

            body.sidebar-collapsed .sidebar-bottom {
                padding: 15px 10px 0;
            }

            body.sidebar-collapsed .sidebar-user {
                justify-content: flex-start;
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .35);
                z-index: 900;
            }

            body.sidebar-open .sidebar-overlay {
                display: block;
            }

            .topbar {
                height: 66px;
                padding: 0 16px;
            }

            .content {
                padding: 18px 14px;
            }

            .topbar-user {
                display: none;
            }

            .logout-btn {
                padding: 9px;
            }

            .logout-btn span {
                display: none;
            }

            .page-heading h1 {
                font-size: 15px;
            }

            .page-heading p {
                font-size: 10px;
            }

            .card {
                padding: 16px;
            }
        }

        @media (max-width: 380px) {
            .topbar {
                padding: 0 10px;
            }

            .topbar-left {
                gap: 10px;
            }

            .page-heading p {
                display: none;
            }
        }
    </style>
</head>

<body>

    @auth
        <aside class="sidebar">

            <div class="sidebar-brand">
                <div class="brand-icon">
                    <i data-lucide="coffee"></i>
                </div>

                <div class="brand-text">
                    <h2>Untung Kopi</h2>
                    <span>Management System</span>
                </div>
            </div>

            <div class="sidebar-label">MENU UTAMA</div>

            <nav class="sidebar-nav">

                <a href="{{ route('menus.index') }}"
                   class="nav-item {{ request()->routeIs('menus.*') ? 'active' : '' }}">
                    <i data-lucide="coffee"></i>
                    <span>Menu</span>
                </a>

                <a href="{{ route('ingredients.index') }}"
                   class="nav-item {{ request()->routeIs('ingredients.*') ? 'active' : '' }}">
                    <i data-lucide="package"></i>
                    <span>Bahan</span>
                </a>

                <a href="{{ route('purchases.index') }}"
                   class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                    <i data-lucide="shopping-cart"></i>
                    <span>Pembelian</span>
                </a>

                <a href="{{ route('productions.index') }}"
                   class="nav-item {{ request()->routeIs('productions.*') ? 'active' : '' }}">
                    <i data-lucide="settings"></i>
                    <span>Olahan</span>
                </a>

                <a href="{{ route('sales.index') }}"
                   class="nav-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                    <i data-lucide="chart-no-axes-column"></i>
                    <span>Penjualan</span>
                </a>

            </nav>

            <div class="sidebar-bottom">
                <div class="sidebar-user">
                    <div class="user-avatar">
                        <i data-lucide="user-round"></i>
                    </div>

                    <div class="user-info">
                        <strong>{{ Auth::user()->name }}</strong>
                        <span>Administrator</span>
                    </div>
                </div>
            </div>

        </aside>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <div class="main-area">

            <header class="topbar">

                <div class="topbar-left">

                    <button type="button" class="menu-toggle" id="sidebarToggle">
                        <i data-lucide="panel-left"></i>
                    </button>

                    <div class="page-heading">
                        <h1>@yield('page-title', 'Untung Kopi')</h1>
                        <p>Selamat datang di sistem manajemen Untung Kopi</p>
                    </div>

                </div>

                <div class="topbar-right">

                    <div class="topbar-user">
                        {{ Auth::user()->name }}
                    </div>

                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-btn">
                            <i data-lucide="log-out"></i>
                            <span>Keluar</span>
                        </button>
                    </form>

                </div>

            </header>

            <main class="content">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="padding-left: 20px; margin-top: 5px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    @else

        <div class="guest-wrapper">
            <main style="width: 100%;">
                @yield('content')
            </main>
        </div>

    @endauth

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const body = document.body;
            const toggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            function isMobile() {
                return window.innerWidth <= 700;
            }

            function updateIcons() {
                if (window.lucide) {
                    lucide.createIcons();
                }
            }

            if (toggle) {
                toggle.addEventListener('click', function () {

                    if (isMobile()) {
                        body.classList.toggle('sidebar-open');
                    } else {
                        body.classList.toggle('sidebar-collapsed');
                    }

                });
            }

            if (overlay) {
                overlay.addEventListener('click', function () {
                    body.classList.remove('sidebar-open');
                });
            }

            document.querySelectorAll('.nav-item').forEach(function (item) {
                item.addEventListener('click', function () {
                    if (isMobile()) {
                        body.classList.remove('sidebar-open');
                    }
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    body.classList.remove('sidebar-open');
                }
            });

            window.addEventListener('resize', function () {
                if (!isMobile()) {
                    body.classList.remove('sidebar-open');
                }
            });

            // Mencegah submit form berkali-kali
            document.querySelectorAll('form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    const buttons = form.querySelectorAll(
                        'button[type="submit"], input[type="submit"]'
                    );

                    buttons.forEach(function (button) {
                        button.disabled = true;
                    });
                });
            });

            // Render ikon Lucide
            updateIcons();

            window.addEventListener('pageshow', function () {
                document.querySelectorAll('button[type="submit"]').forEach(function (button) {
                    button.disabled = false;
                });

                updateIcons();
            });

        });
    </script>

</body>
</html>
