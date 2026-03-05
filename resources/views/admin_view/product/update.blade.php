@extends('admin_view/layout/master')

@section('content')

    <div class="main-content">
        <h2>Products Edit Page</h2>
        <div class="product-form">
            <form action="{{ route('admin#productUpdate', $product->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="product-box">
                    <div class="file">
                        <div class="preview-img">
                        <input type="hidden" name="oldImage" value="{{ $product->image }}">
                        <img src="{{ asset($product->image == null ? 'defult-img/defaultimg.png' : 'productImg/' . $product->image) }}" alt="" id="preview" style="width: 150px;">
                        </div>
                        <input type="file" name="img"  onchange="previewImg(event)">
                    </div>

                    <div class="select-box">
                    <div class="name">
                        <input type="text" name="model_name" placeholder="Enter Name Of Model" value="{{ old('model_name', $product->name) }}">
                         @error('model_name')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                    </div>
                        <div class="category">
                        <select name="categories_id" >
                            @foreach ($category_data as $item)
                                <option value="{{ $item->id }}" 
                                    @if ($item->id == old('categories_id', $product->category_id)) 
                                    selected
                                    @endif>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('categories_id')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror

                        </div>
                    
                    </div>
                    <div class="price">
                        <div class="price-error">
                        <input type="text" name="price" placeholder="Enter Price of Product" value="{{ old('price', $product->price) }}">
                        @error('price')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                        </div>
                        <div class="stock-error">
                        <input type="number" name="stock" placeholder="Enter Stock of Product" value="{{ old('stock', $product->stock) }}">
                        @error('stock')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                        </div>
                    </div>

                    <div class="description">
                        <textarea name="description" cols="30" rows="10" placeholder="Enter Description of Product">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <span style="color: red; text-align: center; background: transparent; width: 100%;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="create-product">
                        <button type="submit">Confirm</button>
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
                window.location.href = '/admin/product/'+ stockList +'/list'; // absolute path
            },1300)
    </script>
@endsection
@endif