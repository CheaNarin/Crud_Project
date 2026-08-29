@extends('layout.app');
@section('title','Create Categories');
@section('content')
    
<form enctype="multipart/form-data" method="POST" class="card px-5 py-4 w-75" action="{{ route('product.store') }}">
    @csrf
    <div class="text-center text-primary fs-1">Create Product</div>
    <div class="mb-3">
  <label for="formGroupExampleInput" class="form-label">Product Name</label>
  <input type="text" class="form-control" id="formGroupExampleInput" name="name" placeholder="enter name of products" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Category ID</label>
  <select type="text" class="form-control" id="formGroupExampleInput2" name="category_id" required>
    <option value="">Select Category</option>
    @foreach ($category as $cate )
    <option value="{{ $cate->id }}">
      {{ $cate->name }}
    </option>
   
      
    @endforeach
     </select>
</div>
<div class="mb-3">
  <label for="price" class="form-label">Price</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="price" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Quantity</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="qty" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Code</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="code" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Description</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="description" required>
</div>
<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="Available">Available</option>
        <option value="Unavailable">Unavailable</option>
    </select>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2"  class="form-label">Image</label>
  <input type="file" accept="image/*" class="form-control" id="formGroupExampleInput2" name="image" required>
</div>
<div>
    <button type="submit" name="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a> 
   
</div>
</form>

@endsection
