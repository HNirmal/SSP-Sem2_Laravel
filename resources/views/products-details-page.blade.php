@include('components.header')

@vite('resources/css/app.css')

<main class="min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 md:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
            <div class="flex items-stretch min-h-full">
                <div class="w-full flex items-center justify-center min-h-full">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}" class="rounded-2xl shadow-2xl object-cover w-full h-full max-h-[600px] min-h-[400px] transition duration-300 ease-in-out" style="aspect-ratio: 1.1/1; background: #f8f8f8;">
                </div>
            </div>
            <div class="min-h-full flex flex-col justify-between">
                <h1 class="text-3xl font-bold mb-2" style="font-family: 'Poppins', sans-serif;">{{ $product->product_name }}</h1>
                <div class="mb-2 text-gray-700">
                    <span class="font-semibold">Brand:</span> {{ $product->brand_name }}<br>
                    <span class="font-semibold">Category:</span> {{ $product->product_category }}
                </div>
                <div class="text-2xl font-bold text-red-600 mb-2">LKR {{ number_format($product->price, 2) }}</div>
                <div class="mb-2">
                    @if($product->new_stock === true || $product->stock_status === 'in_stock')
                    <span class="text-green-600 font-semibold">● In Stock</span>
                    @else
                    <span class="text-red-500 font-semibold">● Out of Stock</span>
                    @endif
                </div>
                <p class="mb-4 text-gray-800">{{ $product->description }}</p>
                <div class="mb-4">
                    <h3 class="font-bold mb-2">Key Specifications:</h3>
                    <ul class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700 list-disc pl-6">
                        @foreach(explode(',', $product->specification) as $spec)
                        @if(trim($spec) !== '')
                        <li>{{ trim($spec) }}</li>
                        @endif
                        @endforeach
                    </ul>
                </div>
                <form method="POST" action="{{ route('cart.add', $product->_id) }}" class="mt-6">
                    @csrf
                    <div class="flex items-center mb-4">
                        <label for="quantity" class="font-semibold mr-4">Quantity:</label>
                        <div class="flex items-center">
                            <button type="button" onclick="changeQty(-1)" class="px-3 py-1 bg-gray-200 rounded-l hover:bg-gray-300">-</button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" class="w-12 text-center border-t border-b border-gray-300" style="height:2.2rem;">
                            <button type="button" onclick="changeQty(1)" class="px-3 py-1 bg-gray-200 rounded-r hover:bg-gray-300">+</button>
                        </div>
                    </div>
                    @if(Auth::check())
                    <button type="submit" class="bg-red-600 text-white w-full py-3 rounded-lg font-semibold text-lg flex items-center justify-center gap-2 hover:bg-red-700 transition">
                        <img src="{{ asset('icons/cart.webp') }}" alt="Cart" class="h-6 w-6" style="filter: brightness(0) invert(1);">
                        Add to Cart
                    </button>
                    @else
                    <button type="button" onclick="window.location.href='{{ route('login') }}'" class="bg-red-600 text-white w-full py-3 rounded-lg font-semibold text-lg flex items-center justify-center gap-2 hover:bg-red-700 transition">
                        <img src="{{ asset('icons/cart.webp') }}" alt="Cart" class="h-6 w-6" style="filter: brightness(0) invert(1);">
                        Add to Cart
                    </button>
                    @endif
                </form>
                <script>
                    function changeQty(val) {
                        var qty = document.getElementById('quantity');
                        var newVal = parseInt(qty.value) + val;
                        if (newVal < 1) newVal = 1;
                        qty.value = newVal;
                    }
                </script>
            </div>
        </div>
    </div>
</main>

@include('components.footer')