@include('components.header')

@vite('resources/css/app.css')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Poppins:wght@700&display=swap" rel="stylesheet">
<style>
    /* From Uiverse.io by JaydipPrajapati1910 */
    .button {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 10px 15px;
        gap: 15px;
        background-color: #e53935;
        outline: 3px #e53935 solid;
        outline-offset: -3px;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        transition: 400ms;
    }

    .button .text {
        color: white;
        font-weight: 700;
        font-size: 1em;
        transition: 400ms;
    }

    .button svg path {
        transition: 400ms;
    }

    .button:hover {
        background-color: transparent;
    }

    .button:hover .text {
        color: #e53935;
    }

    .button:hover svg path {
        fill: #e53935;
    }
</style>

<main class="bg-gray-100 min-h-screen">
    <section class="relative">
        <img src="{{ asset('images/banner.png') }}" alt="Banner" class="w-full h-[32rem] object-cover opacity-100 contrast-125">
        <div class="absolute top-0 left-0 w-full h-full flex flex-col justify-center items-center text-white">
            <h1 class="text-5xl font-extrabold mb-4 text-center" style="font-family: 'Montserrat', sans-serif;">Power Up Your Setup</h1>
            <div class="mb-6">
                <p class="text-xl font-normal text-center leading-tight" style="font-family: 'Montserrat', sans-serif;">
                    "Get the ultimate performance boost with top-quality computer accessories —
                </p>
                <p class="text-xl font-normal text-center leading-tight mt-2" style="font-family: 'Montserrat', sans-serif;">
                    delivered straight to your door with speed, ease, and unbeatable affordability"
                </p>
            </div>
            <!-- From Uiverse.io by JaydipPrajapati1910 -->
            <a href="{{ route('products') }}">
                <button class="button">
                    <svg viewBox="0 0 16 16" class="bi bi-cart-check" height="24" width="24" xmlns="http://www.w3.org/2000/svg" fill="#fff">
                        <path d="M11.354 6.354a.5.5 0 0 0-.708-.708L8 8.293 6.854 7.146a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"></path>
                        <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"></path>
                    </svg>
                    <p class="text">Shop Now</p>
                </button>
            </a>
        </div>
    </section>

    <section class="py-12 bg-gray-100">
        <div class="container mx-auto px-4 md:px-8">
            <h2 class="text-3xl font-bold text-center mb-2" style="font-family: 'Poppins', sans-serif;">Featured Categories</h2>
            <p class="text-center text-gray-600 mb-8">Explore our top-selling computer products and accessories</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                $products = \App\Models\Products::take(4)->get();
                @endphp
                @foreach($products as $product)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-7 flex flex-col items-center transition-transform duration-300 ease-in-out hover:scale-105 hover:shadow-red-500/50 hover:shadow-2xl">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-32 w-32 object-cover rounded-xl mb-5 shadow-sm">
                    <h3 class="font-bold text-xl mb-2 text-gray-900 text-center" style="font-family: 'Montserrat', sans-serif;">{{ $product->product_name }}</h3>
                    <p class="text-gray-600 text-base mb-6 text-center" style="font-family: 'Montserrat', sans-serif;">{{ Str::limit($product->description, 117, '....') }}</p>
                    <a href="{{ route('products') }}" class="text-red-600 font-semibold mt-auto flex items-center gap-1 hover:underline" style="font-family: 'Montserrat', sans-serif;">
                        Shop Now <span class="ml-1">&rarr;</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="container mx-auto px-4 md:px-8">
            <h2 class="text-3xl font-bold text-center mb-2" style="font-family: 'Poppins', sans-serif;">Why Choose Eyetec Computers?</h2>
            <p class="text-center text-gray-600 mb-8" style="font-family: 'Montserrat', sans-serif;">Explore our top-selling computer products and accessories</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-gray-100 rounded-2xl p-8 text-center flex flex-col items-center">
                    <div class="bg-red-100 rounded-full flex items-center justify-center h-16 w-16 mb-5">
                        <img src="{{ asset('icons/dollar.webp') }}" alt="Affordable Prices" class="h-8 w-8">
                    </div>
                    <h3 class="font-bold text-xl mb-2 text-gray-900 text-center" style="font-family: 'Poppins', sans-serif;">Affordable Prices</h3>
                    <p class="text-gray-600 text-base mb-6 text-center" style="font-family: 'Montserrat', sans-serif;">Competitive pricing on all our computer products and accessories</p>
                </div>
                <div class="bg-gray-100 rounded-2xl p-8 text-center flex flex-col items-center">
                    <div class="bg-red-100 rounded-full flex items-center justify-center h-16 w-16 mb-5">
                        <img src="{{ asset('icons/delivery.webp') }}" alt="Fast Delivery" class="h-8 w-8">
                    </div>
                    <h3 class="font-bold text-xl mb-2 text-gray-900 text-center" style="font-family: 'Poppins', sans-serif;">Fast Delivery</h3>
                    <p class="text-gray-600 text-base mb-6 text-center" style="font-family: 'Montserrat', sans-serif;">Quick and reliable shipping to get your products to you fast</p>
                </div>
                <div class="bg-gray-100 rounded-2xl p-8 text-center flex flex-col items-center">
                    <div class="bg-red-100 rounded-full flex items-center justify-center h-16 w-16 mb-5">
                        <img src="{{ asset('icons/warranty.webp') }}" alt="Warranty Support" class="h-8 w-8">
                    </div>
                    <h3 class="font-bold text-xl mb-2 text-gray-900 text-center" style="font-family: 'Poppins', sans-serif;">Warranty Support</h3>
                    <p class="text-gray-600 text-base mb-6 text-center" style="font-family: 'Montserrat', sans-serif;">Comprehensive warranty coverage and excellent customer support</p>
                </div>
                <div class="bg-gray-100 rounded-2xl p-8 text-center flex flex-col items-center">
                    <div class="bg-red-100 rounded-full flex items-center justify-center h-16 w-16 mb-5">
                        <img src="{{ asset('icons/brand.webp') }}" alt="Trusted Brand" class="h-8 w-8">
                    </div>
                    <h3 class="font-bold text-xl mb-2 text-gray-900 text-center" style="font-family: 'Poppins', sans-serif;">Trusted Brand</h3>
                    <p class="text-gray-600 text-base mb-6 text-center" style="font-family: 'Montserrat', sans-serif;">Years of experience serving satisfied customers worldwide</p>
                </div>
            </div>
        </div>
    </section>
</main>

@include('components.footer')