<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
</head>
<body>

    <h1>Categories</h1>

    <a href="{{ route('categories.create') }}">Add New Category</a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description }}</td>
                    <td>
                        <!-- Show -->
                        <a href="{{ route('categories.show', $category->id) }}">Show</a>

                        <!-- Edit -->
                        <a href="{{ route('categories.edit', $category->id) }}">Edit</a>

                        <!-- Delete -->
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" onclick="return confirm('Are you sure you want to delete this category?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</body>
</html>