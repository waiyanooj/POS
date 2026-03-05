@extends('admin_view/layout/master')

@section('content')
    <div class="main-content">

        {{-- Search & Title Box --}}
        <div class="create_category_search">
            <h2>Categories Create & List Page</h2>
            <div class="search-box">
                <form action="{{ route('admin#categoryList') }}" method="get">
                    <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}">
                    <button type="submit"><i class='bx bx-search' style="color: white; font-size: 20px;"></i></button>
                </form>
            </div>
        </div>

        {{-- Create Box --}}
        <form action="{{ route('admin#categoryList#create') }}" method="post">
            @csrf
            <div class="create_list">
                <div class="create-box">
                    <div class="create_categories">
                        <input type="text" name="category_name" placeholder="Enter your Product..."
                            value="{{ old('category_name') }}">
                        @error('category_name')
                            <span
                                style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit">Create</button>
                </div>
        </form>

        <!-- Start List  -->
        <div class="list-box">

            <div class="title">

                <div class="title-id"><span>ID</span></div>
                <div class="title-name-user">Name</div>
                <div class="title-date">Date</div>
            </div>

            {{-- list table for category --}}
            @if ($categories_count != null)
                @foreach ($categories as $item)
                    <div class="product">
                        <div class="product-data-id"><span>{{ $item->id }}</span></div>
                        <div class="product-data-name">{{ $item->name }}</div>
                        <div class="product-data-date">{{ $item->created_at->format('d-m-Y') }}</div>

                        <div class="icons">
                            <a href="{{ route('admin#categoryList#edit', $item->id) }}"><i class='bx bx-message-square-edit'
                                    style='color:#ffffff; font-size: 26px;'></i></a>
                            <button type="button" onclick="deleteCategory({{ $item->id }})"><i class='bx bxs-trash-alt'
                                    style='color:#ff0000; font-size: 26px;'></i></button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="product">
                    <h3
                        style="width: 100%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 400; color: gray;">
                        There is no Category Here!</h3>
                </div>
            @endif
        </div>
        <!-- End List -->
    </div>
    </div>
    </div>

@endsection


{{-- Sweet Alert for Create Alert success box --}}
@if (Session::has('success'))
    @section('script')
        <script>
            Swal.fire({
                position: "center",
                icon: "success",
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 1300
            });

            setTimeout(() => {
                window.location.href = '/admin/category/list'; // absolute path
            }, 1300)
        </script>
    @endsection
@endif

{{-- Sweet Alert for Delete Alert box  --}}
@section('script')
    <script>
        function deleteCategory(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success",
                    });

                    // delete function loading process
                    setTimeout(() => {
                        window.location.href = '/admin/category/delete/' +
                        id; // delete process (absolute path)
                    }, 2100);
                }
            });

        }
    </script>
@endsection
