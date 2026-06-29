<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h1>Add Product</h1>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Category</label><br>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
    </div>

    <br>

    <div>
        <label>Description</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
    </div>

    <br>

    <div>
        <label>Price</label><br>
        <input type="number" name="price" step="0.01" value="{{ old('price') }}">
    </div>

    <br>

    <div>
        <label>Stock</label><br>
        <input type="number" name="stock" value="{{ old('stock') }}">
    </div>

    <br>

    <div>
        <label>Image</label><br>
        <input type="file" name="image">
    </div>

    <br>

    <button type="submit">Save Product</button>

</form>

</body>
</html>