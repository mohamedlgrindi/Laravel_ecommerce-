
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Shoply')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            font-family: Arial, sans-serif;
        }

        .store-navbar {
            background-color: #172554;
            padding: 16px 0;
        }

        .store-brand {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .store-brand:hover {
            color: #bfdbfe;
        }

        .nav-link-custom {
            color: #e2e8f0;
            text-decoration: none;
            margin-left: 22px;
        }

        .nav-link-custom:hover {
            color: white;
        }

        .store-content {
            min-height: 75vh;
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .store-footer {
            background-color: #172554;
            color: #cbd5e1;
            padding: 25px 0;
            text-align: center;
        }
    </style>
</head>

<body>

   
<nav class="navbar navbar-expand-lg navbar-dark"
     style="background-color: #172554; padding: 16px 0;">

    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand fw-bold fs-3"
           href="{{ route('store.products.index') }}">
            <i class="bi bi-bag-heart me-2"></i>
            Shoply
        </a>


        {{-- Mobile Menu Button --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#shoplyNavbar"
                aria-controls="shoplyNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        {{-- Navbar Content --}}
        <div class="collapse navbar-collapse" id="shoplyNavbar">

            {{-- Main Navigation --}}
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                {{-- Home --}}
                <li class="nav-item">
                    <a class="nav-link text-white"
                       href="{{ route('store.products.index') }}">
                        Home
                    </a>
                </li>


                {{-- Shop --}}
                <li class="nav-item">
                    <a class="nav-link text-white"
                       href="{{ route('store.products.index') }}">
                        Shop
                    </a>
                </li>


                @auth

                    {{-- My Cart --}}
                    <li class="nav-item">
                        <a class="nav-link text-white"
                           href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3 me-1"></i>
                            My Cart
                        </a>
                    </li>


                    {{-- My Orders --}}
                    <li class="nav-item">
                        <a class="nav-link text-white"
                           href="{{ route('orders.index') }}">
                            <i class="bi bi-box-seam me-1"></i>
                            My Orders
                        </a>
                    </li>


                    {{-- User Dropdown --}}
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle text-white"
                           href="#"
                           id="userDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name }}

                        </a>


                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow"
                            aria-labelledby="userDropdown">

                            <li>
                                <span class="dropdown-item-text text-muted small">
                                    Signed in as
                                    <strong>{{ auth()->user()->email }}</strong>
                                </span>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('orders.index') }}">
                                    <i class="bi bi-box-seam me-2"></i>
                                    My Orders
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('cart.index') }}">
                                    <i class="bi bi-cart3 me-2"></i>
                                    My Cart
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form action="{{ route('logout') }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </li>

                        </ul>

                    </li>

                @else

                    {{-- Guest Buttons --}}
                    <li class="nav-item">
                        <a href="{{ route('login') }}"
                           class="btn btn-outline-light px-4">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('register') }}"
                           class="btn btn-light text-primary fw-semibold px-4">
                            Register
                        </a>
                    </li>

                @endauth

            </ul>

        </div>

    </div>

</nav>


    <!-- Page content -->
    <main class="store-content">
        <div class="container">

            @yield('content')

        </div>
    </main>

    <!-- Footer -->
    <footer class="store-footer">
        <div class="container">
            <p class="mb-0">
                &copy; {{ date('Y') }} Shoply. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>
