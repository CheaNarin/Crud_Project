@extends('layout.app')
@section('title','Category List')
@section('content')
 <div class="container">
    <div class="d-flex justify-content-between pt-2">
        <div class="text-info"><h1>Categories Product</h1></div>
    <div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Add New Category</a>
    </div>
    </div>
    <table  border="2" class="table table-striped  text-center align-middle table-hover">
        <thead >
            <tr class="bg bg-danger">
            <th>Category ID</th>
            <th> Category Name</th>
           
            <th>Description</th>
            <th>Action</th>

        </tr>
        </thead>
        @foreach ($categories as $cat )
        <tbody>
            <tr>
                <!-- <td>{{ $cat['id'] }}</td>
                <td>{{ $cat['name'] }}</td>
                <td>{{ $cat['description'] }} </td> -->
                 <td>{{ $cat->id}}</td>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->description }} </td>
                <td class="d-flex justify-content-center gap-2">
                    <!-- <a href="{{ route('categories.edit',$cat->id) }}" class="btn btn-warning">Edit</a> -->
                     <form action="{{ route('categories.edit',$cat->id) }}" method="POST">
                        @csrf
                       @method('GET')
                        <button type="submit" class="btn btn-warning" >Edit</button>
                    </form>
                    <form action="{{ route('categories.destroy',$cat->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are You Sure to delete this category?')">Delete</button>
                    </form>
                </td>
            </tr>
        </tbody>
            
        @endforeach
    </table>
    {{ $categories->links() }}
 </div>

@endsection()
