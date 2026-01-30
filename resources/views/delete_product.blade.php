<form action="{{ route('deleteproduct', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Delete</button>
</form>
