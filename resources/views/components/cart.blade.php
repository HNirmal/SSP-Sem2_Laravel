@include('components.header')
@vite('resources/css/app.css')

@if(session('order_success'))
<div class="bg-green-500 text-white text-center py-2 font-semibold mb-4">
    {{ session('order_success') }}
</div>
@endif
@if(session('cart_action'))
<div class="bg-green-500 text-white text-center py-2 font-semibold mb-4">
    {{ session('cart_action') }}
</div>
@endif
@if(session('cart_remove'))
<div class="bg-red-500 text-white text-center py-2 font-semibold mb-4">
    {{ session('cart_remove') }}
</div>
@endif

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Cart Page</h1>
            <p class="text-gray-600 mt-2">Review and update your selected items before checkout</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Items in Cart ({{ count($items) }})</h2>

                    @forelse($items as $item)
                    <div class="flex items-center space-x-4 py-6 border-b border-gray-200">
                        <div class="flex-shrink-0">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['product_name'] }}" class="w-16 h-16 rounded-lg object-cover bg-gray-100">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-medium text-gray-900">{{ $item['product_name'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $item['brand_name'] }}</p>
                            <p class="text-sm text-gray-400">{{ $item['specification'] }}</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-lg font-semibold text-gray-900">LKR {{ number_format($item['price'], 2) }}</span>
                            <form method="POST" action="{{ route('cart.update', $item['id']) }}" class="flex items-center border border-gray-300 rounded-md">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="action" value="decrement" class="px-3 py-1 text-gray-500 hover:text-gray-700" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                                <input type="number" value="{{ $item['quantity'] }}" class="w-16 text-center border-0 focus:ring-0" readonly>
                                <button type="submit" name="action" value="increment" class="px-3 py-1 text-gray-500 hover:text-gray-700">+</button>
                            </form>
                            <form method="POST" action="{{ route('cart.remove', $item['id']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2">
                                    <img src="{{ asset('icons/delete.webp') }}" alt="Delete" style="height:24px;width:24px;">
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="py-6 text-gray-500 text-center">Your cart is empty.</div>
                    @endforelse
                </div>
            </div>
            <!-- Order Summary Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>
                    <div class="space-y-4">
                        <div>
                            <span class="block text-gray-600 font-semibold mb-2">Items</span>
                            <ul class="mb-2">
                                @php $total = 0; @endphp
                                @foreach($items as $item)
                                @php $itemTotal = $item['price'] * $item['quantity']; $total += $itemTotal; @endphp
                                <li class="flex justify-between text-sm mb-1">
                                    <span>
                                        {{ $item['product_name'] }}
                                        <span class="text-red-600 font-bold">x{{ $item['quantity'] }}</span>
                                    </span>
                                    <span class="text-gray-900 font-semibold">LKR {{ number_format($itemTotal, 2) }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-green-600">Free</span>
                        </div>
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between text-lg font-semibold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-red-600">LKR {{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 space-y-3">
                        <a href="{{ route('checkout.page') }}" class="w-full inline-block text-center bg-red-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-red-700 transition-colors">
                            Proceed to Checkout
                        </a>
                        <a href="{{ route('products') }}" class="w-full inline-block text-center bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('components.footer')