@extends('layouts.app')

@section('title', 'Shopping Cart - Sari-Sari Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Shopping Cart</h1>
        <a href="{{ route('home') }}" class="inline-flex items-center bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Continue Shopping
        </a>
    </div>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="flex flex-col lg:flex-row gap-8">
            <div class="flex-1">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <ul class="divide-y divide-gray-200">
                        @foreach(session('cart') as $id => $item)
                            <li class="p-6 flex items-center">
                                <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                    @if($item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full bg-gray-200 flex items-center justify-center text-gray-400">
                                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="ml-6 flex-1">
                                    <div class="flex justify-between">
                                        <div>
                                            <h3 class="text-lg font-medium text-gray-900">{{ $item['name'] }}</h3>
                                            <p class="mt-1 text-sm text-gray-500">₱{{ number_format($item['price'], 2) }} each</p>
                                        </div>
                                        <p class="text-lg font-medium text-gray-900">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center border border-gray-300 rounded-md">
                                            <button onclick="updateQuantity({{ $id }}, 'decrease')" class="px-3 py-1 text-gray-600 hover:bg-gray-100 rounded-l-md">-</button>
                                            <span id="quantity-{{ $id }}" class="px-3 py-1 text-gray-900 font-medium min-w-[40px] text-center">{{ $item['quantity'] }}</span>
                                            <button onclick="updateQuantity({{ $id }}, 'increase')" class="px-3 py-1 text-gray-600 hover:bg-gray-100 rounded-r-md">+</button>
                                        </div>

                                        <button onclick="removeFromCart({{ $id }})" class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center">
                                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="w-full lg:w-96">
                <div class="bg-white rounded-lg shadow p-6 sticky top-24">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h2>

                    @php
                        $subtotal = 0;
                        foreach(session('cart') as $item) {
                            $subtotal += $item['price'] * $item['quantity'];
                        }
                    @endphp

                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span id="subtotal">₱{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Items</span>
                            <span id="item-count">{{ count(session('cart')) }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between text-xl font-bold text-gray-900">
                                <span>Total</span>
                                <span id="total">₱{{ number_format($subtotal, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="mt-6 w-full bg-orange-600 hover:bg-orange-700 text-white font-medium py-3 px-4 rounded-lg text-center block transition-colors">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-lg shadow">
            <svg class="h-24 w-24 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h3 class="text-xl font-medium text-gray-900 mb-2">Your cart is empty</h3>
            <p class="text-gray-500 mb-6">Looks like you haven't added any items yet.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 transition-colors">
                Start Shopping
            </a>
        </div>
    @endif
</div>

<script>
async function updateQuantity(id, action) {
    try {
        const response = await fetch(`{{ route('cart.update', ':id') }}`.replace(':id', id), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _token: '{{ csrf_token() }}',
                _method: 'PATCH',
                action: action
            })
        });

        const data = await response.json();

        if (data.success) {
            const quantityElement = document.getElementById(`quantity-${id}`);
            const itemRow = quantityElement.closest('li');

            if (data.item_removed) {
                itemRow.remove();
                if (data.item_count === 0) {
                    location.reload();
                }
            } else {
                quantityElement.textContent = data.quantity;
                const priceElement = itemRow.querySelector('p.text-lg.font-medium');
                const pricePerItem = parseFloat(priceElement.textContent.replace('₱', '')) / (data.quantity - (action === 'increase' ? 1 : -1));
                priceElement.textContent = '₱' + (pricePerItem * data.quantity).toFixed(2);
            }

            document.getElementById('subtotal').textContent = '₱' + data.subtotal.toFixed(2);
            document.getElementById('total').textContent = '₱' + data.subtotal.toFixed(2);
            document.getElementById('item-count').textContent = data.item_count;

            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                cartCountElement.textContent = data.cart_count;
            }
        }
    } catch (error) {
        alert('Failed to update quantity. Please try again.');
    }
}

async function removeFromCart(id) {
    if (!confirm('Are you sure you want to remove this item?')) {
        return;
    }

    try {
        const response = await fetch(`{{ route('cart.remove', ':id') }}`.replace(':id', id), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            })
        });

        const data = await response.json();

        if (data.success) {
            const itemRow = document.querySelector(`button[onclick="removeFromCart(${id})"]`).closest('li');
            itemRow.remove();

            document.getElementById('subtotal').textContent = '₱' + data.subtotal.toFixed(2);
            document.getElementById('total').textContent = '₱' + data.subtotal.toFixed(2);
            document.getElementById('item-count').textContent = data.item_count;

            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                cartCountElement.textContent = data.cart_count;
            }

            if (data.item_count === 0) {
                location.reload();
            }
        }
    } catch (error) {
        alert('Failed to remove item. Please try again.');
    }
}
</script>
@endsection
