<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>POS - Create Account</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="row bg-white shadow-lg rounded-4 overflow-hidden" style="max-width: 1000px; width: 100%;">

            <!-- Left Side -->
            <div class="col-lg-5 bg-primary text-white d-flex align-items-center">

                <div class="p-5">

                    <div class="mb-4">
                        <div class="bg-white text-primary rounded-3 d-inline-flex
                                    align-items-center justify-content-center" style="width: 55px; height: 55px;">

                            <i class="bi bi-shop fs-3"></i>

                        </div>
                    </div>

                    <h1 class="fw-bold mb-3">
                        POS System
                    </h1>

                    <h4 class="fw-semibold mb-3">
                        Create your account
                    </h4>

                    <p class="text-white-50 mb-4">
                        Register your account to manage sales, products,
                        customers, and your daily business operations.
                    </p>

                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                        <span>Easy sales management</span>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                        <span>Manage products and inventory</span>
                    </div>

                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                        <span>Secure user accounts</span>
                    </div>

                </div>

            </div>


            <!-- Right Side -->
            <div class="col-lg-7">

                <div class="p-4 p-md-5">

                    <!-- Header -->
                    <div class="mb-4">

                        <h3 class="fw-bold mb-1">
                            Create Account
                        </h3>

                        <p class="text-muted mb-0">
                            Enter your information to get started.
                        </p>

                    </div>


                    <form method="POST" action="{{ route('register') }}">
                         @csrf

                        <!-- Full Name -->
                        <div class="mb-3">

                            <label for="name" class="form-label fw-semibold">
                                Username
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Enter your full name" required>

                            </div>

                        </div>


                        <!-- Username & Phone -->
                      

                          


                            <div class="col-md-6 mb-3 w-100">

                                <label for="phone" class="form-label fw-semibold">
                                    Phone
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-telephone"></i>
                                    </span>

                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        placeholder="Phone number" required>

                                </div>

                            </div>

                   


                        <!-- Email -->
                        <div class="mb-3">

                            <label for="email" class="form-label fw-semibold">
                                Email Address
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="example@gmail.com" required>

                            </div>

                        </div>





                        <!-- Password -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label for="password" class="form-label fw-semibold">
                                    Password
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Password" required>

                                </div>

                            </div>


                            <div class="col-md-6 mb-3">

                                <label for="password_confirmation" class="form-label fw-semibold">
                                    Confirm Password
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-shield-lock"></i>
                                    </span>

                                    <input type="password" class="form-control" id="confirm_password"
                                        name="password_confirmation" placeholder="Confirm password" required>

                                </div>

                            </div>

                        </div>


                        <!-- Terms -->
                        <div class="form-check mb-4">

                            <input class="form-check-input" type="checkbox" id="terms" required>

                            <label class="form-check-label text-muted" for="terms">

                                I agree to the
                                <a href="#" class="text-primary text-decoration-none">
                                    Terms & Conditions
                                </a>

                            </label>

                        </div>


                        <!-- Register Button -->
                        <div class="d-grid mb-4">

                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">

                                <i class="bi bi-person-plus me-2"></i>
                                Create Account

                            </button>

                        </div>

                    </form>


                    <!-- Login -->
                    <div class="text-center">

                        <span class="text-muted">
                            Already have an account?
                        </span>

                        <a href="{{ route('auth.login') }}" class="text-primary fw-semibold text-decoration-none">

                            Sign In

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>