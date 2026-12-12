
@extends('layouts.app')

@section('title', 'Categories | Shoply')

@section('content')

<div class="page-card">


    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    
    <!-- Page heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Categories</h2>
            <p class="text-muted mb-0">
                Manage your product categories
            </p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="btn btn-primary">
            + Add Category
        </a>
    </div>

    <!-- Categories table -->
    @if($categories->isEmpty())

        <div class="text-center py-5">
            <h5>No categories yet</h5>
            <p class="text-muted">
                Start by adding your first category.
            </p>
        </div>

    @else

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($categories as $category)

                    <tr>
                        <td>{{ $category->id }}</td>

                        <td class="fw-semibold">
                            {{ $category->name }}
                        </td>

                        <td class="text-muted">
                            {{ $category->description ?: 'No description' }}
                        </td>

                        <td class="text-end">

                            <a href="{{ route('categories.show', $category) }}"
                               class="btn btn-sm btn-outline-info">
                                View
                            </a>

                            <a href="{{ route('categories.edit', $category) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            <form
                                action="{{ route('categories.destroy', $category) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this category?')">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection
