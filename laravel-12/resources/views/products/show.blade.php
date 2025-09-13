<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f3f4f6;
            font-family: 'Poppins', sans-serif;
        }
        .product-title {
            font-weight: 600;
            font-size: 1.8rem;
        }
        .product-price {
            font-size: 1.3rem;
            color: #0d6efd;
            font-weight: 600;
        }
        .product-description {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
        }
        .back-btn {
            text-decoration: none;
            color: #0d6efd;
            font-weight: 500;
        }
        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">

        <div class="mb-4">
            <a href="{{ route('products.index') }}" class="back-btn text-decoration-none">&larr; Back to Products</a>
        </div>

        <div class="row g-4">

            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded">
                    <img src="{{ asset('/storage/products/'.$product->image) }}" class="card-img-top rounded">
                </div>
            </div>

            <div class="col-md-7">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3 class="product-title mb-2">{{ $product->title }}</h3>
                        <p class="product-price mb-3">Rp {{ number_format(floor($product->price), 0, ',', '.') }}</p>

                        <div class="product-description mb-4">
                            {!! $product->description !!}
                        </div>

                        <span class="badge text-bg-secondary fs-6">Stock: {{ $product->stock }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
