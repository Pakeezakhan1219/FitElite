<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
</head>
<body>

<h1>Edit Category</h1>

<form action="{{ route('categories.update', $category->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name', $category->name) }}">
    </div>

    <br>

    <div>
        <label>Description</label><br>
        <textarea name="description">{{ old('description', $category->description) }}</textarea>
    </div>

    <br>

    <button type="submit">
        Update Category
    </button>

</form>

</body>
</html>