@extends('layouts.admin')

@section('content')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <h6 class="mb-0 text-uppercase">All Products</h6>
        <hr />

        {{-- @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif --}}
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.products.create', 0) }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Add New Product
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="productsTable" class="table table-striped table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Width</th>
                                <th>Height</th>
                                <th>Area</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" width="50" height="50" class="rounded">

                                            {{-- <img src="{{ asset($product->image) }}" width="50" height="50" class="rounded"> --}}
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>${{ number_format($product->price, 2) }}</td>
                                    <td>{{ $product->width }}</td>
                                    <td>{{ $product->height }}</td>
                                    <td>{{ $product->area }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        @if($product->status == 1 || $product->status == 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-sm btn-info text-white">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
<!--end page wrapper -->

{{-- ✅ DataTable initialization --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#productsTable').DataTable({
            order: [[0, 'desc']]
        });
    });
</script>
@endsection

