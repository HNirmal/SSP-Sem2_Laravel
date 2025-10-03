<x-app-layout>
    @php
    $user = Auth::user();
    $userOrderCount = \App\Models\Orders::where('user_id', (string)$user->_id)->count();
    $userCartItemCount = \App\Models\Cart::where('user_id', (string)$user->_id)->where('status', 'active')->first()?->items()->count() ?? 0;
    @endphp
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center gap-4 mb-8">
                <img src="{{ Auth::user()->profile_photo_url ?? asset('icons/profile.webp') }}" class="h-16 w-16 rounded-full object-cover" alt="Profile">
                <div>
                    <div class="text-xl font-bold text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="ml-auto flex gap-2">
                    <a href="{{ route('account') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold text-sm">Edit Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-semibold text-sm border">Logout</button>
                    </form>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-3">
                    <div class="bg-white rounded-xl shadow p-4 mb-6">
                        <nav class="space-y-2">
                            <a href="#" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-red-50 text-red-600 font-semibold">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0H7v6m6 0v6" />
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('orderpage') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V5a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4" />
                                </svg>
                                Orders
                            </a>
                            <a href="{{ route('account') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 4.847.457 7.121 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Profile
                            </a>
                        </nav>
                    </div>
                    <div class="bg-white rounded-xl shadow p-4" x-data="{ showNotifications: true }">
                        <!-- Notifications removed -->
                    </div>
                </div>
                <div class="col-span-9 space-y-6">
                    <div class="grid grid-cols-3 gap-6 mb-6">
                        <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
                            <div>
                                <div class="text-sm text-gray-500">Total Orders</div>
                                <div class="text-2xl font-bold text-gray-800">{{ $userOrderCount }}</div>
                            </div>
                            <span class="bg-red-50 p-4 rounded-full">
                                <img src="{{ asset('icons/shopping.webp') }}" alt="Orders" class="h-5 w-5">
                            </span>
                        </div>
                        <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
                            <div>
                                <div class="text-sm text-gray-500">Cart Items</div>
                                <div class="text-2xl font-bold text-gray-800">{{ $userCartItemCount }}</div>
                            </div>
                            <span class="bg-red-50 p-4 rounded-full">
                                <img src="{{ asset('icons/shopping_bagg.webp') }}" alt="Cart" class="h-5 w-5">
                            </span>
                        </div>
                        <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
                            <div>
                                <div class="text-sm text-gray-500">Member Since</div>
                                <div class="text-l font-bold text-gray-800 mb-1 mt-2">
                                    {{ Auth::user()->created_at->format('Y F d') }}
                                </div>
                            </div>
                            <span class="bg-red-50 p-4 rounded-full">
                                <img src="{{ asset('icons/calendar.webp') }}" alt="Calendar" class="h-5 w-5">
                            </span>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 mb-6" x-data="{ showContact: false }">
                        <div class="font-bold text-lg mb-4">Quick Actions</div>
                        <div class="flex gap-4">
                            <a href="{{ route('products') }}" class="bg-red-600 text-white px-8 py-3 rounded-lg font-semibold flex items-center gap-2">
                                <img src="{{ asset('icons/shopping_bag.webp') }}" alt="Shop Now" class="h-5 w-5">
                                Shop Now
                            </a>
                            <button @click="showContact = true" type="button" class="bg-gray-100 text-gray-700 px-8 py-3 rounded-lg font-semibold flex items-center gap-2">
                                <img src="{{ asset('icons/call.webp') }}" alt="Contact Support" class="h-5 w-5">
                                Contact Support
                            </button>
                        </div>
                        <div x-show="showContact" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
                            <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-sm relative">
                                <button @click="showContact = false" class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-xl font-bold">&times;</button>
                                <div class="font-bold text-lg mb-4">Contact Info</div>
                                <div class="mb-4 flex flex-col gap-3">
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <img src="{{ asset('icons/call.webp') }}" alt="Phone" class="h-5 w-5">
                                        <span class="font-semibold">032 22 52 971</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <img src="{{ asset('icons/email.webp') }}" alt="Email" class="h-5 w-5">
                                        <span class="font-semibold">support@eyetec.com</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6">
                        <!-- Account Activity removed -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>