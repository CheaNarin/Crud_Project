@extends('layout.app');
@section('title','Create Categories');
@section('content')
    
<form method="POST" class="card px-5 py-4 w-75" action="{{ route('categories.store') }}">
    @csrf
    <div class="text-center text-primary fs-1">Create Category</div>
    <div class="mb-3">
  <label for="formGroupExampleInput" class="form-label">Category Name</label>
  <input type="text" value="" class="form-control" id="formGroupExampleInput" name="name" placeholder="enter name of categories" required>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Description</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="description" placeholder="Write your idea">
</div>
<div>
    <button type="submit" name="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a> 
   
</div>
</form>

@endsection
