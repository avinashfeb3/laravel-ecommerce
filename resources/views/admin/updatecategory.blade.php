@extends('admin.maindesign')

@section('edit-category')
    @if (session('category_updated_message'))
        <div id="success-message"
            class="mb-4 bg-success border border-success text-white px-4 py-3 rounded relative transition-opacity duration-500">
            {{ session('category_updated_message') }}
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
                <h4>UpdateCategory</h4>
            </div>
            <div class="card-body my-2 py-2">
                <form action="{{ route('admin.postupdatecategory', $category->id) }}" method="POST">
                        @csrf
                        <div class="d-flex justify-between">
                            <input type="text" name="category" class="form-control w-50 rounded"
                                value="{{ $category->category }}" />
                            <button type="submit" name="submit" class="btn btn-primary mx-3 px-3"> <i class="fa fa-plus"
                                    aria-hidden="true"></i>
                                Update Category</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
@endsection
