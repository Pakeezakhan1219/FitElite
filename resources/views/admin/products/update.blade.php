<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

    <h1>Edit Product</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div>
            <label>Category</label><br>
            <select name="category_id">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">
        </div>

        <br>

        <div>
            <label>Description</label><br>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>
        </div>

        <br>

        <div>
            <label>Price</label><br>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}">
        </div>

        <br>

        <div>
            <label>Stock</label><br>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
        </div>

        <br>

        @if($product->image)
            <div>
                <label>Current Image</label><br>
                <img src="{{ asset('storage/' . $product->image) }}" width="150">
            </div>

            <br>
        @endif

        <div>
            <label>Change Image</label><br>
            <input type="file" name="image">
        </div>

        <br>

        <button type="submit">
            Update Product
        </button>

        <a href="{{ route('products.index') }}">
            Cancel
        </a>

    </form>

</body>
</html>