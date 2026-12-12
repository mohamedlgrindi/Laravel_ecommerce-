
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Shoply Admin')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
        }

        /* Main layout */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-width: 250px;
            background: #172554;
            color: white;
            padding: 25px 16px;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 40px;
        }

        .brand i {
            color: #60a5fa;
            margin-right: 8px;
        }

        .sidebar-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 6px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334b7a;
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        /* Main content area */
        .main-area {
            flex: 1;
            min-width: 0;
        }

        /* Top header */
        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Page content */
        .content-area {
            padding: 35px;
            max-width: 1500px;
            margin: auto;
        }

        .page-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #e9edf4;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                padding: 15px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .sidebar a {
                display: inline-flex;
                margin-right: 5px;
            }

            .sidebar-label {
                display: none;
            }

            .topbar {
                padding: 0 18px;
            }

            .content-area {
                padding: 18px;
            }

            .page-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-bag-check-fill"></i>
            SHOPLY
        </div>

        <div class="sidebar-label">Main menu</div>

        <a href="{{ route('products.index') }}"
           class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            Products
        </a>

        <a href="{{ route('categories.index') }}"
           class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            Categories
        </a>

        <div class="sidebar-label mt-4">Store management</div>

        <a href="{{ route('admin.orders.index') }}"
   class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
    <i class="bi bi-box-seam me-2"></i>
    Orders
</a>

        <a href="#">
            <i class="bi bi-people"></i>
            Customers
        </a>

        <a href="#">
            <i class="bi bi-gear"></i>
            Settings
        </a>

    </aside>

    <!-- MAIN AREA -->
    <div class="main-area">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <span class="fw-semibold">Administration</span>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <div class="fw-semibold">Administrator</div>
                    <small class="text-muted">Shoply Admin</small>
                </div>
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="content-area">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>
