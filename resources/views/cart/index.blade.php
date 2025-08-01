@extends('layouts.app')

@section('title', 'Shopping Cart - Fruitkha')

@section('content')
    <!-- page title -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Fresh and Natural</p>
                        <h1>Shopping Cart</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <!-- cart -->
    <div class="cart-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="cart-table-wrap">
                        @if(count($products) > 0)
                        <table class="cart-table">
                            <thead class="cart-table-head">
                                <tr class="table-head-row">
                                    <th class="product-remove"></th>
                                    <th class="product-image">Product Image</th>
                                    <th class="product-name">Name</th>
                                    <th class="product-price">Price</th>
                                    <th class="product-quantity">Quantity</th>
                                    <th class="product-total">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $item)
                                <tr class="table-body-row">
                                    <td class="product-remove">
                                        <a href="{{ route('cart.remove', $item['product']->id) }}">
                                            <i class="far fa-window-close"></i>
                                        </a>
                                    </td>
                                    <td class="product-image">
                                        <img src="{{ asset('assets/img/products/' . $item['product']->image) }}" alt="{{ $item['product']->name }}">
                                    </td>
                                    <td class="product-name">{{ $item['product']->name }}</td>
                                    <td class="product-price">${{ $item['product']->price }}</td>
                                    <td class="product-quantity">
                                        <input type="number" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}" 
                                               onchange="updateQuantity({{ $item['product']->id }}, this.value)">
                                    </td>
                                    <td class="product-total">${{ number_format($item['product']->price * $item['quantity'], 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                        <div class="text-center">
                            <h3>Your cart is empty</h3>
                            <p>Add some products to your cart to continue shopping.</p>
                            <a href="{{ route('shop') }}" class="boxed-btn">Continue Shopping</a>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="total-section">
                        <table class="total-table">
                            <thead class="total-table-head">
                                <tr class="table-total-row">
                                    <th>Total</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="total-data">
                                    <td><strong>Subtotal: </strong></td>
                                    <td>${{ number_format($total, 2) }}</td>
                                </tr>
                                <tr class="total-data">
                                    <td><strong>Shipping: </strong></td>
                                    <td>${{ $total > 75 ? '0.00' : '10.00' }}</td>
                                </tr>
                                <tr class="total-data">
                                    <td><strong>Total: </strong></td>
                                    <td>${{ number_format($total + ($total > 75 ? 0 : 10), 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="cart-buttons">
                            <a href="{{ route('shop') }}" class="boxed-btn">Update Cart</a>
                            <a href="{{ route('checkout') }}" class="boxed-btn black">Check Out</a>
                        </div>
                    </div>

                    <div class="coupon-section">
                        <h3>Apply Coupon</h3>
                        <div class="coupon-form-wrap">
                            <form>
                                <p><input type="text" placeholder="Coupon"></p>
                                <p><input type="submit" value="Apply"></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end cart -->
@endsection

@push('scripts')
<script>
function updateQuantity(productId, quantity) {
    $.ajax({
        url: '{{ route("cart.update") }}',
        method: 'PATCH',
        data: {
            id: productId,
            quantity: quantity,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            location.reload();
        },
        error: function() {
            alert('Error updating quantity');
        }
    });
}
</script>
@endpush