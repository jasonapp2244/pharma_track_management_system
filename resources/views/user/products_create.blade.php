@extends('layouts.admin')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="row">
                <div class="col-lg-12 mx-auto">
                    <div class="card">
                        <div class="card-body p-4">
                            <h5 class="mb-4">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h5>

                            {{-- <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $product->id ?? '' }}"> --}}

                            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $product->id ?? '' }}">

                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Product Name</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $product->name ?? '') }}" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-9">
                                        <textarea name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Price</label>
                                    <div class="col-sm-9">
                                        <input type="number" step="0.01" name="price" class="form-control"
                                            value="{{ old('price', $product->price ?? '') }}" required>
                                    </div>
                                </div>

                                {{-- 📏 Width & Height Side by Side --}}
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Dimensions</label>
                                    <div class="col-sm-4">
                                        <input type="number" step="0.01" name="width" id="width"
                                            class="form-control" value="{{ old('width', $product->width ?? '') }}"
                                            placeholder="Width">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="number" step="0.01" name="height" id="height"
                                            class="form-control" value="{{ old('height', $product->height ?? '') }}"
                                            placeholder="Height">
                                    </div>
                                </div>

                                {{-- 🧮 Area (auto-calculated display only) --}}
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Calculated Area</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="area" class="form-control"
                                            value="{{ old('area', $product->area ?? 0) }}" readonly>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Image</label>
                                    <div class="col-sm-9">
                                        <input type="file" name="image" id="imageInput" class="form-control">

                                        {{-- 🖼 Existing image preview (for edit mode) --}}
                                        @if (isset($product) && $product->image)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . $product->image) }}" width="100" class="mt-2">
                                                {{-- <img id="previewImage" src="{{ asset($product->image) }}"
                                                    alt="Product Image" width="100" class="border rounded"> --}}
                                            </div>
                                        @else
                                            {{-- 🆕 Empty preview (for add mode) --}}
                                            <div class="mt-2">
                                                <img id="previewImage" src="#" alt="Preview Image" width="100"
                                                    class="border rounded d-none">
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Stock</label>
                                    <div class="col-sm-9">
                                        <input type="number" name="stock" class="form-control"
                                            value="{{ old('stock', $product->stock ?? '') }}">
                                    </div>
                                </div>

                                {{-- <div class="row mb-3">
                                <label class="col-sm-3 col-form-label">Min Stock</label>
                                <div class="col-sm-9">
                                    <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock', $product->min_stock ?? '') }}">
                                </div>
                            </div> --}}

                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Status</label>
                                    <div class="col-sm-9">
                                        <select name="status" class="form-select">
                                            <option value="1"
                                                {{ old('status', $product->status ?? '') == 1 ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0"
                                                {{ old('status', $product->status ?? '') == 0 ? 'selected' : '' }}>Inactive
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-9">
                                        <div class="d-md-flex d-grid align-items-center gap-3">
                                            <button type="submit" class="btn btn-primary px-4">Save</button>
                                            <a href="{{ url()->previous() }}" class="btn btn-light px-4">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div><!--end row-->
        </div>
    </div>

    {{-- 🧮 JS: Auto Calculate Area in Form --}}
    <script>
        document.addEventListener('input', function() {
            const w = parseFloat(document.getElementById('width').value) || 0;
            const h = parseFloat(document.getElementById('height').value) || 0;
            document.getElementById('area').value = (w * h).toFixed(2);
        });


        // 🖼 JS: Image Preview
        document.getElementById('imageInput').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('previewImage');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                preview.src = '#';
                preview.classList.add('d-none');
            }
        });
    </script>
@endsection
