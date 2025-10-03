@php
$user = auth()->user();
if (!$user || !in_array('admin', (array)($user->roles ?? []))) {
\Illuminate\Support\Facades\Auth::guard('web')->logout();
\Illuminate\Support\Facades\Session::invalidate();
\Illuminate\Support\Facades\Session::regenerateToken();
header('Location: ' . route('home'));
exit;
}
@endphp

@php
$customerCount = \App\Models\User::where('roles', 'customer')->count();
$adminCount = \App\Models\User::where('roles', 'admin')->count();
$productCount = \App\Models\Products::count();
$orderCount = \App\Models\Order::count();
$revenue = \App\Models\Order::sum('total_price');

// Calculate monthly sales for the chart (works for MongoDB and SQL)
$monthlySales = array_fill(0, 12, 0);
foreach (\App\Models\Order::all() as $order) {
$month = \Carbon\Carbon::parse($order->created_at)->month;
$monthlySales[$month - 1] += floatval($order->total_price);
}
@endphp

<x-app-layout>
    <x-slot name="title">
        {{ __('Eye-Tec Computers | Dashboard') }}
    </x-slot>
    <div class="flex">
        @include('navigation-menu')
        <main class="flex-1 ml-64 min-h-screen bg-gray-50">
            <!-- Removed empty divs after sidebar -->
            <div class="px-6 sm:px-6 lg:px-8 max-w-7xl mx-auto py-8">
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Total Customers</span>
                            <img src="{{ asset('icons/customer.webp') }}" class="h-6 w-6" alt="Customers" />
                        </div>
                        <div class="text-3xl font-extrabold text-[#FF0000]">{{ number_format($customerCount) }}</div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Total Admins</span>
                            <img src="{{ asset('icons/admin.webp') }}" class="h-6 w-6" alt="Admins" />
                        </div>
                        <div class="text-3xl font-extrabold text-[#FF0000]">{{ number_format($adminCount) }}</div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Total Products</span>
                            <img src="{{ asset('icons/products.webp') }}" class="h-6 w-6" alt="Products" />
                        </div>
                        <div class="text-3xl font-extrabold text-[#FF0000]">{{ number_format($productCount) }}</div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Total Orders</span>
                            <img src="{{ asset('icons/order.webp') }}" class="h-6 w-6" alt="Orders" />
                        </div>
                        <div class="text-3xl font-extrabold text-[#FF0000]">{{ number_format($orderCount) }}</div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Total Revenue</span>
                            <img src="{{ asset('icons/revenue.webp') }}" class="h-6 w-6" alt="Revenue" />
                        </div>
                        <div class="text-3xl font-extrabold text-[#FF0000]">LKR {{ number_format($revenue, 2) }}</div>
                    </div>
                </div>
                <!-- Sales Over Time Chart -->
                <div class="bg-white rounded-xl shadow p-8 border w-full">
                    <div class="mb-4 font-semibold text-lg">Sales Over Time</div>
                    <canvas id="salesChart" height="140"></canvas>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const monthlySales = @json($monthlySales);
                const ctx = document.getElementById('salesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Sales',
                            data: monthlySales,
                            borderColor: '#FF0000',
                            backgroundColor: 'rgba(255,0,0,0.1)',
                            pointBackgroundColor: '#FF0000',
                            pointBorderColor: '#fff',
                            pointRadius: 5,
                            fill: false,
                            tension: 0.3
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    color: '#FF0000'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                ticks: {
                                    color: '#333',
                                    callback: value => 'LKR ' + value.toLocaleString()
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#333'
                                }
                            }
                        }
                    }
                });
            </script>
        </main>
    </div>
</x-app-layout>