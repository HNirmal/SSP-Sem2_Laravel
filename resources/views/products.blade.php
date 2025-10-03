@include('components.header')

@vite('resources/css/app.css')

@php
function usd_to_lkr($usd, $rate = 310) {
return $usd * $rate;
}
@endphp

<main class="min-h-screen bg-gray-100">
    <div class="bg-red-600 text-white text-center py-2 text-sm font-semibold">Latest Deals on Computers & Accessories – Shop Now!</div>
    <div class="container mx-auto px-4 md:px-8 py-8">
        <h1 class="text-3xl font-bold mb-2" style="font-family: 'Poppins', sans-serif;">Products</h1>
        <p class="text-gray-600 mb-8">Discover our wide range of computers and accessories</p>
        <!-- Filters -->
        @php
        $brands = \App\Models\Products::on('mongodb')->pluck('brand_name')->unique()->filter()->values();
        $categories = \App\Models\Products::on('mongodb')->pluck('product_category')->unique()->filter()->values();
        $prices = \App\Models\Products::on('mongodb')->pluck('price')->filter()->sort()->values();
        $minPrice = $prices->min();
        $maxPrice = $prices->max();
        $priceRanges = [
        ['label' => 'All Prices', 'min' => null, 'max' => null],
        ['label' => 'LKR ' . number_format($minPrice) . ' - LKR ' . number_format($minPrice + 100), 'min' => $minPrice, 'max' => $minPrice + 100],
        ['label' => 'LKR ' . number_format($minPrice + 101) . ' - LKR ' . number_format($maxPrice - 100), 'min' => $minPrice + 101, 'max' => $maxPrice - 100],
        ['label' => 'LKR ' . number_format($maxPrice - 99) . ' - LKR ' . number_format($maxPrice), 'min' => $maxPrice - 99, 'max' => $maxPrice],
        ['label' => 'LKR ' . number_format($maxPrice) . '+', 'min' => $maxPrice, 'max' => null],
        ];

        $selectedBrand = request('brand');
        $selectedCategory = request('category');
        $selectedPrice = request('price');
        $selectedSort = request('sort', 'newest');

        $productsQuery = \App\Models\Products::on('mongodb'); // Correct MongoDB query
        if ($selectedBrand) {
        $productsQuery->where('brand_name', $selectedBrand);
        }
        if ($selectedCategory) {
        $productsQuery->where('product_category', $selectedCategory);
        }
        $selectedRange = collect($priceRanges)->first(function($range) use ($selectedPrice) {
        return $range['label'] === $selectedPrice;
        });
        if ($selectedRange && (!is_null($selectedRange['min']) || !is_null($selectedRange['max']))) {
        if (!is_null($selectedRange['min'])) $productsQuery->where('price', '>=', $selectedRange['min']);
        if (!is_null($selectedRange['max'])) $productsQuery->where('price', '<=', $selectedRange['max']);
            }
            if ($selectedSort==='low_high' ) {
            $productsQuery->orderBy('price', 'asc');
            } elseif ($selectedSort === 'high_low') {
            $productsQuery->orderBy('price', 'desc');
            } else {
            $productsQuery->orderBy('created_at', 'desc');
            }
            $products = $productsQuery->get();
            @endphp
            <form class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8" method="GET" action="{{ route('products') }}">
                <select name="brand" class="border rounded-lg px-3 py-2 text-gray-700">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand }}" {{ $selectedBrand == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                </select>
                <select name="category" class="border rounded-lg px-3 py-2 text-gray-700">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ $selectedCategory == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="price" class="border rounded-lg px-3 py-2 text-gray-700">
                    @foreach($priceRanges as $range)
                    <option value="{{ $range['label'] }}" {{ $selectedPrice == $range['label'] ? 'selected' : '' }}>{{ $range['label'] }}</option>
                    @endforeach
                </select>
                <select name="sort" class="border rounded-lg px-3 py-2 text-gray-700">
                    <option value="newest" {{ $selectedSort == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="low_high" {{ $selectedSort == 'low_high' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="high_low" {{ $selectedSort == 'high_low' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg font-semibold ml-2">Apply Filters</button>
            </form>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 flex flex-col relative transition-transform duration-300 ease-in-out hover:scale-105 hover:shadow-2xl">
                    @if($product->discount && $product->discount > 0)
                    <span class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">-{{ $product->discount }}% OFF</span>
                    @endif
                    <a href="{{ route('products.details', $product->_id) }}">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}" class="h-32 w-32 object-cover rounded-xl mb-4 mx-auto">
                        <div class="flex flex-col flex-1">
                            <h3 class="font-bold text-lg mb-1 text-gray-900 text-center" style="font-family: 'Montserrat', sans-serif;">{{ $product->product_name }}</h3>
                            <div class="text-xs text-gray-500 text-center mb-1">{{ $product->brand_name }} | {{ $product->product_category }}</div>
                            <p class="text-gray-600 text-sm mb-2 text-center">{{ Str::limit($product->description, 40, '...') }}</p>
                            <div class="text-gray-500 text-xs mb-2 text-center">{{ Str::limit($product->specification, 50, '...') }}</div>
                        </div>
                    </a>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-xl font-bold text-gray-900">LKR {{ number_format($product->price, 2) }}</span>
                        @if($product->stock_status == 'in_stock')
                        <span class="text-green-600 text-sm font-semibold">In Stock</span>
                        @else
                        <span class="text-red-500 text-sm font-semibold">Out of Stock</span>
                        @endif
                    </div>
                    @if(Auth::check())
                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white w-full py-2 mt-4 rounded-lg font-semibold hover:bg-red-700 transition">Add to Cart</button>
                    </form>
                    @else
                    <button onclick="window.location.href='{{ route('login') }}'" class="bg-red-600 text-white w-full py-2 mt-4 rounded-lg font-semibold hover:bg-red-700 transition">Add to Cart</button>
                    @endif
                </div>
                @endforeach
            </div>

    </div>
</main>

@include('components.footer')