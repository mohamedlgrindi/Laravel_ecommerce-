
@extends('layouts.app')

@section('title', 'Edit Category | Shoply')

@section('content')

<div class="page-card">

    <!-- Page heading -->
    <div class="mb-4">
        <h2 class="fw-bold">Edit Category</h2>
        <p class="text-muted">
            Update the information of this category.
        </p>
    </div>

    <!-- Edit form -->
    <form action="{{ route('categories.update', $category) }}"
          method="POST">

        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3">

            <label for="name" class="form-label">
                Category Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                value="{{ old('name', $category->name) }}"
            >

            @error('name')
                <div class="text-danger mt-1">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <!-- Description -->
        <div class="mb-4">

            <label for="description" class="form-label">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                class="form-control"
                rows="4"
            >{{ old('description', $category->description) }}</textarea>

            @error('description')
                <div class="text-danger mt-1">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <!-- Buttons -->
        <div class="d-flex gap-2">

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Update Category
            </button>

        </div>

    </form>

</div>

@endsection
