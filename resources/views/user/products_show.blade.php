@extends('layouts.admin')

@section('content')
<div class="page-wrapper">
    <div class="page-content">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-uppercase mb-0">Product Details</h4>
            <a href="#" class="btn btn-dark btn-sm">
                <i class="bx bx-arrow-back"></i> Back to Products
            </a>
        </div>

        <!-- Product Card -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-5">

                <!-- Top Info -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-8">
                        <h4 class="fw-bold mb-1 text-primary">{{ $product->name }}</h4>
                        <p class="text-muted mb-1">
                            {{ $product->category ?? 'Uncategorized' }}
                        </p>
                        <div class="mt-2">
                            <p class="mb-0"><strong>Product Code:</strong> {{ $product->product_code ?? 'N/A' }}</p>
                            <p class="mb-0"><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</p>
                            <p class="mb-0"><strong>Barcode:</strong> {{ $product->barcode ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                         <img src="{{ asset('storage/' . $product->image) }}" alert="{{ $product->name }}"
                             class="rounded shadow-sm border"
                             style="max-height: 130px; object-fit: cover;">
                    </div>
                </div>

                <hr class="my-4">

                <!-- Description & Specs -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-uppercase">Description</h6>
                        <p class="text-muted mt-2" style="line-height: 1.7;">
                            {{ $product->description ?? 'No description available for this product.' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold text-uppercase">Specifications</h6>
                        <table class="table table-bordered table-sm align-middle mt-2 mb-0 shadow-sm">
                            <tbody>
                                <tr>
                                    <th class="bg-light" width="40%">Width</th>
                                    <td>{{ $product->width ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Height</th>
                                    <td>{{ $product->height ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Area</th>
                                    <td>{{ $product->area ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Stock</th>
                                    <td>
                                        @if($product->stock <= $product->min_stock)
                                            <span class="text-danger fw-bold">{{ $product->stock }}</span>
                                            <small class="text-danger">(Low stock)</small>
                                        @else
                                            {{ $product->stock }}
                                        @endif
                                    </td>
                                </tr>
                                {{-- <tr>
                                    <th class="bg-light">Min. Stock</th>
                                    <td>{{ $product->min_stock ?? 0 }}</td>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Pricing & Status -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-1 text-uppercase">Price</h6>
                        <h3 class="text-success fw-bold mb-0">${{ number_format($product->price, 2) }}</h3>
                    </div>
                    <div class="col-md-6 text-end">
                        <p class="mb-2"><strong>Status:</strong>
                            @if ($product->status == 'active')
                                <span class="badge bg-success px-3 py-2">Active</span>
                            @else
                                <span class="badge bg-danger px-3 py-2">Inactive</span>
                            @endif
                        </p>
                        <p class="text-muted mb-0">
                            <small>Created: {{ $product->created_at->format('d M Y, h:i A') }}</small><br>
                            <small>Updated: {{ $product->updated_at->format('d M Y, h:i A') }}</small>
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">
                        <i class="bx bx-edit"></i> Edit
                    </a>

                    <a href="{{ route('admin.products.sell', $product->id) }}" class="btn btn-success">
                        <i class="bx bx-cart"></i> Record Sale
                    </a>

                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bx bx-trash"></i> Delete
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
