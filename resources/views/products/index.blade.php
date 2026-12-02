@extends("layouts.app");


@section("content")
    <div class="container">
        <div class="py-5 d-flex justify-content-between align-items-center">
            <h1>All Products</h1>
            <a href="{{ route('products.create') }}" class="btn-subtle theme-success btn-sm">Add Product</a>
        </div>

        @if (session('success'))
            <div class="alert theme-success" role="alert">
                {{ session('success') }}
            </div>
        @endif


        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">Product ID</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Product Price</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>

                    @forelse ( $products as $product )
                        <tr>
                            <th scope="row">{{ $product->id }}</th>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->product_price }}</td>
                            <td>
                                <a class="btn-subtle theme-primary btn-sm" href="/product/view">View</a>
                                <a class="btn-subtle theme-warning btn-sm" href="{{ route("products.edit", $product->id) }}">Edit</a>
                                {{-- <a class="btn-subtle theme-danger btn-sm" href="{{ route("products.destroy",$product ) }}">Delete</a> --}}
                                <form class="d-inline" method="post" action="{{ route('products.destroy', $product) }}"
                                    onsubmit="return confirm('Delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-subtle theme-danger btn-sm">Delete</button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No product found</td>
                        </tr>
                    @endforelse
 

            </tbody>
        </table>
    </div>

@endsection

