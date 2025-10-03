<div>
    @if (Auth::user()->roles === 'admin')
    <aside class="fixed top-0 left-0 h-full w-64 bg-white border-r border-gray-200 flex flex-col z-40">
        <div class="flex items-center justify-center h-20 border-b border-gray-100">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('logo/Logo.png') }}" alt="Eye Tec Computers" class="h-9 w-auto" />
            </a>
        </div>
        <nav class="flex-1 py-6 px-4 flex flex-col gap-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-red-50 text-[#FF0000]' : 'text-gray-700 hover:bg-gray-100' }}">
                <img src="{{ asset('icons/dashboard.png') }}" class="h-5 w-5" alt="Dashboard" />
                Dashboard
            </a>
            <a href="{{ route('manage-products') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('manage-products') ? 'bg-red-50 text-[#FF0000]' : 'text-gray-700 hover:bg-gray-100' }}">
                <img src="{{ asset('icons/products.webp') }}" class="h-5 w-5" alt="Products" />
                Products
            </a>
            <a href="{{ route('manage-orders') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('manage-orders') ? 'bg-red-50 text-[#FF0000]' : 'text-gray-700 hover:bg-gray-100' }}">
                <img src="{{ asset('icons/order.webp') }}" class="h-5 w-5" alt="Orders" />
                Orders
            </a>
            <a href="{{ route('manage-customers') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('manage-customers') ? 'bg-red-50 text-[#FF0000]' : 'text-gray-700 hover:bg-gray-100' }}">
                <img src="{{ asset('icons/customer.webp') }}" class="h-5 w-5" alt="Customers" />
                Customers
            </a>
            <a href="{{ route('manage-admins') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('manage-admins') ? 'bg-red-50 text-[#FF0000]' : 'text-gray-700 hover:bg-gray-100' }}">
                <img src="{{ asset('icons/admin.webp') }}" class="h-5 w-5" alt="Admins" />
                Admins
            </a>
            <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->routeIs('profile.show') ? 'bg-red-50 text-[#FF0000]' : 'text-gray-700 hover:bg-gray-100' }}">
                <img src="{{ asset('icons/profile.webp') }}" class="h-5 w-5" alt="Profile" />
                Profile
            </a>
        </nav>
        <div class="mt-auto px-4 py-6 border-t border-gray-100 flex items-center gap-3">
            <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
            <div>
                <div class="font-semibold text-gray-800 text-sm">{{ Auth::user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="text-xs text-gray-500 hover:text-[#FF0000]">Logout</button>
                </form>
            </div>
        </div>
    </aside>
    @endif
</div>