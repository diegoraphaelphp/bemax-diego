<x-app-layout>
    <h1 class="mb-4">Categories</h1>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <a class="btn btn-sm btn-primary" href="{{ route('products.create') }}"> New Product</a><br><br>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Category</th>
                <th>Name</th>
                <th>Description</th>
                <th>Slug</th>
                <th>Price</th>                
                <th width="180">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->category->name ?? ''}}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->slug }}</td>
                    <td>{{ number_format($product->price, 2, ',', '.'); }}</td>
                    <td>
                        <a class="btn btn-sm btn-success"
                           href="{{ route('products.edit', $product->product_id) }}">
                            Edit
                        </a>
                        <form action="{{ route('products.destroy', $product->product_id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>