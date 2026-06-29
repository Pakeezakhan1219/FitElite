<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

    <h1>Peoducts</h1>

    @foreach ($products as $product)
        <p>{{ $product->name }}</p>
        <td>
    <a href="{{ route('products.show', $product->id) }}">Show</a> |

    <a href="{{ route('products.edit', $product->id) }}">Edit</a> |

    <form action="{{ route('products.destroy', $product->id) }}"
          method="POST"
          style="display:inline;">

        @csrf
        @method('DELETE')

        <button type="submit">
            Delete
        </button>

    </form>
</td>
    @endforeach

</body>
</html>