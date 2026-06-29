<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
</head>
<body>

    <h1>Categories</h1>

    @foreach ($categories as $category)
        <p>{{ $category->name }}</p>
    @endforeach

</body>
</html>