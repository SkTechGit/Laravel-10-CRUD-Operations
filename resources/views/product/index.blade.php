<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Products List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="bg-dark py-3">
    <h3 class="text-white text-center">Products</h3>
</div>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            Add Product
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>SKU</th>
            <th>Price</th>
            <th>Description</th>
            <th width="120">Image</th>
            <th width="160">Actions</th>
        </tr>
        </thead>

        <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->description }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('uploads/'.$product->image) }}" width="60">
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit',$product->id) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('products.destroy',$product->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No products found</td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
