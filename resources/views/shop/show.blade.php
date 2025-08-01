@extends('layouts.app')

@section('title', $product->name . ' - Fruitkha')

@section('content')
    <!-- page title -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Natural</p>
                        <h1>{{ $product->name }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <!-- single product -->
    <div class="single-product mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="single-product-img">
                        <img src="{{ asset('assets/img/products/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="single-product-content">
                        <h3>{{ $product->name }}</h3>
                        <p class="single-product-pricing"><span>Per Kg</span> ${{ $product->price }}</p>
                        <p>{{ $product->description }}</p>
                        <div class="single-product-form">
                            <form action="{{ route('cart.add', $product->id) }}" method="GET">
                                <input type="number" placeholder="1" min="1" max="{{ $product->stock }}" value="1" name="quantity">
                                <button type="submit" class="cart-btn">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </form>
                            <p><strong>Categories: </strong>{{ $product->category }}</p>
                            <p><strong>Stock: </strong>{{ $product->stock }} kg available</p>
                        </div>
                        <h4>Share:</h4>
                        <ul class="product-share">
                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                            <li><a href=""><i class="fab fa-google-plus-g"></i></a></li>
                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end single product -->

    <!-- more products -->
    <div class="more-products mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h3><span class="orange-text">Related</span> Products</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($relatedProducts as $relatedProduct)
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ route('shop.product', $relatedProduct->id) }}">
                                <img src="{{ asset('assets/img/products/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->name }}">
                            </a>
                        </div>
                        <h3>{{ $relatedProduct->name }}</h3>
                        <p class="product-price"><span>Per Kg</span> ${{ $relatedProduct->price }}</p>
                        <a href="{{ route('cart.add', $relatedProduct->id) }}" class="cart-btn">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- end more products -->
@endsection