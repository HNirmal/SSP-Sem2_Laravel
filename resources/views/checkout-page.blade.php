@include('components.header')
@vite('resources/css/app.css')

@if(session('order_success'))
<div class="bg-green-500 text-white text-center py-2 font-semibold mb-4">
    {{ session('order_success') }}
</div>
@endif

@php
$user = Auth::user();
$cart = \App\Models\Cart::where('user_id', (string)$user->_id)->where('status', 'active')->first();
$items = $cart ? $cart->items()->get() : collect();
$total = 0;
$now = \Carbon\Carbon::now();
$deliveryStart = $now->copy()->addWeek();
$deliveryEnd = $now->copy()->addDays(10);
@endphp

<div class="bg-white py-8">
    <div class="max-w-5xl mx-auto px-4">
        {{-- Remove checkout and subtitle --}}
        <div class="flex justify-center items-center mb-8">
            <div class="flex items-center gap-8 justify-center">
                <div class="flex flex-col items-center">
                    <span class="w-8 h-8 rounded-full bg-red-600 text-white flex items-center justify-center font-bold">1</span>
                    <span class="text-xs mt-2 text-gray-700">Cart</span>
                </div>
                <div class="border-t-2 border-red-600 w-16"></div>
                <div class="flex flex-col items-center">
                    <span class="w-8 h-8 rounded-full bg-red-600 text-white flex items-center justify-center font-bold">2</span>
                    <span class="text-xs mt-2 text-gray-700">Checkout</span>
                </div>
                <div class="border-t-2 border-gray-300 w-16"></div>
                <div class="flex flex-col items-center">
                    <span class="w-8 h-8 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold">3</span>
                    <span class="text-xs mt-2 text-gray-700">Order Confirmation</span>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('checkout.place') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Shipping Information -->
                <div class="md:col-span-2">
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h2 class="text-lg font-semibold mb-4">Shipping Information</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="name" class="border rounded-lg px-3 py-2" placeholder="Full Name" required>
                            <input type="email" name="email" class="border rounded-lg px-3 py-2" placeholder="Email Address" required>
                            <input type="text" name="phone" class="border rounded-lg px-3 py-2" placeholder="Phone Number" required>
                            <select name="country" class="border rounded-lg px-3 py-2" required>
                                <option value="">Country</option>
                                <option value="Sri Lanka">Sri Lanka</option>
                                <option value="United States">United States</option>
                                <option value="India">India</option>
                                <!-- Add more countries as needed -->
                            </select>
                        </div>
                        <input type="text" name="address" class="border rounded-lg px-3 py-2 mt-4 w-full" placeholder="Address" required>
                        <label class="flex items-center mt-2">
                            <input type="checkbox" name="same_billing" class="mr-2"> Same as billing address
                        </label>
                    </div>
                    <!-- Payment Method -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h2 class="text-lg font-semibold mb-4">Payment Method</h2>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="radio" name="payment_method" value="card" class="mr-2" required>
                                <span class="font-semibold">Credit/Debit Card</span>
                                <span class="ml-2 flex gap-1">
                                    <img src="{{ asset('icons/visa.webp') }}" class="h-5" alt="Visa">
                                    <img src="{{ asset('icons/mastercard.webp') }}" class="h-5" alt="Mastercard">
                                </span>
                            </label>
                            <div class="grid grid-cols-2 gap-4 mt-2">
                                <input type="text" name="card_number" class="border rounded-lg px-3 py-2" placeholder="Card Number">
                                <input type="text" name="card_expiry" class="border rounded-lg px-3 py-2" placeholder="MM/YY">
                                <input type="text" name="card_cvv" class="border rounded-lg px-3 py-2" placeholder="CVV">
                                <input type="text" name="card_name" class="border rounded-lg px-3 py-2" placeholder="Cardholder Name">
                            </div>
                        </div>
                        <label class="flex items-center mt-4">
                            <input type="radio" name="payment_method" value="cod" class="mr-2" required>
                            <span class="font-semibold">Cash on Delivery</span>
                            <img src="{{ asset('icons/cash.webp') }}" class="h-5 ml-2" alt="Cash">
                        </label>
                    </div>
                    <!-- Additional Notes -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h2 class="text-lg font-semibold mb-4">Additional Notes</h2>
                        <textarea name="notes" class="border rounded-lg px-3 py-2 w-full" placeholder="Special delivery instructions or notes..."></textarea>
                    </div>
                </div>
                <!-- Order Summary -->
                <div class="md:col-span-1 flex justify-center">
                    <div class="bg-gray-50 rounded-lg p-6 mb-6" style="min-width:350px; max-width:420px; width:100%;">
                        <h2 class="text-lg font-bold mb-4">Order Summary</h2>
                        <div class="mb-4">
                            <span class="block text-gray-700 font-semibold mb-2">Items</span>
                            <ul>
                                @foreach($items as $item)
                                @php
                                $product = \App\Models\Products::find($item->product_id);
                                $itemTotal = $product ? $product->price * $item->quantity : 0;
                                $total += $itemTotal;
                                @endphp
                                <li class="flex justify-between text-sm mb-1">
                                    <span>{{ $product->product_name ?? 'Product' }} <span class="text-red-600 font-bold">x{{ $item->quantity }}</span></span>
                                    <span class="text-gray-900 font-semibold">LKR {{ number_format($itemTotal, 2) }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-green-600">Free</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold mb-2 border-t border-gray-200 pt-4">
                            <span class="text-gray-900">Total</span>
                            <span class="text-red-600">LKR {{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex items-center gap-2 mt-4">
                            <span>
                                <img src="{{ asset('icons/delivery.webp') }}" alt="Truck" class="inline-block align-middle" style="height:22px;width:22px;">
                            </span>
                            <span class="text-sm text-gray-700 font-semibold">Estimated Delivery<br>
                                <span class="font-normal">{{ $deliveryStart->format('F d') }}-{{ $deliveryEnd->format('d, Y') }}</span>
                            </span>
                        </div>
                        <button type="submit" class="w-full bg-red-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-red-700 transition-colors mt-6">
                            Place Order
                        </button>
                        <a href="{{ route('cart.index') }}" class="block text-center text-gray-500 mt-4 hover:underline">&larr; Back to Cart</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@include('components.footer')