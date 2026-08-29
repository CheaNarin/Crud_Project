@extends('layout.app');
@section('title','Create Categories');
@section('content')
    
<form method="POST" class="card px-5 py-4 w-75" action="{{ route('categories.update',$category->id) }}">
    @csrf
   @method('PUT')
    <div class="text-center text-primary fs-1">Update Category</div>
    <div class="mb-3">
  <label for="formGroupExampleInput" class="form-label">Category Name</label>
  <input type="text" class="form-control" id="formGroupExampleInput" name="name" placeholder="enter name of categories" value="{{ $category['name']}}" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Description</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="description" placeholder="Write your idea" value="{{ $category['description']}}">
</div>
<div>
    <button type="submit" name="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a> 
   
</div>
</form>

@endsection
