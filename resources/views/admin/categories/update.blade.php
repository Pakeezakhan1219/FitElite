<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
</head>
<body>

<h1>Categories</h1>

<a href="{{ route('categories.create') }}">
    Add Category
</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Actions</th>
</tr>

@foreach($categories as $category)

<tr>

    <td>{{ $category->id }}</td>

    <td>{{ $category->name }}</td>

    <td>{{ $category->description }}</td>

    <td>

        <a href="{{ route('categories.show', $category->id) }}">
            Show
        </a>

        |

        <a href="{{ route('categories.edit', $category->id) }}">
            Edit
        </a>

        |

        <form action="{{ route('categories.destroy', $category->id) }}"
              method="POST"
              style="display:inline;">

            @csrf
            @method('DELETE')

            <button type="submit">
                Delete
            </button>

        </form>

    </td>

</tr>

@endforeach

</table>

</body>
</html>