@extends("layouts.app")

@section("title")
Update a Product
@endsection

@section("content")
    <div class="container">
        <div class="py-5 d-flex justify-content-between align-items-center">
            <h1>Update A Product</h1>
            {{-- <a href="#" class="btn-subtle theme-success btn-sm">Add Product</a> --}}
        </div>
        <div class="w-50 mx-auto my-5 bg-subtle-warning p-4">
            <form method="post" action="{{ route('products.update', $product->id) }}">
                @csrf
                @method("PUT")
                <div class="form-field">
                    <label for="exampleFormControlInput1" class="form-label">Product Name</label>
                    <input type="text" name="product_name" value="{{ $product->product_name }}"  class="form-control" id="exampleFormControlInput1">
                    @error('product_name')
                        <div class="alert theme-danger" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="form-field">
                    <label for="exampleFormControlInput1" class="form-label">Product Price</label>
                    <input type="number" name="product_price" value="{{ $product->product_price }}" class="form-control" id="exampleFormControlInput1">
                    @error('product_price')
                        <div class="alert theme-danger" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="form-field">
                    <label for="exampleFormControlTextarea2" class="form-label">Product Description</label>
                    <textarea class="form-control text-start" name="product_desc" id="exampleFormControlTextarea2" rows="4">
                        {{ $product->product_desc }}
                    </textarea>
                     @error('product_desc')
                        <div class="alert theme-danger" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="form-field mt-3">
                    <button class="btn-subtle theme-primary btn-sm">Update</button>
                </div>
            </form>
        </div>

    </div>
@endsection