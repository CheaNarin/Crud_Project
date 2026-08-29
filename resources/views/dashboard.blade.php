@extends('layout.app');
@section('title','Create Categories');
@section('content')
    

<div class="container-fluid py-4 bg-light min-vh-100">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Dashboard</h2>
            <p class="text-secondary mb-0">
                Welcome back, Admin 👋
            </p>
        </div>

        <a href="#" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Add Product
        </a>

    </div>


    <!-- Statistics -->
    <div class="row g-4 mb-4">

        <!-- Products -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-secondary mb-1">
                                Total Products
                            </p>

                            <h3 class="fw-bold mb-1">
                                250
                            </h3>

                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i>
                                12% this month
                            </small>
                        </div>

                        <div class="bg-primary-subtle text-primary
                            rounded-3 p-3">

                            <i class="bi bi-box-seam fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Categories -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-secondary mb-1">
                                Categories
                            </p>

                            <h3 class="fw-bold mb-1">
                                25
                            </h3>

                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i>
                                5 new
                            </small>

                        </div>

                        <div class="bg-success-subtle text-success
                            rounded-3 p-3">

                            <i class="bi bi-grid-fill fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Stock -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-secondary mb-1">
                                Total Stock
                            </p>

                            <h3 class="fw-bold mb-1">
                                1,250
                            </h3>

                            <small class="text-warning">
                                <i class="bi bi-exclamation-circle"></i>
                                18 low stock
                            </small>

                        </div>

                        <div class="bg-warning-subtle text-warning
                            rounded-3 p-3">

                            <i class="bi bi-boxes fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Sales -->
        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-secondary mb-1">
                                Total Sales
                            </p>

                            <h3 class="fw-bold mb-1">
                                $8,540
                            </h3>

                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i>
                                18% this month
                            </small>

                        </div>

                        <div class="bg-danger-subtle text-danger
                            rounded-3 p-3">

                            <i class="bi bi-cart-check-fill fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Main Content -->
    <div class="row g-4">

        <!-- Recent Products -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white
                    d-flex justify-content-between align-items-center">

                    <h5 class="fw-bold mb-0">
                        Recent Products
                    </h5>

                    <a href="#" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>

                </div>


                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>
                                    <th class="px-4">Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td class="px-4 fw-semibold">
                                        iPhone 15
                                    </td>

                                    <td>
                                        Electronics
                                    </td>

                                    <td>
                                        $799
                                    </td>

                                    <td>
                                        25
                                    </td>

                                    <td>
                                        <span class="badge text-bg-success">
                                            In Stock
                                        </span>
                                    </td>

                                </tr>


                                <tr>

                                    <td class="px-4 fw-semibold">
                                        MacBook Air
                                    </td>

                                    <td>
                                        Electronics
                                    </td>

                                    <td>
                                        $999
                                    </td>

                                    <td>
                                        12
                                    </td>

                                    <td>
                                        <span class="badge text-bg-success">
                                            In Stock
                                        </span>
                                    </td>

                                </tr>


                                <tr>

                                    <td class="px-4 fw-semibold">
                                        Headphones
                                    </td>

                                    <td>
                                        Accessories
                                    </td>

                                    <td>
                                        $120
                                    </td>

                                    <td>
                                        5
                                    </td>

                                    <td>
                                        <span class="badge text-bg-warning">
                                            Low Stock
                                        </span>
                                    </td>

                                </tr>


                                <tr>

                                    <td class="px-4 fw-semibold">
                                        Smart Watch
                                    </td>

                                    <td>
                                        Accessories
                                    </td>

                                    <td>
                                        $250
                                    </td>

                                    <td>
                                        0
                                    </td>

                                    <td>
                                        <span class="badge text-bg-danger">
                                            Out of Stock
                                        </span>
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>


        <!-- Stock Overview -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">
                        Stock Overview
                    </h5>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span>Electronics</span>
                            <strong>75%</strong>

                        </div>

                        <div class="progress" style="height: 8px;">

                            <div class="progress-bar"
                                style="width: 75%">
                            </div>

                        </div>

                    </div>


                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span>Accessories</span>
                            <strong>60%</strong>

                        </div>

                        <div class="progress" style="height: 8px;">

                            <div class="progress-bar bg-success"
                                style="width: 60%">
                            </div>

                        </div>

                    </div>


                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span>Clothing</span>
                            <strong>45%</strong>

                        </div>

                        <div class="progress" style="height: 8px;">

                            <div class="progress-bar bg-warning"
                                style="width: 45%">
                            </div>

                        </div>

                    </div>


                    <div>

                        <div class="d-flex justify-content-between mb-2">

                            <span>Others</span>
                            <strong>30%</strong>

                        </div>

                        <div class="progress" style="height: 8px;">

                            <div class="progress-bar bg-danger"
                                style="width: 30%">
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Low Stock -->
            <div class="alert alert-warning border-0 shadow-sm mt-4">

                <div class="d-flex">

                    <i class="bi bi-exclamation-triangle-fill
                        fs-4 me-3"></i>

                    <div>

                        <h6 class="fw-bold">
                            Low Stock Alert
                        </h6>

                        <p class="mb-2">
                            18 products have low stock.
                        </p>

                        <a href="#" class="alert-link">
                            Check Inventory
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


@endsection
