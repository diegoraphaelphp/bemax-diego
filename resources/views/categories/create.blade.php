<x-app-layout>
    <h1 class="mb-4">Create New Category</h1>
    <!-- Mensagem de erro -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label text-white">Name</label>
            <input type="text" autofocus
                   name="name"
                   class="form-control"
                   value=""
                   required>
        </div>
        <button type="submit" class="btn btn-sm btn-success">Save</button>
        <a href="{{ route('categories.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </form>
</x-app-layout>