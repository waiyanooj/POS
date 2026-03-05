@extends('admin_view/layout/master')

@section('content')
    <div class="main-content">
        <h2>Categories Edit Page</h2>
        <form action="{{ route('admin#categoryList#update', $category->id) }}" method="post">
            @csrf
            <div class="create_list">
                <div class="create-box">
                    <div class="create_categories">
                        <input type="text" name="category_name" placeholder="Enter your Product..."
                            value="{{ old('category_name', $category->name) }}">
                        @error('category_name')
                            <span
                                style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('admin#categoryList') }}">Cancel</a>
                        <button type="submit">Update</button>

                    </div>
                </div>
        </form>
        <!-- Start List  -->
        <div class="list-box">

            <div class="title">

                <div class="title-id"><span>ID</span></div>
                <div class="title-name-user">Name</div>
                <div class="title-date">Date</div>
            </div>

            <div class="product">
                <div class="product-data-id"><span>{{ $category->id }}</span></div>
                <div class="product-data-name">{{ $category->name }}</div>
                <div class="product-data-date">{{ $category->created_at->format('d-m-Y') }}</div>
            </div>
            <!-- End List -->
        </div>
    </div>
    </div>
@endsection
