@extends('admin_view/layout/master')

@section('content')
        <div class="main-content">
        <h2>Products Create Page</h2>
        <div class="product-form">
            {{-- enctype="multipart/form-data for image upload & file data --}}
            <form action="{{route('admin#productList#create')}}" method="post" enctype="multipart/form-data"> 
                @csrf
                <div class="product-box">
                    <div class="file">
                        <div class="preview-img">
                        <img src="{{ asset('defult-img/defaultimg.png') }}" alt="" id="preview" style="width: 150px; border: 1px solid #ccc;" accept="image/*">
                        </div>
                        <div class="file-input-error">
                        <input type="file" name="img"  onchange="previewImg(event)">
                        @error('img')
                            <span style="color: red; text-align: start; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                        </div>
                    </div>

                    <div class="select-box">
                    <div class="name">
                        <input type="text" name="model_name" placeholder="Enter Name Of Model" value="{{ old('model_name') }}">
                        @error('model_name')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                    </div>
                        <div class="category">
                        <select name="categories_id">
                            <option value="">Choose Category</option>
                            @foreach ($category_data as $item)
                                <option value="{{ $item->id }}"  @if ($item->id == old('categories_id')) selected @endif>{{ $item->name }}</option>
                            @endforeach
                        </select>
                        @error('categories_id')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                        </div>
                    
                    </div>
                    <div class="price">
                        <div class="price-error">
                        <input type="text" name="price" placeholder="Enter Price of Product" value="{{ old('price') }}">
                        @error('price')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                        </div>
                        <div class="stock-error">
                        <input type="number" name="stock" placeholder="Enter Stock of Product" value="{{ old('stock') }}">
                        @error('stock')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                        </div>
                    </div>

                    <div class="description">
                        <textarea name="description" cols="30" rows="10" placeholder="Enter Description of Product" value="{{ old('description') }}"></textarea>
                        @error('description')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="create-product">
                        <button type="submit">Create</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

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

            setTimeout(() =>{
                // Redirect to product list (use the route helper for correct URL)
                window.location.href = "{{ route('admin#productList', ['stockList' => 'allProduct']) }}"; // absolute path
            },1300)
    </script>
@endsection
@endif