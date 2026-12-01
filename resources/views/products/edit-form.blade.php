<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body>

    <nav class="navbar md:navbar-expand bg-1">
        <div class="container">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer"
                data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <dialog class="drawer drawer-end" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
                <div class="drawer-header">
                    <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                </div>
                <div class="drawer-body mb-2 md:mb-0">
                    <ul class="nav navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                                Menu
                            </button>
                            <div class="menu">
                                <a class="menu-item" href="#">Action</a>
                                <a class="menu-item" href="#">Another action</a>
                                <hr class="menu-divider">
                                <a class="menu-item" href="#">Something else here</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                        </li>
                    </ul>
                    <form class="hstack gap-2" role="search">
                        <input class="form-control" type="search" placeholder="Search" aria-label="Search" />
                        <button class="btn-solid btn-icon theme-secondary" type="submit">
                            <svg class="bi" width="16" height="16">
                                <use href="#search" />
                            </svg>
                        </button>
                    </form>
                </div>
            </dialog>
        </div>
    </nav>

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




    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
</body>

</html>
