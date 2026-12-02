@extends("layouts.app")


@push("styles")
    <link rel="stylesheet" href="/css/form.css">
@endpush


@section("title")
Create a Product
@endsection

@section("content")
    <div class="container">
        <div class="py-5 d-flex justify-content-between align-items-center">
            <h1>Create A Product</h1>
            {{-- <a href="#" class="btn-subtle theme-success btn-sm">Add Product</a> --}}
        </div>
        <div class="w-50 mx-auto my-5 bg-subtle-warning p-4">
            <form method="post" action="{{ route('products.store') }}">
                @csrf
                <div class="form-field">
                    <label for="exampleFormControlInput1" class="form-label">Product Name</label>
                    <input type="text" value="{{ old("product_name") }}" name="product_name" class="form-control" id="exampleFormControlInput1">
                    @error('product_name')
                        <div class="alert theme-danger" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="form-field">
                    <label for="exampleFormControlInput1" class="form-label">Product Price</label>
                    <input type="number" value="{{ old("product_price") }}" name="product_price" class="form-control" id="exampleFormControlInput1">
                    @error('product_price')
                        <div class="alert theme-danger" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="form-field">
                    <label for="exampleFormControlTextarea2" class="form-label">Product Description</label>
                    <textarea class="form-control" name="product_desc" id="exampleFormControlTextarea2" rows="4">
                        {{ old("product_desc") }}
                    </textarea>
                     @error('product_desc')
                        <div class="alert theme-danger" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="form-field mt-3">
                    <button class="btn-subtle theme-primary btn-sm">Create</button>
                </div>
            </form>
        </div>
    </div>
@endsection