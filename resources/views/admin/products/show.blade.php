<!DOCTYPE html>
<html>
<head>
    <title>Product Details</title>
</head>
<body>

<h1>Product Details</h1>

<p><strong>Category:</strong> {{ $product->category->name }}</p>

<p><strong>Name:</strong> {{ $product->name }}</p>

<p><strong>Description:</strong> {{ $product->description }}</p>

<p><strong>Price:</strong> Rs. {{ $product->price }}</p>

<p><strong>Stock:</strong> {{ $product->stock }}</p>

@if($product->image)

    <img src="{{ asset('storage/'.$product->image) }}" width="200">

@endif

<br><br>

<a href="{{ route('products.index') }}">
    Back
</a>

</body>
</html>