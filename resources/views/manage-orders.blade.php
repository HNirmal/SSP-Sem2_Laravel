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
// Fetch summary stats
$totalOrders = \App\Models\Order::count();
$pendingOrders = \App\Models\Order::where('status', 'pending')->count();
$deliveredOrders = \App\Models\Order::where('status', 'delivered')->count();

// Fetch recent orders (latest 10)
$orders = \App\Models\Order::with(['user'])->orderBy('created_at', 'desc')->paginate(10);
@endphp

@php
function usd_to_lkr($usd, $rate = 310) {
return $usd * $rate;
}
@endphp

<x-app-layout>
    <x-slot name="title">
        {{ __('Eye-Tec Computers | Manage Orders') }}
    </x-slot>
    <div class="flex">
        @include('navigation-menu')
        <main class="flex-1 ml-64 min-h-screen bg-gray-50">
            <div class="px-6 sm:px-6 lg:px-8 max-w-7xl mx-auto py-8">
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Total Orders</span>
                            <img src="{{ asset('icons/order.webp') }}" class="h-5 w-5" alt="Orders" />
                        </div>
                        <div class="text-2xl font-extrabold text-blue-700">{{ number_format($totalOrders) }}</div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Pending</span>
                            <span class="inline-block h-5 w-5 rounded-full bg-orange-100 flex items-center justify-center">
                                <span class="text-orange-500">&#9679;</span>
                            </span>
                        </div>
                        <div class="text-2xl font-extrabold text-orange-500">{{ number_format($pendingOrders) }}</div>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-start gap-2 border">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-600 font-semibold">Delivered</span>
                            <span class="inline-block h-5 w-5 rounded-full bg-green-100 flex items-center justify-center">
                                <span class="text-green-500">&#10003;</span>
                            </span>
                        </div>
                        <div class="text-2xl font-extrabold text-green-600">{{ number_format($deliveredOrders) }}</div>
                    </div>
                </div>
                <!-- Recent Orders Table -->
                <div class="bg-white rounded-xl shadow p-6 border">
                    <div class="mb-4 font-semibold text-lg">Recent Orders</div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="py-2 px-3 text-left font-semibold text-gray-600">Order ID</th>
                                    <th class="py-2 px-3 text-left font-semibold text-gray-600">Customer</th>
                                    <th class="py-2 px-3 text-left font-semibold text-gray-600">Date</th>
                                    <th class="py-2 px-3 text-left font-semibold text-gray-600">Status</th>
                                    <th class="py-2 px-3 text-left font-semibold text-gray-600">Amount</th>
                                    <th class="py-2 px-3 text-left font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                <tr id="order-row-{{ $order->_id }}" class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-3 text-blue-600 font-semibold">
                                        #ORD-{{ $order->order_id ?? $order->_id }}
                                    </td>
                                    <td class="py-2 px-3">
                                        <div class="font-semibold">{{ $order->user->name ?? '-' }}</div>
                                        <div class="text-gray-500">{{ $order->user->email ?? '-' }}</div>
                                    </td>
                                    <td class="py-2 px-3">{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
                                    <td class="py-2 px-3">
                                        <select class="order-status-dropdown px-2 py-1 rounded border text-xs font-semibold
                                            @if($order->status=='delivered') bg-green-100 text-green-700
                                            @elseif($order->status=='pending') bg-orange-100 text-orange-700
                                            @endif"
                                            data-id="{{ $order->_id }}">
                                            <option value="delivered" @if($order->status=='delivered') selected @endif>Delivered</option>
                                            <option value="pending" @if($order->status=='pending') selected @endif>Pending</option>
                                        </select>
                                    </td>
                                    <td class="py-2 px-3 font-semibold">LKR {{ number_format($order->total_price,2) }}</td>
                                    <td class="py-2 px-3">
                                        <button class="delete-order-btn text-red-500 hover:underline text-xs" data-id="{{ $order->_id }}">Delete</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-gray-500">No orders found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 flex justify-between items-center text-xs text-gray-500">
                        <span>
                            Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} results
                        </span>
                        <div>
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>
                <!-- Success Popup Modal -->
                <div id="orderSuccessPopup" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm relative mx-2 flex flex-col items-center border-2 border-[#FF0000]">
                        <button id="closeOrderSuccessPopup" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                        <h3 class="text-lg font-semibold mb-4 text-green-600">Success</h3>
                        <span id="orderSuccessPopupMsg" class="text-gray-700 text-center"></span>
                    </div>
                </div>
            </div>
            <script>
                // Success popup logic
                function showOrderSuccessPopup(message) {
                    document.getElementById('orderSuccessPopupMsg').textContent = message;
                    document.getElementById('orderSuccessPopup').classList.remove('hidden');
                }
                document.getElementById('closeOrderSuccessPopup').onclick = function() {
                    document.getElementById('orderSuccessPopup').classList.add('hidden');
                };

                // Status change AJAX
                document.querySelectorAll('.order-status-dropdown').forEach(function(dropdown) {
                    dropdown.onchange = function() {
                        var orderId = this.dataset.id;
                        var newStatus = this.value;
                        fetch(`{{ url('manage-orders') }}/${orderId}/status`, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    status: newStatus
                                })
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    showOrderSuccessPopup('Order status updated!');
                                    this.className = 'order-status-dropdown px-2 py-1 rounded border text-xs font-semibold ' +
                                        (newStatus === 'delivered' ? 'bg-green-100 text-green-700' :
                                            'bg-orange-100 text-orange-700');
                                    setTimeout(() => window.location.reload(), 1000); // <-- refresh after success
                                }
                            });
                    };
                });

                // Delete order AJAX
                document.querySelectorAll('.delete-order-btn').forEach(function(btn) {
                    btn.onclick = function() {
                        var orderId = this.dataset.id;
                        fetch(`{{ url('manage-orders') }}/${orderId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    document.getElementById('order-row-' + orderId).remove();
                                    showOrderSuccessPopup('Order Deleted Successfully !');
                                    setTimeout(() => window.location.reload(), 1000); // <-- refresh after success
                                }
                            });
                    };
                });
            </script>
        </main>
    </div>
</x-app-layout>