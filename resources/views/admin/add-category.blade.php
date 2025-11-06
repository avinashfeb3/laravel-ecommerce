@extends('admin.maindesign')

@section('add-category')
    @if (session('category_message'))
        <div id="success-message"
            class="mb-4 bg-success border border-success text-white px-4 py-3 rounded relative transition-opacity duration-500">
            {{ session('category_message') }}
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
    @elseif(session('category_deleted'))
    <div id="deleted-category" class="mb-4 bg-danger border border-danger text-white px-4 py-3 rounded relative transition-opacity duration-500">
        {{ session('category_deleted') }}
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
                <h4>Add Category</h4>
            </div>
            <div class="card-body my-2 py-2">
                <form action="{{ route('admin.postaddcategory') }}" method="POST">
                    @csrf
                    <div class="d-flex justify-between">
                        <input type="text" name="category" class="form-control w-50 rounded"
                            placeholder="Enter Category Name" />
                        <button type="submit" name="submit" class="btn btn-success mx-3 px-3"> <i class="fa fa-plus"
                                aria-hidden="true"></i>
                            Add Category</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Show List of Categories --}}
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Category</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <th scope="row">{{ $category->id }}</th>
                                    <td>{{ $category->category }}</td>
                                    <td>
                                        <a href="{{ route('admin.edit-category', $category->id) }}" class="btn btn-secondary text-white rounded"> <i class="fa fa-edit" aria-hidden="true"></i></a>
                                        <a href="{{ route('admin.delete-category', $category->id) }}" class="btn btn-danger text-white rounded" onclick="return confirm('Are you sure you want to delete this category?')"> <i class="fa fa-trash" aria-hidden="true"></i></a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
