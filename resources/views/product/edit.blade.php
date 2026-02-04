<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="bg-dark py-3">
    <h3 class="text-white text-center">Edit Product</h3>
</div>

<div class="container mt-4">

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-dark">Back</a>
    </div>

    <div class="card shadow-lg">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('products.update',$product->id) }}"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Name --}}
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name',$product->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- SKU --}}
                <div class="mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text"
                           name="sku"
                           value="{{ old('sku',$product->sku) }}"
                           class="form-control @error('sku') is-invalid @enderror">
                    @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Price --}}
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number"
                           step="0.01"
                           name="price"
                           value="{{ old('price',$product->price) }}"
                           class="form-control @error('price') is-invalid @enderror">
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description',$product->description) }}</textarea>
                </div>

                {{-- Current Image --}}
                @if($product->image)
                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="{{ asset('uploads/'.$product->image) }}" width="120">
                    </div>
                @endif

                {{-- New Image --}}
                <div class="mb-3">
                    <label class="form-label">Change Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button class="btn btn-primary">
                    Update Product
                </button>

            </form>

        </div>
    </div>

</div>
</body>
</html>
