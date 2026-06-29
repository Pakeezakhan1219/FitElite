<!DOCTYPE html>
<html>
<head>
    <title>Category Details</title>
</head>
<body>

<h1>Category Details</h1>

<p>
    <strong>Name:</strong>
    {{ $category->name }}
</p>

<p>
    <strong>Description:</strong>
    {{ $category->description }}
</p>

<a href="{{ route('categories.index') }}">
    Back
</a>

</body>
</html>