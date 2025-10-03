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
        {{ __('Eye-Tec Computers | Manage Admins') }}
    </x-slot>
    <div class="flex">
        @include('navigation-menu')
        <main class="flex-1 ml-64 min-h-screen bg-gray-50">
            <div class="px-6 sm:px-6 lg:px-8 max-w-7xl mx-auto py-8">
                <form method="GET" action="{{ route('manage-admins') }}" class="mb-6 flex flex-col sm:flex-row gap-4 items-center relative" id="searchForm">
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
                <!-- Admins as Cards -->
                <div id="adminCardsContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($admins as $admin)
                    <div id="admin-card-{{ $admin->_id }}" class="bg-white rounded-xl shadow-lg p-6 flex flex-col gap-2">
                        <div class="font-semibold text-lg text-gray-800 break-all">{{ $admin->name }}</div>
                        <div class="text-gray-600 break-all">{{ $admin->email }}</div>
                        <div class="text-xs text-gray-500">Created: {{ $admin->created_at ? $admin->created_at->format('Y-m-d H:i') : '-' }}</div>
                        <div class="text-xs text-gray-500">Updated: <span class="admin-updated-at">{{ $admin->updated_at ? $admin->updated_at->format('Y-m-d H:i') : '-' }}</span></div>
                        <div class="flex gap-2 mt-2">
                            <button class="edit-btn px-3 py-1 bg-[#FF0000] text-white rounded hover:bg-[#E60000] transition w-full"
                                data-id="{{ $admin->_id }}"
                                data-name="{{ $admin->name }}"
                                data-email="{{ $admin->email }}">
                                Edit
                            </button>
                            <button class="delete-btn px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition w-full"
                                data-id="{{ $admin->_id }}">
                                Delete
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center text-gray-500 py-8">No admins found.</div>
                    @endforelse
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-4 sm:p-8 w-full max-w-md relative mx-2">
                    <button id="closeModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-xl font-semibold mb-4">Edit Admin</h3>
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

            <!-- Add Admin Modal -->
            <div id="addAdminModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-4 sm:p-8 w-full max-w-md relative mx-2">
                    <button id="closeAddAdminModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-xl font-semibold mb-4">Add Admin</h3>
                    <form id="addAdminForm" class="flex flex-col gap-4" autocomplete="off">
                        <div>
                            <label for="addAdminName" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" id="addAdminName" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#FF0000] text-xs sm:text-sm" required>
                            <div id="addAdminNameError" class="text-red-500 text-xs sm:text-sm mt-1 hidden"></div>
                        </div>
                        <div>
                            <label for="addAdminEmail" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="addAdminEmail" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#FF0000] text-xs sm:text-sm" required>
                            <div id="addAdminEmailError" class="text-red-500 text-xs sm:text-sm mt-1 hidden"></div>
                        </div>
                        <div>
                            <label for="addAdminPassword" class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" name="password" id="addAdminPassword" autocomplete="off" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#FF0000] text-xs sm:text-sm" required>
                            <div id="addAdminPasswordError" class="text-red-500 text-xs sm:text-sm mt-1 hidden"></div>
                        </div>
                        <div>
                            <label for="addAdminPasswordConfirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="addAdminPasswordConfirmation" autocomplete="off" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#FF0000] text-xs sm:text-sm" required>
                            <div id="addAdminPasswordConfirmationError" class="text-red-500 text-xs sm:text-sm mt-1 hidden"></div>
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4">
                            <button type="submit" class="px-4 py-2 bg-[#FF0000] text-white rounded-lg hover:bg-[#E60000] transition w-full sm:w-auto">Add Admin</button>
                        </div>
                        <div id="addAdminGeneralError" class="text-red-500 text-xs sm:text-sm mt-2 hidden"></div>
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
                    <h3 class="text-lg font-semibold mb-4 text-red-600">Delete Admin</h3>
                    <p class="mb-6 text-gray-700" id="deleteConfirmText">Are you sure you want to delete this admin?</p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2">
                        <button id="cancelDeleteBtn" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition w-full sm:w-auto">Cancel</button>
                        <button id="confirmDeleteBtn" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition w-full sm:w-auto">Delete</button>
                    </div>
                </div>
            </div>

            <script>
                // Edit button handler
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.onclick = function() {
                        // Always get latest data from card
                        const card = document.getElementById('admin-card-' + this.dataset.id);
                        document.getElementById('editId').value = this.dataset.id;
                        document.getElementById('editName').value = card.querySelector('div.font-semibold').textContent.trim();
                        document.getElementById('editEmail').value = card.querySelector('div.text-gray-600').textContent.trim();
                        document.getElementById('editError').classList.add('hidden');
                        document.getElementById('editNameError').classList.add('hidden');
                        document.getElementById('editEmailError').classList.add('hidden');
                        document.getElementById('editModal').classList.remove('hidden');
                    };
                });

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
                    // Hide previous errors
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
                    fetch(`{{ url('manage-admins') }}/${id}`, {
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
                                    let card = document.getElementById('admin-card-' + id);
                                    card.querySelector('div.font-semibold').textContent = name;
                                    card.querySelector('div.text-gray-600').textContent = email;
                                    card.querySelector('.admin-updated-at').textContent = (new Date()).toISOString().slice(0, 16).replace('T', ' ');
                                    document.getElementById('editModal').classList.add('hidden');
                                    showSuccessPopup('Admin updated successfully!');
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

                // Add Admin Modal handlers
                document.getElementById('addAdminBtn').onclick = function() {
                    document.getElementById('addAdminModal').classList.remove('hidden');
                    document.getElementById('addAdminName').value = '';
                    document.getElementById('addAdminEmail').value = '';
                    document.getElementById('addAdminPassword').value = '';
                    document.getElementById('addAdminPasswordConfirmation').value = '';
                    document.getElementById('addAdminNameError').classList.add('hidden');
                    document.getElementById('addAdminEmailError').classList.add('hidden');
                    document.getElementById('addAdminPasswordError').classList.add('hidden');
                    document.getElementById('addAdminPasswordConfirmationError').classList.add('hidden');
                    document.getElementById('addAdminGeneralError').classList.add('hidden');
                };
                document.getElementById('closeAddAdminModal').onclick = function() {
                    document.getElementById('addAdminModal').classList.add('hidden');
                };

                document.getElementById('addAdminForm').onsubmit = function(e) {
                    e.preventDefault();
                    // Hide previous errors
                    document.getElementById('addAdminNameError').classList.add('hidden');
                    document.getElementById('addAdminEmailError').classList.add('hidden');
                    document.getElementById('addAdminPasswordError').classList.add('hidden');
                    document.getElementById('addAdminPasswordConfirmationError').classList.add('hidden');
                    document.getElementById('addAdminGeneralError').classList.add('hidden');
                    // Get values
                    let name = document.getElementById('addAdminName').value;
                    let email = document.getElementById('addAdminEmail').value;
                    let password = document.getElementById('addAdminPassword').value;
                    let password_confirmation = document.getElementById('addAdminPasswordConfirmation').value;
                    fetch(`{{ route('manage-admins.store') }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                name,
                                email,
                                password,
                                password_confirmation
                            })
                        })
                        .then(async res => {
                            if (res.ok) {
                                let data = await res.json();
                                if (data.success) {
                                    document.getElementById('addAdminModal').classList.add('hidden');
                                    // Dynamically add new admin card
                                    const admin = data.admin;
                                    const container = document.getElementById('adminCardsContainer');
                                    const div = document.createElement('div');
                                    div.id = 'admin-card-' + admin._id;
                                    div.className = 'bg-white rounded-xl shadow-lg p-6 flex flex-col gap-2';
                                    div.innerHTML = `
                                        <div class="font-semibold text-lg text-gray-800 break-all">${admin.name}</div>
                                        <div class="text-gray-600 break-all">${admin.email}</div>
                                        <div class="text-xs text-gray-500">Created: ${admin.created_at ? admin.created_at.substring(0, 16).replace('T', ' ') : '-'}</div>
                                        <div class="text-xs text-gray-500">Updated: <span class="admin-updated-at">${admin.updated_at ? admin.updated_at.substring(0, 16).replace('T', ' ') : '-'}</span></div>
                                        <div class="flex gap-2 mt-2">
                                            <button class="edit-btn px-3 py-1 bg-[#FF0000] text-white rounded hover:bg-[#E60000] transition w-full"
                                                data-id="${admin._id}"
                                                data-name="${admin.name}"
                                                data-email="${admin.email}">
                                                Edit
                                            </button>
                                            <button class="delete-btn px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition w-full"
                                                data-id="${admin._id}">
                                                Delete
                                            </button>
                                        </div>
                                    `;
                                    container.prepend(div);

                                    // Re-bind edit and delete events for new card
                                    div.querySelector('.edit-btn').onclick = function() {
                                        const card = document.getElementById('admin-card-' + admin._id);
                                        document.getElementById('editId').value = admin._id;
                                        document.getElementById('editName').value = card.querySelector('div.font-semibold').textContent.trim();
                                        document.getElementById('editEmail').value = card.querySelector('div.text-gray-600').textContent.trim();
                                        document.getElementById('editError').classList.add('hidden');
                                        document.getElementById('editNameError').classList.add('hidden');
                                        document.getElementById('editEmailError').classList.add('hidden');
                                        document.getElementById('editModal').classList.remove('hidden');
                                    };
                                    div.querySelector('.delete-btn').onclick = function() {
                                        deleteAdminId = admin._id;
                                        document.getElementById('deleteConfirmModal').classList.remove('hidden');
                                    };

                                    showSuccessPopup('Admin added successfully!');
                                } else {
                                    document.getElementById('addAdminGeneralError').textContent = 'Add failed.';
                                    document.getElementById('addAdminGeneralError').classList.remove('hidden');
                                }
                            } else if (res.status === 422) {
                                let errorData = await res.json();
                                let errors = errorData.errors || {};
                                if (errors.name) {
                                    document.getElementById('addAdminNameError').textContent = errors.name.join(' ');
                                    document.getElementById('addAdminNameError').classList.remove('hidden');
                                }
                                if (errors.email) {
                                    document.getElementById('addAdminEmailError').textContent = errors.email.join(' ');
                                    document.getElementById('addAdminEmailError').classList.remove('hidden');
                                }
                                if (errors.password) {
                                    document.getElementById('addAdminPasswordError').textContent = errors.password.join(' ');
                                    document.getElementById('addAdminPasswordError').classList.remove('hidden');
                                }
                                if (errors.password_confirmation) {
                                    document.getElementById('addAdminPasswordConfirmationError').textContent = errors.password_confirmation.join(' ');
                                    document.getElementById('addAdminPasswordConfirmationError').classList.remove('hidden');
                                }
                                let otherErrors = Object.keys(errors).filter(k => !['name', 'email', 'password', 'password_confirmation'].includes(k));
                                if (otherErrors.length) {
                                    document.getElementById('addAdminGeneralError').textContent = otherErrors.map(k => errors[k].join(' ')).join(' ');
                                    document.getElementById('addAdminGeneralError').classList.remove('hidden');
                                }
                            } else {
                                document.getElementById('addAdminGeneralError').textContent = 'Add failed.';
                                document.getElementById('addAdminGeneralError').classList.remove('hidden');
                            }
                        })
                        .catch(err => {
                            document.getElementById('addAdminGeneralError').textContent = 'Add failed.';
                            document.getElementById('addAdminGeneralError').classList.remove('hidden');
                        });
                };

                // Delete button handler
                let deleteAdminId = null;
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.onclick = function() {
                        deleteAdminId = this.dataset.id;
                        document.getElementById('deleteConfirmModal').classList.remove('hidden');
                    };
                });

                document.getElementById('closeDeleteConfirmModal').onclick = function() {
                    document.getElementById('deleteConfirmModal').classList.add('hidden');
                    deleteAdminId = null;
                };
                document.getElementById('cancelDeleteBtn').onclick = function() {
                    document.getElementById('deleteConfirmModal').classList.add('hidden');
                    deleteAdminId = null;
                };

                document.getElementById('confirmDeleteBtn').onclick = function() {
                    if (!deleteAdminId) return;
                    fetch(`{{ url('manage-admins') }}/${deleteAdminId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById('admin-card-' + deleteAdminId).remove();
                                document.getElementById('deleteConfirmModal').classList.add('hidden');
                                showSuccessPopup('Admin deleted successfully!');
                            } else {
                                document.getElementById('deleteConfirmModal').classList.add('hidden');
                                alert('Delete failed.');
                            }
                            deleteAdminId = null;
                        })
                        .catch(err => {
                            document.getElementById('deleteConfirmModal').classList.add('hidden');
                            alert('Delete failed.');
                            deleteAdminId = null;
                        });
                };

                // Clear search button handler
                document.getElementById('clearSearchX').onclick = function() {
                    document.getElementById('searchInput').value = '';
                    window.location.href = '{{ route("manage-admins") }}';
                };
            </script>
        </main>
    </div>
</x-app-layout>