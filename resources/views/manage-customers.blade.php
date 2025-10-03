@php
$user = auth()->user();
if (!$user || ($user->roles ?? '') !== 'admin') {
\Illuminate\Support\Facades\Auth::guard('web')->logout();
\Illuminate\Support\Facades\Session::invalidate();
\Illuminate\Support\Facades\Session::regenerateToken();
header('Location: ' . route('home'));
exit;
}
@endphp

<x-app-layout>
    <x-slot name="title">
        {{ __('Eye-Tec Computers | Manage Customers') }}
    </x-slot>
    <div class="flex">
        @include('navigation-menu')
        <main class="flex-1 ml-64 min-h-screen bg-gray-50">
            <div class="px-6 sm:px-6 lg:px-8 max-w-7xl mx-auto py-8">
                <form method="GET" action="{{ route('manage-customers') }}" class="mb-6 flex flex-col sm:flex-row gap-4 items-center relative" id="searchForm">
                    <div class="relative w-full sm:w-64">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search by name or email"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#FF0000] transition pr-10"
                            autocomplete="off"
                            id="searchInput" />
                        @if (!empty($search))
                        <button type="button"
                            class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-lg focus:outline-none"
                            id="clearSearchX"
                            tabindex="-1"
                            aria-label="Clear search">
                            &times;
                        </button>
                        @endif
                    </div>
                </form>
                <!-- Customers as Cards -->
                <div id="customerCardsContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($customers as $customer)
                    <div id="customer-card-{{ $customer->_id }}" class="bg-white rounded-xl shadow-lg p-6 flex flex-col gap-2">
                        <div class="font-semibold text-lg text-gray-800 break-all">{{ $customer->name }}</div>
                        <div class="text-gray-600 break-all">{{ $customer->email }}</div>
                        <div class="text-xs text-gray-500">Created: {{ $customer->created_at ? $customer->created_at->format('Y-m-d H:i') : '-' }}</div>
                        <div class="text-xs text-gray-500">Updated: <span class="customer-updated-at">{{ $customer->updated_at ? $customer->updated_at->format('Y-m-d H:i') : '-' }}</span></div>
                        <div class="flex gap-2 mt-2">
                            <button class="edit-btn px-3 py-1 bg-[#FF0000] text-white rounded hover:bg-[#E60000] transition w-full"
                                data-id="{{ $customer->_id }}"
                                data-name="{{ $customer->name }}"
                                data-email="{{ $customer->email }}">
                                Edit
                            </button>
                            <button class="delete-btn px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition w-full"
                                data-id="{{ $customer->_id }}">
                                Delete
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center text-gray-500 py-8">No customers found.</div>
                    @endforelse
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-4 sm:p-8 w-full max-w-md relative mx-2">
                    <button id="closeModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-xl font-semibold mb-4">Edit Customer</h3>
                    <form id="editForm" class="flex flex-col gap-4" autocomplete="off">
                        <input type="hidden" name="id" id="editId">
                        <div>
                            <label for="editName" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" id="editName" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#FF0000] text-xs sm:text-sm" required>
                            <div id="editNameError" class="text-red-500 text-xs sm:text-sm mt-1 hidden"></div>
                        </div>
                        <div>
                            <label for="editEmail" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="editEmail" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#FF0000] text-xs sm:text-sm" required>
                            <div id="editEmailError" class="text-red-500 text-xs sm:text-sm mt-1 hidden"></div>
                        </div>
                        <div>
                            <label for="editPassword" class="block text-sm font-medium text-gray-700">New Password</label>
                            <input type="password" name="password" id="editPassword" autocomplete="off" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#FF0000] text-xs sm:text-sm">
                            <div id="editPasswordError" class="text-red-500 text-xs sm:text-sm mt-1 hidden"></div>
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4">
                            <button type="submit" class="px-4 py-2 bg-[#FF0000] text-white rounded-lg hover:bg-[#E60000] transition w-full sm:w-auto">Save</button>
                        </div>
                        <div id="editError" class="text-red-500 text-xs sm:text-sm mt-2 hidden"></div>
                    </form>
                </div>
            </div>

            <!-- Success Popup Modal -->
            <div id="successPopup" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm relative mx-2 flex flex-col items-center border-2 border-[#FF0000]">
                    <button id="closeSuccessPopup" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-lg font-semibold mb-4 text-green-600">Success</h3>
                    <span id="successPopupMsg" class="text-gray-700 text-center"></span>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div id="deleteConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm relative mx-2">
                    <button id="closeDeleteConfirmModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-lg font-semibold mb-4 text-red-600">Delete Customer</h3>
                    <p class="mb-6 text-gray-700" id="deleteConfirmText">Are you sure you want to delete this customer?</p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2">
                        <button id="cancelDeleteBtn" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition w-full sm:w-auto">Cancel</button>
                        <button id="confirmDeleteBtn" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition w-full sm:w-auto">Delete</button>
                    </div>
                </div>
            </div>

            <script>
                // Helper to re-bind edit/delete events for all cards
                function bindCustomerCardEvents() {
                    document.querySelectorAll('.edit-btn').forEach(btn => {
                        btn.onclick = function() {
                            const card = document.getElementById('customer-card-' + this.dataset.id);
                            document.getElementById('editId').value = this.dataset.id;
                            document.getElementById('editName').value = card.querySelector('div.font-semibold').textContent.trim();
                            document.getElementById('editEmail').value = card.querySelector('div.text-gray-600').textContent.trim();
                            document.getElementById('editError').classList.add('hidden');
                            document.getElementById('editNameError').classList.add('hidden');
                            document.getElementById('editEmailError').classList.add('hidden');
                            document.getElementById('editPasswordError').classList.add('hidden');
                            document.getElementById('editModal').classList.remove('hidden');
                        };
                    });
                    document.querySelectorAll('.delete-btn').forEach(btn => {
                        btn.onclick = function() {
                            deleteCustomerId = this.dataset.id;
                            document.getElementById('deleteConfirmModal').classList.remove('hidden');
                        };
                    });
                }

                // Initial bind
                bindCustomerCardEvents();

                // Close modal handler
                document.getElementById('closeModal').onclick = function() {
                    document.getElementById('editModal').classList.add('hidden');
                };

                function showSuccessPopup(message) {
                    const popup = document.getElementById('successPopup');
                    document.getElementById('successPopupMsg').textContent = message;
                    popup.classList.remove('hidden');
                }

                document.getElementById('closeSuccessPopup').onclick = function() {
                    document.getElementById('successPopup').classList.add('hidden');
                };

                // Edit form submit handler
                document.getElementById('editForm').onsubmit = function(e) {
                    e.preventDefault();
                    let id = document.getElementById('editId').value;
                    let name = document.getElementById('editName').value;
                    let email = document.getElementById('editEmail').value;
                    let password = document.getElementById('editPassword').value;
                    document.getElementById('editError').classList.add('hidden');
                    document.getElementById('editNameError').classList.add('hidden');
                    document.getElementById('editEmailError').classList.add('hidden');
                    document.getElementById('editPasswordError').classList.add('hidden');
                    let payload = {
                        name,
                        email
                    };
                    if (password) {
                        payload.password = password;
                    }
                    fetch(`{{ url('manage-customers') }}/${id}`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(payload)
                        })
                        .then(async res => {
                            if (res.ok) {
                                let data = await res.json();
                                if (data.success) {
                                    let card = document.getElementById('customer-card-' + id);
                                    card.querySelector('div.font-semibold').textContent = name;
                                    card.querySelector('div.text-gray-600').textContent = email;
                                    card.querySelector('.customer-updated-at').textContent = (new Date()).toISOString().slice(0, 16).replace('T', ' ');
                                    document.getElementById('editModal').classList.add('hidden');
                                    showSuccessPopup('Customer updated successfully!');
                                } else {
                                    document.getElementById('editError').textContent = 'Update failed.';
                                    document.getElementById('editError').classList.remove('hidden');
                                }
                            } else if (res.status === 422) {
                                let errorData = await res.json();
                                let errors = errorData.errors || {};
                                if (errors.name) {
                                    document.getElementById('editNameError').textContent = errors.name.join(' ');
                                    document.getElementById('editNameError').classList.remove('hidden');
                                }
                                if (errors.email) {
                                    document.getElementById('editEmailError').textContent = errors.email.join(' ');
                                    document.getElementById('editEmailError').classList.remove('hidden');
                                }
                                if (errors.password) {
                                    document.getElementById('editPasswordError').textContent = errors.password.join(' ');
                                    document.getElementById('editPasswordError').classList.remove('hidden');
                                }
                                let otherErrors = Object.keys(errors).filter(k => !['name', 'email', 'password'].includes(k));
                                if (otherErrors.length) {
                                    document.getElementById('editError').textContent = otherErrors.map(k => errors[k].join(' ')).join(' ');
                                    document.getElementById('editError').classList.remove('hidden');
                                }
                            } else {
                                document.getElementById('editError').textContent = 'Update failed.';
                                document.getElementById('editError').classList.remove('hidden');
                            }
                        })
                        .catch(err => {
                            document.getElementById('editError').textContent = 'Update failed.';
                            document.getElementById('editError').classList.remove('hidden');
                        });
                };

                // Delete button handler
                let deleteCustomerId = null;
                // Already bound by bindCustomerCardEvents

                document.getElementById('closeDeleteConfirmModal').onclick = function() {
                    document.getElementById('deleteConfirmModal').classList.add('hidden');
                    deleteCustomerId = null;
                };
                document.getElementById('cancelDeleteBtn').onclick = function() {
                    document.getElementById('deleteConfirmModal').classList.add('hidden');
                    deleteCustomerId = null;
                };

                document.getElementById('confirmDeleteBtn').onclick = function() {
                    if (!deleteCustomerId) return;
                    fetch(`{{ url('manage-customers') }}/${deleteCustomerId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById('customer-card-' + deleteCustomerId).remove();
                                document.getElementById('deleteConfirmModal').classList.add('hidden');
                                showSuccessPopup('Customer deleted successfully!');
                            } else {
                                document.getElementById('deleteConfirmModal').classList.add('hidden');
                                alert('Delete failed.');
                            }
                            deleteCustomerId = null;
                        })
                        .catch(err => {
                            document.getElementById('deleteConfirmModal').classList.add('hidden');
                            alert('Delete failed.');
                            deleteCustomerId = null;
                        });
                };

                // Clear search button handler (always present, robust)
                document.getElementById('clearSearchX')?.addEventListener('click', function() {
                    window.location.href = '{{ route("manage-customers") }}';
                });

                // If you ever add cards dynamically, call bindCustomerCardEvents() again.
            </script>
        </main>
    </div>
</x-app-layout>