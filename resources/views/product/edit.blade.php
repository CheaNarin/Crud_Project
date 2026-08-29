@extends('layout.app');
@section('title','Create Categories');
@section('content')
    
<form enctype="multipart/form-data" method="POST" class="card px-5 py-4 w-75" action="{{ route('product.update',$product->id) }}">
    @csrf
    @method('PUT')
    <div class="text-center text-primary fs-1">Update Product</div>
    <div class="mb-3">
  <label for="formGroupExampleInput" class="form-label">Product Name</label>
  <input type="text" class="form-control" id="formGroupExampleInput" name="name" placeholder="enter name of products" value="{{ $product->name }}" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Category ID</label>
  <select type="text" class="form-control" id="formGroupExampleInput2" name="category_id" value="{{ $product->image }}" required>
    <option value="">Select Category</option>
    @foreach ($category as $cate )
    <option value="{{ $cate->id }}" {{ old('category_id',$product->category_id)== $cate->id ? 'selected': '' }}>
      {{ $cate->name }}
    </option>
    
      
    @endforeach
</select>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Price</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" value="{{ $product->price}}" name="price" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Quantity</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" value="{{$product->qty}}" name="qty" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Code</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" value="{{ $product->code }}" name="code" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Description</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" value="{{  $product->description }}" name="description" required>
</div>
<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control" value="{{ $product->status }}">
        <option value="Available">Available</option>
        <option value="Unavailable">Unavailable</option>
    </select>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2"  class="form-label">Image</label>
  <input type="file" accept="image/*" class="form-control" id="formGroupExampleInput2" value="{{ $product->image }}" name="image" required>
</div>
<div>
    <button type="submit" name="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a> 
   
</div>
</form>

@endsection
