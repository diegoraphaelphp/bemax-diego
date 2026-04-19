<x-app-layout>
    <h1 class="mb-4">Categories</h1>
    <a class="btn btn-sm btn-primary" href="{{ route('categories.create') }}"> New Category</a><br><br>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th width="180">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->category_id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        <a class="btn btn-sm btn-success"
                           href="{{ route('categories.edit', $category->category_id) }}">
                            Edit
                        </a>

                        <form action="{{ route('categories.destroy', $category->category_id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-app-layout>