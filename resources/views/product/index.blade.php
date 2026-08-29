@extends('layout.app')
@section('title', 'Category List')
@section('content')
    <div class="container">

        <table border="2" class="table table-striped  text-center align-middle table-hover">

            <thead>
                <tr>
                    <div class="d-flex justify-content-between pt-2">
                        <div class="text-info">
                            <h1>Product Categories</h1>
                        </div>
                        <div>
                            <a href="{{ route('product.create') }}" class="btn btn-primary">+ Add New Category</a>
                        </div>
                    </div>
                </tr>
                <tr class="table table-dark">
                    <th>Product ID</th>

                    <th>Product Name</th>
                    <th>Category </th>

                    <th>Price</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Code</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Action</th>

                </tr>
            </thead>

            <tbody>
                @foreach ($product as $pro)
                    <tr>


                        <td>{{ $pro["id"] }}</td>
                        <td>{{ $pro["name"] }}</td>
                        <td>{{ $pro->category->name }}</td>
                        <td>{{ $pro["price"] }} </td>
                        <td>{{ $pro["qty"] }}</td>
                        <td>{{ $pro["status"] }}</td>
                        <td>{{ $pro["code"] }}</td>
                        <td>{{ $pro["description"] }}</td>
                        <td style="width: 70px; height: 70px;" >
                            <img src="{{ asset('storage/' . $pro->image) }}" alt="{{ $pro->name }}" 
                            width="100%" height="100%"
                                style="object-fit: cover;">
                        </td>
                        <td class="d-flex justify-content-center align-items-center gap-2" style="height: 70px;">
                            <a href="{{ route('product.edit', $pro->id) }}" class="btn btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('product.destroy', $pro->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                    Delete
                                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>


        </table>

        {{ $product->links() }}
    </div>

@endsection()