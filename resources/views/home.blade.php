@extends('layouts.app')

@section('title', 'Home - Sari-Sari Store')

@section('content')
<div class="bg-gradient-to-r from-orange-500 to-red-500 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Welcome to Sari-Sari Store</h1>
        <p class="text-xl mb-2">Your neighborhood convenience store</p>
        <p class="text-lg opacity-90">Find all your favorite snacks, beverages, and chocolates</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 fade-in">
    <div class="mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex gap-2 items-center overflow-x-auto pb-2 scrollbar-hide">
                <span class="text-sm font-semibold text-gray-700 mr-2 whitespace-nowrap">Categories:</span>
                <a href="{{ route('home') }}" class="px-3 py-1 rounded-full text-sm whitespace-nowrap {{ !$categorySlug ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    All Products
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('home', ['category' => strtolower($cat->name)]) }}" class="px-3 py-1 rounded-full text-sm whitespace-nowrap {{ $categorySlug == strtolower($cat->name) ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if(!$categorySlug)
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Best Sellers by Category</h2>
        
        @foreach($categories as $category)
            @if(isset($categoryProducts[$category->name]) && $categoryProducts[$category->name]->count() > 0)
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-800">{{ $category->name }}</h3>
                        <a href="{{ route('home', ['category' => strtolower($category->name)]) }}" class="text-orange-500 hover:text-orange-600 text-sm font-medium">
                            View All
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                        @foreach($categoryProducts[$category->name] as $product)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                                <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="text-gray-400 flex flex-col items-center">
                                            <svg class="h-16 w-16 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span class="text-sm">No Image</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="text-xs text-orange-500 font-semibold uppercase tracking-wide mb-1">{{ $product->category->name ?? 'Uncategorized' }}</div>
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description ?? 'No description available' }}</p>
                                    <div class="flex flex-col gap-2">
                                        <span class="text-lg font-bold text-gray-900">₱{{ number_format($product->price, 2) }}</span>
                                        @if($product->stock > 0)
                                            @guest
                                                <button onclick="addToCart({{ $product->id }})" class="add-to-cart-btn w-full bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded text-xs font-medium flex items-center justify-center transition-colors">
                                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                    Add
                                                </button>
                                            @endguest
                                            @auth
                                                @if(!Auth::user()->is_admin)
                                                    <button onclick="addToCart({{ $product->id }})" class="add-to-cart-btn w-full bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded text-xs font-medium flex items-center justify-center transition-colors">
                                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                        </svg>
                                                        Add
                                                    </button>
                                                @endif
                                            @endauth
                                        @else
                                            <button disabled class="w-full bg-gray-400 text-gray-200 px-3 py-2 rounded text-xs font-medium flex items-center justify-center cursor-not-allowed">
                                                Out of Stock
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    @else
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">{{ ucfirst($categorySlug) }}</h2>
            <span class="text-gray-500 text-sm">{{ $products->count() ?? 0 }} products</span>
        </div>

        @if(isset($products) && $products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                    <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-gray-400 flex flex-col items-center">
                                <svg class="h-16 w-16 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm">No Image</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="text-xs text-orange-500 font-semibold uppercase tracking-wide mb-1">{{ $product->category->name ?? 'Uncategorized' }}</div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description ?? 'No description available' }}</p>
                        <div class="flex flex-col gap-2">
                            <span class="text-lg font-bold text-gray-900">₱{{ number_format($product->price, 2) }}</span>
                            @if($product->stock > 0)
                                @guest
                                    <button onclick="addToCart({{ $product->id }})" class="add-to-cart-btn w-full bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded text-xs font-medium flex items-center justify-center transition-colors">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Add
                                    </button>
                                @endguest
                                @auth
                                    @if(!Auth::user()->is_admin)
                                        <button onclick="addToCart({{ $product->id }})" class="add-to-cart-btn w-full bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded text-xs font-medium flex items-center justify-center transition-colors">
                                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Add
                                        </button>
                                    @endif
                                @endauth
                            @else
                                <button disabled class="w-full bg-gray-400 text-gray-200 px-3 py-2 rounded text-xs font-medium flex items-center justify-center cursor-not-allowed">
                                    Out of Stock
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($products->hasPages())
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-12 bg-white rounded-lg shadow">
                    <svg class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No products found</h3>
                    <p class="text-gray-500">Check back later for new items!</p>
                </div>
    @endif
@endif
    </div>
</div>

<script>
async function addToCart(productId) {
    const btn = event.target.closest('.add-to-cart-btn');
    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<svg class="h-4 w-4 mr-1 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg> Adding...';

    try {
        const response = await fetch(`{{ route('cart.add', ':id') }}`.replace(':id', productId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _token: '{{ csrf_token() }}'
            })
        });

        const data = await response.json();

        if (data.success) {
            btn.innerHTML = '<svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Added!';
            btn.classList.remove('bg-orange-500', 'hover:bg-orange-600');
            btn.classList.add('bg-green-500', 'hover:bg-green-600');

            // Update cart count in navbar if it exists
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                cartCountElement.textContent = data.cart_count;
            }

            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.disabled = false;
                btn.classList.remove('bg-green-500', 'hover:bg-green-600');
                btn.classList.add('bg-orange-500', 'hover:bg-orange-600');
            }, 1500);
        } else {
            btn.innerHTML = originalContent;
            btn.disabled = false;
            alert(data.message);
        }
    } catch (error) {
        btn.innerHTML = originalContent;
        btn.disabled = false;
        alert('Failed to add product to cart. Please try again.');
    }
}
</script>
@endsection
