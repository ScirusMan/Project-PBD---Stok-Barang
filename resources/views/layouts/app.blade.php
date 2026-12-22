<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Supermarket Management')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #172554;
            --blue: #2563eb;
            --bg: #f5f7fc;
            --text: #25324b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--navy);
            padding: 24px 16px;
            flex-shrink: 0;
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: bold;
            padding: 5px 12px 30px;
        }

        .brand i {
            color: #60a5fa;
            margin-right: 8px;
        }

        .menu-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 15px 12px 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2d4380;
            color: white;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .main-content {
            min-width: 0;
            flex: 1;
            padding: 28px;
        }

        .topbar {
            background: white;
            padding: 17px 22px;
            border-radius: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 2px 12px rgba(0,0,0,.03);
        }

        .topbar h4 {
            font-weight: bold;
            margin: 0;
            font-size: 20px;
        }

        .topbar small {
            color: #94a3b8;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #dbeafe;
            color: var(--blue);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
        }

        .card {
            border: none;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(30,50,80,.04);
        }

        .table thead th {
            background: #f1f5f9;
            color: #64748b;
            font-size: 13px;
            padding: 14px;
        }

        .table tbody td {
            padding: 14px;
            vertical-align: middle;
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        @media(max-width:768px) {
            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                text-align: center;
                padding: 10px 0 25px;
            }

            .brand i {
                font-size: 23px;
            }

            .menu-label,
            .menu-text {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                font-size: 20px;
            }

            .main-content {
                padding: 12px;
            }

            .topbar {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<div class="d-flex">

    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-shop"></i>
            Supermarket
        </div>

        <div class="menu-label">MENU UTAMA</div>

        @if(session('role') === 'admin')

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            <div class="menu-label">MANAJEMEN</div>

            <a href="{{ route('barang.index') }}">
                <i class="bi bi-box-seam"></i>
                <span class="menu-text">Data Barang</span>
            </a>

            <a href="{{ route('stok') }}">
                <i class="bi bi-clipboard-data"></i>
                <span class="menu-text">Stok Barang</span>
            </a>

            <a href="{{ route('pengadaan') }}">
                <i class="bi bi-cart-plus"></i>
                <span class="menu-text">Pengadaan</span>
            </a>

            <a href="{{ route('penerimaan') }}">
                <i class="bi bi-box-arrow-in-down"></i>
                <span class="menu-text">Penerimaan</span>
            </a>

            <a href="{{ route('penjualan') }}">
                <i class="bi bi-receipt"></i>
                <span class="menu-text">Penjualan</span>
            </a>

            <div class="menu-label">LAPORAN</div>

            <a href="{{ route('laporan.stok') }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span class="menu-text">Laporan Stok</span>
            </a>

            <a href="{{ route('laporan.penjualan') }}">
                <i class="bi bi-file-earmark-text"></i>
                <span class="menu-text">Laporan Penjualan</span>
            </a>

            <a href="{{ route('laporan.pengadaan') }}">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span class="menu-text">Laporan Pengadaan</span>
            </a>

        @elseif(session('role') === 'kasir')

            <a href="{{ route('kasir.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            <a href="{{ route('penjualan') }}">
                <i class="bi bi-cart"></i>
                <span class="menu-text">Penjualan</span>
            </a>

        @elseif(session('role') === 'gudang')

            <a href="{{ route('gudang.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            <a href="{{ route('barang.index') }}">
                <i class="bi bi-box-seam"></i>
                <span class="menu-text">Data Barang</span>
            </a>

            <a href="{{ route('stok') }}">
                <i class="bi bi-clipboard-data"></i>
                <span class="menu-text">Stok Barang</span>
            </a>

            <a href="{{ route('pengadaan') }}">
                <i class="bi bi-cart-plus"></i>
                <span class="menu-text">Pengadaan</span>
            </a>

            <a href="{{ route('penerimaan') }}">
                <i class="bi bi-box-arrow-in-down"></i>
                <span class="menu-text">Penerimaan</span>
            </a>

        @endif

    </aside>

    <main class="main-content">

        <div class="topbar">

            <div>
                <h4>@yield('page-heading', 'Dashboard')</h4>
                <small>Supermarket Management System</small>
            </div>

            <div class="user-info">

                <div class="text-end d-none d-sm-block">
                    <strong>{{ session('username') }}</strong>
                    <div class="small text-secondary">
                        {{ ucfirst(session('role')) }}
                    </div>
                </div>

                <div class="avatar">
                    <i class="bi bi-person"></i>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm" type="submit">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-md-inline">Logout</span>
                    </button>
                </form>

            </div>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
