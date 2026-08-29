
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Product Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">

        <div class="container">

            <a class="navbar-brand fw-bold text-primary fs-4" href="/">
                <i class="bi bi-shop"></i>
                MyStore
            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#products">
                            Products
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('loginForm') }}"
                           class="btn btn-primary px-4">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Hero -->
    <section class="bg-white py-5">

        <div class="container">

            <div class="row align-items-center py-5">

                <!-- Text -->
                <div class="col-lg-6">

                    <span class="badge text-bg-primary px-3 py-2 mb-3">
                        Product Management System
                    </span>

                    <h1 class="display-4 fw-bold">
                        Manage Your
                        <span class="text-primary">
                            Products Easily
                        </span>
                    </h1>

                    <p class="lead text-secondary mt-3">
                        A simple and efficient system to manage
                        products, categories, prices and inventory
                        in one place.
                    </p>

                    <div class="mt-4">

                        <a href="{{ route('loginForm') }}"
                           class="btn btn-primary btn-lg px-4 me-2">

                            <i class="bi bi-box-arrow-in-right"></i>
                            Get Started

                        </a>

                        <a href="#about"
                           class="btn btn-outline-primary btn-lg px-4">

                            Learn More

                        </a>

                    </div>

                </div>


                <!-- Product Dashboard -->
                <div class="col-lg-6 mt-5 mt-lg-0">

                    <div class="card border-0 shadow">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between
                                align-items-center mb-4">

                                <div>

                                    <h5 class="fw-bold mb-1">
                                        Product Overview
                                    </h5>

                                    <small class="text-secondary">
                                        Store inventory
                                    </small>

                                </div>

                                <i class="bi bi-box-seam
                                    text-primary fs-1"></i>

                            </div>


                            <div class="row g-3">

                                <!-- Products -->
                                <div class="col-6">

                                    <div class="card bg-light border-0">

                                        <div class="card-body">

                                            <i class="bi bi-box-seam
                                                text-primary fs-3"></i>

                                            <p class="text-secondary
                                                mb-1 mt-2">
                                                Products
                                            </p>

                                            <h3 class="fw-bold mb-0">
                                                250
                                            </h3>

                                        </div>

                                    </div>

                                </div>


                                <!-- Categories -->
                                <div class="col-6">

                                    <div class="card bg-light border-0">

                                        <div class="card-body">

                                            <i class="bi bi-grid-fill
                                                text-success fs-3"></i>

                                            <p class="text-secondary
                                                mb-1 mt-2">
                                                Categories
                                            </p>

                                            <h3 class="fw-bold mb-0">
                                                25
                                            </h3>

                                        </div>

                                    </div>

                                </div>


                                <!-- Stock -->
                                <div class="col-6">

                                    <div class="card bg-light border-0">

                                        <div class="card-body">

                                            <i class="bi bi-boxes
                                                text-warning fs-3"></i>

                                            <p class="text-secondary
                                                mb-1 mt-2">
                                                Stock Items
                                            </p>

                                            <h3 class="fw-bold mb-0">
                                                1,250
                                            </h3>

                                        </div>

                                    </div>

                                </div>


                                <!-- Sales -->
                                <div class="col-6">

                                    <div class="card bg-light border-0">

                                        <div class="card-body">

                                            <i class="bi bi-cart-check-fill
                                                text-danger fs-3"></i>

                                            <p class="text-secondary
                                                mb-1 mt-2">
                                                Sales
                                            </p>

                                            <h3 class="fw-bold mb-0">
                                                520
                                            </h3>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- About -->
    <section id="about" class="py-5">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <span class="text-primary fw-bold">
                        ABOUT THE SYSTEM
                    </span>

                    <h2 class="fw-bold display-6 mt-2">
                        Everything You Need
                        to Manage Products
                    </h2>

                    <p class="text-secondary mt-3">
                        Our product management system helps you
                        organize your products and categories
                        quickly and efficiently.
                    </p>

                    <p class="text-secondary">
                        Keep product information, prices, stock
                        and categories organized in one simple
                        platform.
                    </p>

                    <a href="{{ route('loginForm') }}"
                       class="btn btn-primary px-4">

                        Start Managing

                    </a>

                </div>


                <div class="col-lg-6">

                    <div class="list-group shadow-sm">

                        <div class="list-group-item border-0 p-4">

                            <div class="d-flex">

                                <i class="bi bi-check-circle-fill
                                    text-success fs-4 me-3"></i>

                                <div>

                                    <h6 class="fw-bold mb-1">
                                        Easy Product Management
                                    </h6>

                                    <p class="text-secondary mb-0">
                                        Add, edit and manage products
                                        easily.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="list-group-item border-0 p-4">

                            <div class="d-flex">

                                <i class="bi bi-check-circle-fill
                                    text-success fs-4 me-3"></i>

                                <div>

                                    <h6 class="fw-bold mb-1">
                                        Category Management
                                    </h6>

                                    <p class="text-secondary mb-0">
                                        Organize products into categories.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="list-group-item border-0 p-4">

                            <div class="d-flex">

                                <i class="bi bi-check-circle-fill
                                    text-success fs-4 me-3"></i>

                                <div>

                                    <h6 class="fw-bold mb-1">
                                        Inventory Tracking
                                    </h6>

                                    <p class="text-secondary mb-0">
                                        Keep track of available stock.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="list-group-item border-0 p-4">

                            <div class="d-flex">

                                <i class="bi bi-check-circle-fill
                                    text-success fs-4 me-3"></i>

                                <div>

                                    <h6 class="fw-bold mb-1">
                                        Simple Dashboard
                                    </h6>

                                    <p class="text-secondary mb-0">
                                        See important product information
                                        at a glance.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- Product Features -->
    <section id="products" class="py-5 bg-white">

        <div class="container">

            <div class="text-center mb-5">

                <span class="text-primary fw-bold">
                    FEATURES
                </span>

                <h2 class="fw-bold mt-2">
                    Manage Everything Easily
                </h2>

                <p class="text-secondary">
                    Simple tools for your daily product management.
                </p>

            </div>


            <div class="row g-4">

                <div class="col-md-4">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center p-4">

                            <i class="bi bi-box-seam
                                text-primary display-5"></i>

                            <h5 class="fw-bold mt-3">
                                Products
                            </h5>

                            <p class="text-secondary">
                                Create and manage all your
                                product information.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center p-4">

                            <i class="bi bi-grid-3x3-gap-fill
                                text-success display-5"></i>

                            <h5 class="fw-bold mt-3">
                                Categories
                            </h5>

                            <p class="text-secondary">
                                Organize your products into
                                clear categories.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body text-center p-4">

                            <i class="bi bi-bar-chart-fill
                                text-warning display-5"></i>

                            <h5 class="fw-bold mt-3">
                                Inventory
                            </h5>

                            <p class="text-secondary">
                                Monitor your stock and keep
                                your inventory organized.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- CTA -->
    <section class="py-5">

        <div class="container">

            <div class="bg-primary text-white rounded-3
                shadow p-5 text-center">

                <i class="bi bi-shop display-4"></i>

                <h2 class="fw-bold mt-3">
                    Ready to Manage Your Products?
                </h2>

                <p class="lead">
                    Start managing your products today.
                </p>

                <a href="{{ route('loginForm') }}"
                   class="btn btn-light btn-lg px-4">

                    Login to Dashboard

                </a>

            </div>

        </div>

    </section>


    <!-- Footer -->
    <footer class="bg-dark text-white py-4">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-shop"></i>
                        MyStore
                    </h5>

                    <small class="text-secondary">
                        Product Management System
                    </small>

                </div>

                <div class="col-md-6 text-md-end mt-3 mt-md-0">

                    <small class="text-secondary">
                        © {{ date('Y') }} MyStore
                    </small>

                </div>

            </div>

        </div>

    </footer>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>

