@extends('admin.maindesign')

@section('add-product')
    @if (session('product_message'))
        <div id="success-message"
            class="mb-4 bg-success border border-success text-white px-4 py-3 rounded relative transition-opacity duration-500">
            {{ session('product_message') }}
        </div>

        <script>
            setTimeout(() => {
                const message = document.getElementById('success-message');
                if (message) {
                    message.style.opacity = '0'; // fade out
                    setTimeout(() => message.remove(), 300);
                }
            }, 300);
        </script>
    @endif

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h4>Add Product</h4>
            </div>
            <div class="card-body my-2 py-2">
                <form action="{{ route('admin.postaddproduct') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="product_title">Product Title</label>
                        <input type="text" name="product_title" class="form-control rounded"
                            placeholder="Enter Product Title" />
                    </div>
                    <div class="form-group">
                        <label for="product_description">Product Description</label>
                        <textarea name="product_description" class="form-control rounded" placeholder="Enter Product Description">
</textarea>

                    </div>
                    <div class="form-group">
                        <label for="product_price">Product Price</label>
                        <input type="number" name="product_price" class="form-control rounded"
                            placeholder="Enter Product Price" />
                    </div>
                    <div class="form-group">
                        <label for="product_quantity">Product Quantity</label>
                        <input type="number" name="product_quantity" class="form-control rounded"
                            placeholder="Enter Product Quantity">
                    </div>  
                    <div class="form-group">
                        <label for="product_image">Product Image</label>
                        <input type="file" name="product_image" class="form-control rounded"
                            placeholder="Upload Product Image">
                    </div>
                    <div class="form-group">
                        <label for="product_category">Product Category</label>
                        <select name="product_category" class="form-control rounded">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success my-2 py-2"> <i class="fa fa-plus"
                            aria-hidden="true"></i>
                        Add Product</button>
            </div>
        </div>
        </form>
    </div>
    </div>
    </div>
@endsection
