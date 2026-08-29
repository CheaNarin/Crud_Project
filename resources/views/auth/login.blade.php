
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>POS - Login</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="row bg-white shadow-lg rounded-4 overflow-hidden"
             style="max-width: 950px; width: 100%;">

            <!-- Left Side -->
            <div class="col-lg-5 bg-primary text-white d-flex align-items-center">

                <div class="p-5">

                    <!-- Logo -->
                    <div class="mb-4">

                        <div class="bg-white text-primary rounded-3 d-inline-flex
                                    align-items-center justify-content-center"
                             style="width: 60px; height: 60px;">

                            <i class="bi bi-shop fs-2"></i>

                        </div>

                    </div>

                    <h1 class="fw-bold mb-3">
                        POS System
                    </h1>

                    <h5 class="fw-semibold mb-3">
                        Welcome back!
                    </h5>

                    <p class="text-white-50 mb-4">
                        Sign in to manage your sales, products,
                        inventory, customers, and business.
                    </p>

                    <!-- Features -->
                    <div class="d-flex align-items-center mb-3">

                        <i class="bi bi-check-circle-fill me-3 fs-5"></i>

                        <span>
                            Manage your products
                        </span>

                    </div>

                    <div class="d-flex align-items-center mb-3">

                        <i class="bi bi-check-circle-fill me-3 fs-5"></i>

                        <span>
                            Track your inventory
                        </span>

                    </div>

                    <div class="d-flex align-items-center">

                        <i class="bi bi-check-circle-fill me-3 fs-5"></i>

                        <span>
                            Manage your sales
                        </span>

                    </div>

                </div>

            </div>


            <!-- Right Side -->
            <div class="col-lg-7">

                <div class="p-4 p-md-5">

                    <!-- Header -->
                    <div class="mb-4">

                        <h3 class="fw-bold mb-1">
                            Sign In
                        </h3>

                        <p class="text-muted mb-0">
                            Enter your account details to continue.
                        </p>

                    </div>


                    <form action="{{ route('auth.login') }}" method="POST">
                        @csrf

                        <!-- Email / Username -->
                        <div class="mb-4">

                            <label
                                for="login"
                                class="form-label fw-semibold">

                                Email or Username

                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="login"
                                    name="email"
                                    placeholder="Enter email or username"
                                    required>

                            </div>

                        </div>


                        <!-- Password -->
                        <div class="mb-3">

                            <div class="d-flex justify-content-between">

                                <label
                                    for="password"
                                    class="form-label fw-semibold">

                                    Password

                                </label>

                                <a
                                    href="#"
                                    class="text-primary text-decoration-none small">

                                    Forgot password?

                                </a>

                            </div>


                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Enter your password"
                                    required>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword()">

                                    <i
                                        class="bi bi-eye"
                                        id="eyeIcon">
                                    </i>

                                </button>

                            </div>

                        </div>


                        <!-- Remember Me -->
                        <div class="form-check mb-4">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="remember"
                                name="remember">

                            <label
                                class="form-check-label text-muted"
                                for="remember">

                                Remember me

                            </label>

                        </div>


                        <!-- Login Button -->
                        <div class="d-grid mb-4">

                            <button
                                type="submit"
                                class="btn btn-primary btn-lg fw-semibold">

                                <i class="bi bi-box-arrow-in-right me-2"></i>

                                Sign In

                            </button>

                        </div>

                    </form>


                    <!-- Register -->
                    <div class="text-center">

                        <span class="text-muted">
                            Don't have an account?
                        </span>

                        <a
                            href="{{ route('auth.register') }}"
                            class="text-primary fw-semibold text-decoration-none">

                            Create Account

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Show / Hide Password -->
    <script>

        function togglePassword() {

            const password = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");

            if (password.type === "password") {

                password.type = "text";

                eyeIcon.classList.remove("bi-eye");
                eyeIcon.classList.add("bi-eye-slash");

            } else {

                password.type = "password";

                eyeIcon.classList.remove("bi-eye-slash");
                eyeIcon.classList.add("bi-eye");

            }

        }

    </script>


    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>

