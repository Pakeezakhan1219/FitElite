<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
</head>
<body>

    <h1>Add Category</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div>
            <label>Name</label><br>
            <input type="text" name="name">
        </div>

        <br>

        <div>
            <label>Description</label><br>
            <textarea name="description"></textarea>
        </div>

        <br>

        <button type="submit">
            Save Category
        </button>

    </form>

</body>
</html>