@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Categories</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>

<div class="row g-4">
    {{-- List of Categories --}}
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Category Name</th>
                            <th class="text-center" style="width: 100px;">Products</th>
                            <th class="text-end pe-3" style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                {{-- Update Form --}}
                                <td class="ps-3">
                                    <form method="POST" action="{{ route('categories.update', $cat) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="name" value="{{ $cat->name }}" class="form-control" required>
                                        <button class="btn btn-outline-primary">Update</button>
                                    </form>
                                </td>
                                
                                {{-- Products Count --}}
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $cat->products_count }}</span>
                                </td>

                                {{-- Delete Action --}}
                                <td class="text-end pe-3">
                                    @if($cat->products_count == 0)
                                        <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete category with products">
                                            Locked
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">No categories yet. Add one on the right.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add New Category --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <h5 class="card-title fw-bold">Add New Category</h5>
                <p class="text-muted small mb-3">Create a new group for your curios (e.g., Wood Carvings, Paintings).</p>
                
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control form-control-lg" placeholder="Category Name" required>
                    </div>
                    <button class="btn btn-success w-100 btn-lg">Save Category</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection