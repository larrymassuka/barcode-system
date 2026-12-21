@extends('layouts.app')

@section('content')
<h1 class="mb-3">Stores</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-3">
    {{-- Add new store --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header fw-semibold">Add new store</div>
            <div class="card-body">
                <form method="POST" action="{{ route('stores.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Code (used at registration)</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="e.g. BR3">
                        @error('code') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Location (optional)</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                    </div>
                    <button class="btn btn-primary">Add Store</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Existing stores --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header fw-semibold">All stores</div>
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Location</th>
                        <th>Active</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($stores as $store)
                    <tr>
                        <form method="POST" action="{{ route('stores.update', $store) }}">
                            @csrf
                            @method('PUT')
                            <td><input type="text" name="name" class="form-control form-control-sm" value="{{ $store->name }}"></td>
                            <td><code>{{ $store->code }}</code></td>
                            <td><input type="text" name="location" class="form-control form-control-sm" value="{{ $store->location }}"></td>
                            <td>
                                <select name="is_active" class="form-select form-select-sm">
                                    <option value="1" @selected($store->is_active)>Yes</option>
                                    <option value="0" @selected(!$store->is_active)>No</option>
                                </select>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">Save</button>
                            </td>
                            <td>
                                <a href="{{ route('stores.show', $store) }}" class="btn btn-sm btn-outline-success">View</a>
                            </td>
                        </form>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection