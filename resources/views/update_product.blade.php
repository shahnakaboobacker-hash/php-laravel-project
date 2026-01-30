@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2 class="text-center mb-4">Update Product</h2>

    <form action="{{ route('updateproduct.save', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3 text-center">
            <label class="form-label fw-bold">Current Image:</label><br>

            <img src="{{ asset('storage/' . $product->photo) }}" 
                 width="200" height="200" class="rounded mb-3">

            <input type="file" name="photo" class="form-control mt-2">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Description:</label>
            <textarea class="form-control" name="description" required>{{ $product->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Price:</label>
            <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Quantity:</label>
            <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}" required>
        </div>

        <!-- FIXED UPDATE BUTTON -->
        <button type="submit" class="btn btn-primary w-100">
            Update Product
        </button>

    </form>

</div>

@endsection
