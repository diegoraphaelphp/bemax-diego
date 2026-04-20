<x-app-layout>
    <h1 class="mb-4">Update Product</h1>
    <div class="row justify-content-center">
        <div class="mx-auto" style="max-width: 600px;">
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

            <form action="{{ route('products.update', $product->product_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label text-white">Name</label>
                    <input type="text" autofocus name="name" class="form-control" value="{{$product->name}}" required>
                </div>                
                <div class="mb-3">
                    <label class="form-label text-white">Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select</option>
                        @foreach ($categories as $cat)
                            <option value="{{$cat->category_id}}" @if ($cat->category_id == $product->category_id) selected @endif >{{$cat->name}}</option>
                        @endforeach                    
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">UUID</label>
                    <input type="text" name="uuid" class="form-control" value="{{$product->uuid}}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{$product->slug}}">
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Price</label>
                    <input type="text" name="price" class="form-control money" value="{{$product->price}}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Description</label>
                    <input type="text" name="description" class="form-control" value="{{$product->description}}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Tags</label>
                    <input type="text" name="tags" class="form-control" value="{{$product->tags}}">
                </div>
                <button type="submit" class="btn btn-sm btn-success">Update</button>

                <a href="{{ route('products.index') }}" class="btn btn-sm btn-danger">Cancel</a>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script>
        $(document).ready(function (){
            $('.money').mask('000.000.000,00', {reverse: true});
        });
    </script>
</x-app-layout>