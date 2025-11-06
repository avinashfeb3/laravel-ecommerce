@extends('admin.maindesign')

@section('view-product')
    <section>
        <div class="card">
            <div class="card-header">
                <h4>View Product</h4>
            </div>
            <div class="card-body">
                <div class="container">
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Product Title</th>
                                        <th scope="col">Product Description</th>
                                        <th scope="col">Product Price</th>
                                        <th scope="col">Product Quantity</th>
                                        <th scope="col">Product Image</th>
                                        <th scope="col">Product Category</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>{{ $product->product_title }}</td>
                                            <td>{{ $product->product_description}}</td>
                                            <td>{{ $product->product_price }}</td>
                                            <td>{{ $product->product_quantity }}</td>
                                            <td>
                                                <img src="{{ asset('/uploads/products/' . $product->product_image) }}" alt="Product Image" width="100">
                                            </td>
                                            <td>{{ $product->category->category ?? $product->product_category }}</td>
                                            <td>
                                                <a href="#" class="btn btn-primary">Edit</a>
                                                <form action="#" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
