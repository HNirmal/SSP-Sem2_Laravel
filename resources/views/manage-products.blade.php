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

<x-app-layout>
    <x-slot name="title">
        {{ __('Eye-Tec Computers | Manage Products') }}
    </x-slot>
    <div class="flex">
        @include('navigation-menu')
        <main class="flex-1 ml-64 min-h-screen bg-gray-50">
            <div class="px-6 sm:px-6 lg:px-8 max-w-7xl mx-auto py-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Manage Products') }}
                    </h2>
                    <button id="addProductBtn" class="px-4 py-2 bg-[#FF0000] text-white rounded-lg hover:bg-[#E60000] transition text-sm">
                        Add Product
                    </button>
                </div>
                <form method="GET" action="{{ route('manage-products') }}" class="mb-6 flex flex-wrap gap-2 items-center w-full" id="productSearchForm">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by product name"
                        class="flex-1 min-w-[180px] px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#FF0000] transition"
                        autocomplete="off"
                        id="productSearchInput" />
                    <select name="category" class="flex-1 min-w-[140px] px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#FF0000] transition" id="productCategorySelect">
                        <option value="">All Categories</option>
                        @foreach(array_unique($products->pluck('product_category')->toArray()) as $cat)
                        <option value="{{ $cat }}" @if(request('category')==$cat) selected @endif>{{ $cat }}</option>
                        @endforeach
                    </select>
                    <select name="brand" class="flex-1 min-w-[140px] px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#FF0000] transition" id="productBrandSelect">
                        <option value="">All Brands</option>
                        @foreach(array_unique($products->pluck('brand_name')->toArray()) as $brand)
                        <option value="{{ $brand }}" @if(request('brand')==$brand) selected @endif>{{ $brand }}</option>
                        @endforeach
                    </select>
                    <select name="discounted" class="flex-1 min-w-[120px] px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#FF0000] transition" id="productDiscountSelect">
                        <option value="">All Discounts</option>
                        <option value="1" @if(request('discounted')==='1' ) selected @endif>Discounted Only</option>
                        <option value="0" @if(request('discounted')==='0' ) selected @endif>No Discount</option>
                    </select>
                    @php
                    $filtersActive = request()->has('search') || request()->has('category') || request()->has('brand') || request()->has('discounted');
                    @endphp
                    <button type="button"
                        id="clearProductFiltersBtn"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm flex-1 min-w-[100px] {{ $filtersActive ? '' : 'opacity-50 cursor-not-allowed' }}"
                        {{ $filtersActive ? '' : 'disabled' }}>
                        Clear
                    </button>
                </form>
                <!-- Products as Cards -->
                <div id="productCardsContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products ?? [] as $product)
                    <div id="product-card-{{ $product->_id }}" class="bg-white rounded-xl shadow-lg p-6 flex flex-col gap-2">
                        <div class="flex items-center gap-4 mb-2">
                            @if(!empty($product->image))
                            <img src="{{ asset($product->image) }}" alt="Product Image" class="w-16 h-16 rounded-lg border border-gray-300 shadow-sm" />
                            @else
                            <span class="text-gray-400">No Image</span>
                            @endif
                            <div>
                                <div class="font-bold text-lg break-all">{{ $product->product_name }}</div>
                                <div class="text-blue-700 font-semibold">LKR {{ number_format($product->price, 2) }}</div>
                                <div class="text-gray-600">{{ $product->brand_name }}</div>
                                <div class="text-xs text-gray-500">{{ $product->product_category }}</div>
                                <form method="POST" action="{{ route('manage-products.stock', $product->_id) }}" class="mt-2">
                                    @csrf
                                    <select name="stock_status" class="border rounded px-2 py-1 text-xs" onchange="this.form.submit()" style="color: {{ $product->stock_status == 'in_stock' ? '#16a34a' : '#dc2626' }}; font-weight: bold;">
                                        <option value="in_stock" style="color: #16a34a; font-weight: bold;" {{ $product->stock_status == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                        <option value="out_of_stock" style="color: #dc2626; font-weight: bold;" {{ $product->stock_status == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                        <div class="flex gap-2 mb-2">
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded font-semibold">{{ $product->discount }}% Off</span>
                        </div>
                        <div class="text-gray-700 text-sm mb-1"><strong>Description:</strong> {{ $product->description }}</div>
                        <div class="text-gray-700 text-sm mb-1"><strong>Specification:</strong> {{ $product->specification }}</div>
                        <div class="flex flex-col gap-2 mt-2">
                            <button class="edit-product-btn px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition w-full"
                                data-id="{{ $product->_id }}"
                                data-product='@json($product)'>
                                Edit
                            </button>
                            <button class="delete-product-btn px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition w-full"
                                data-id="{{ $product->_id }}">
                                Delete
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center text-gray-500 py-8">No products found.</div>
                    @endforelse
                </div>
            </div>

            <!-- Add Product Modal -->
            <div id="addProductModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-4 sm:p-8 w-full max-w-2xl relative mx-2 overflow-y-auto max-h-[90vh]">
                    <button id="closeAddProductModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-xl font-semibold mb-4">Add Product</h3>
                    <form id="addProductForm" class="flex flex-col gap-4" autocomplete="off" enctype="multipart/form-data">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <input name="product_name" id="addProductName" placeholder="Product Name (e.g. iPhone 15)" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="price" id="addProductPrice" type="number" step="0.01" placeholder="Price (e.g. 999.99)" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="brand_name" id="addBrandName" placeholder="Brand Name (e.g. Apple)" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="product_category" id="addProductCategory" placeholder="Category (e.g. Smartphones)" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="discount" id="addDiscount" type="number" step="0.01" placeholder="Discount (e.g. 10.5)" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <textarea name="description" id="addDescription" placeholder="Description (e.g. Latest Apple smartphone)" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full"></textarea>
                            <textarea name="specification" id="addSpecification" placeholder="Specification (e.g. 128GB, 6GB RAM)" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full"></textarea>
                            <select name="stock_status" id="addStockStatus" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full">
                                <option value="in_stock" selected>In Stock</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                        <!-- Move image upload field here -->
                        <div class="mt-4 flex flex-col gap-2">
                            <label class="font-medium text-sm mb-1">Product Image (any image type allowed)</label>
                            <input type="file" name="image" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4">
                            <button type="submit" class="px-4 py-2 bg-[#FF0000] text-white rounded-lg hover:bg-[#E60000] transition w-full sm:w-auto">Add Product</button>
                        </div>
                        <div id="addProductGeneralError" class="text-red-500 text-xs sm:text-sm mt-2 hidden"></div>
                    </form>
                </div>
            </div>

            <!-- Edit Product Modal -->
            <div id="editProductModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-4 sm:p-8 w-full max-w-2xl relative mx-2 overflow-y-auto max-h-[90vh]">
                    <button id="closeEditProductModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-xl font-semibold mb-4">Edit Product</h3>
                    <form id="editProductForm" class="flex flex-col gap-4" autocomplete="off" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" id="editProductId" />
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <input name="product_name" id="editProductName" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="price" id="editProductPrice" type="number" step="0.01" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="brand_name" id="editBrandName" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="product_category" id="editProductCategory" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <input name="discount" id="editDiscount" type="number" step="0.01" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <textarea name="description" id="editDescription" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full"></textarea>
                            <textarea name="specification" id="editSpecification" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full"></textarea>
                            <select name="stock_status" id="editStockStatus" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full">
                                <option value="in_stock">In Stock</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                        <div class="mt-4 flex flex-col gap-2">
                            <label class="font-medium text-sm mb-1">Product Image</label>
                            <input type="file" name="image" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            <img id="editProductImagePreview" src="" alt="Current Image" class="w-16 h-16 mt-2 rounded border hidden" />
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4">
                            <button type="submit" class="px-4 py-2 bg-[#FF0000] text-white rounded-lg hover:bg-[#E60000] transition w-full sm:w-auto">Save Changes</button>
                        </div>
                        <div id="editProductGeneralError" class="text-red-500 text-xs sm:text-sm mt-2 hidden"></div>
                    </form>
                </div>
            </div>

            <!-- Success Popup Modal -->
            <div id="productSuccessPopup" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm relative mx-2 flex flex-col items-center border-2 border-[#FF0000]">
                    <button id="closeProductSuccessPopup" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-lg font-semibold mb-4 text-green-600">Success</h3>
                    <span id="productSuccessPopupMsg" class="text-gray-700 text-center"></span>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div id="deleteProductConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden px-4">
                <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-sm relative mx-2">
                    <button id="closeDeleteProductConfirmModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                    <h3 class="text-lg font-semibold mb-4 text-red-600">Delete Product</h3>
                    <p class="mb-6 text-gray-700" id="deleteProductConfirmText">Are you sure you want to delete this product?</p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2">
                        <button id="cancelDeleteProductBtn" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition w-full sm:w-auto">Cancel</button>
                        <button id="confirmDeleteProductBtn" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition w-full sm:w-auto">Delete</button>
                    </div>
                </div>
            </div>

            <script>
                // Utility for showing success popup
                function showProductSuccessPopup(message) {
                    document.getElementById('productSuccessPopupMsg').textContent = message;
                    document.getElementById('productSuccessPopup').classList.remove('hidden');
                }
                document.getElementById('closeProductSuccessPopup').onclick = function() {
                    document.getElementById('productSuccessPopup').classList.add('hidden');
                };

                // Add Product Modal handlers
                document.getElementById('addProductBtn').onclick = function() {
                    document.getElementById('addProductModal').classList.remove('hidden');
                    document.getElementById('addProductForm').reset();
                    document.getElementById('addModelsContainer').innerHTML = '';
                    document.getElementById('addProductGeneralError').classList.add('hidden');
                    window.addModelModalIndex = 0;
                };
                document.getElementById('closeAddProductModal').onclick = function() {
                    document.getElementById('addProductModal').classList.add('hidden');
                };

                // Edit Product Modal logic
                document.querySelectorAll('.edit-product-btn').forEach(btn => {
                    btn.onclick = function() {
                        let product;
                        try {
                            product = JSON.parse(this.getAttribute('data-product'));
                        } catch (e) {
                            product = {};
                        }
                        document.getElementById('editProductModal').classList.remove('hidden');
                        document.getElementById('editProductForm').reset();
                        document.getElementById('editProductId').value = product._id || product.id || '';
                        document.getElementById('editProductName').value = product.product_name || '';
                        document.getElementById('editBrandName').value = product.brand_name || '';
                        document.getElementById('editProductCategory').value = product.product_category || '';
                        document.getElementById('editDiscount').value = product.discount || '';
                        document.getElementById('editDescription').value = product.description || '';
                        document.getElementById('editSpecification').value = product.specification || '';
                        let imgPreview = document.getElementById('editProductImagePreview');
                        if (product.image) {
                            imgPreview.src = "{{ asset('') }}" + product.image;
                            imgPreview.style.display = 'block';
                        } else {
                            imgPreview.style.display = 'none';
                        }
                        let models = Array.isArray(product.models) ? product.models : [];
                        let container = document.getElementById('editModelsContainer');
                        container.innerHTML = '';
                        window.editModelModalIndex = 0;
                        models.forEach((model, idx) => {
                            addModelToModal('editModelsContainer', model, idx);
                            window.editModelModalIndex = idx + 1;
                        });
                        document.getElementById('editProductGeneralError').classList.add('hidden');
                    };
                });
                document.getElementById('closeEditProductModal').onclick = function() {
                    document.getElementById('editProductModal').classList.add('hidden');
                };

                // Add/Edit Model logic for modals
                function addModelToModal(containerId, model = null, idx = null) {
                    if (containerId !== 'addModelsContainer' && containerId !== 'editModelsContainer') return;
                    let index = idx !== null ? idx : (window.addModelModalIndex || 0);
                    let container = document.getElementById(containerId);
                    let div = document.createElement('div');
                    div.className = "border rounded-xl p-4 bg-gray-50 shadow flex flex-col gap-3 relative mb-3"; // <-- add mb-5 here
                    div.innerHTML = `
                        <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 hover:text-red-700 transition" title="Remove Model">
                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 18L18 6M6 6l12 12'/></svg>
                        </button>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="font-medium text-sm mb-1">Model Name</label>
                                <input name="models[${index}][model_name]" value="${model ? model.model_name : ''}" placeholder="Model Name (e.g. Pro Max)" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            </div>
                            <div>
                                <label class="font-medium text-sm mb-1">Price</label>
                                <input name="models[${index}][price]" type="number" step="0.01" value="${model ? model.price : ''}" placeholder="Price (e.g. 999.99)" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            </div>
                            <div>
                                <label class="font-medium text-sm mb-1">Stock</label>
                                <input name="models[${index}][stock]" type="number" value="${model ? model.stock : ''}" placeholder="Stock (e.g. 50)" required class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            </div>
                            <div>
                                <label class="font-medium text-sm mb-1">Colors</label>
                                <input name="models[${index}][colors]" value="${model ? model.colors : ''}" placeholder="Colors (e.g. Black, Silver)" class="border p-2 rounded-lg focus:outline-none focus:border-[#FF0000] w-full" />
                            </div>
                        </div>
                    `;
                    container.appendChild(div);
                    window.addModelModalIndex = index + 1;
                }

                // Image preview logic
                function showPreview(input) {
                    const files = input.files;
                    if (files && files[0]) {
                        const img = input.parentElement.parentElement.querySelectorAll('img')[Array.from(input.parentElement.children).indexOf(input)];
                        img.style.display = 'block';
                        img.src = URL.createObjectURL(files[0]);
                    }
                }

                // Add Product AJAX submit
                document.getElementById('addProductForm').onsubmit = function(e) {
                    e.preventDefault();
                    let form = e.target;
                    let formData = new FormData(form);
                    document.getElementById('addProductGeneralError').classList.add('hidden');
                    fetch(`{{ route('manage-products.store') }}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                        .then(async res => {
                            if (res.ok) {
                                let data = await res.json().catch(() => ({}));
                                document.getElementById('addProductModal').classList.add('hidden');
                                showProductSuccessPopup('Product added successfully!');
                                setTimeout(() => window.location.reload(), 1200);
                            } else if (res.status === 422) {
                                let errorData = await res.json();
                                let errors = errorData.errors || {};
                                document.getElementById('addProductGeneralError').textContent = Object.values(errors).map(e => e.join(' ')).join(' ');
                                document.getElementById('addProductGeneralError').classList.remove('hidden');
                            } else {
                                document.getElementById('addProductGeneralError').textContent = 'Add failed.';
                                document.getElementById('addProductGeneralError').classList.remove('hidden');
                            }
                        })
                        .catch(() => {
                            document.getElementById('addProductGeneralError').textContent = 'Add failed.';
                            document.getElementById('addProductGeneralError').classList.remove('hidden');
                        });
                };

                // Edit Product AJAX submit
                document.getElementById('editProductForm').onsubmit = function(e) {
                    e.preventDefault();
                    let form = e.target;
                    let formData = new FormData(form);
                    formData.append('_method', 'PATCH');
                    document.getElementById('editProductGeneralError').classList.add('hidden');
                    let productId = document.getElementById('editProductId').value;
                    if (!productId) {
                        document.getElementById('editProductGeneralError').textContent = 'Product ID missing. Cannot update.';
                        document.getElementById('editProductGeneralError').classList.remove('hidden');
                        return;
                    }
                    fetch(`{{ url('manage-products') }}/${productId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                        .then(async res => {
                            if (res.ok) {
                                document.getElementById('editProductModal').classList.add('hidden');
                                showProductSuccessPopup('Product updated successfully!');
                                setTimeout(() => window.location.reload(), 1200);
                            } else if (res.status === 422) {
                                let errorData = await res.json();
                                let errors = errorData.errors || {};
                                document.getElementById('editProductGeneralError').textContent = Object.values(errors).map(e => e.join(' ')).join(' ');
                                document.getElementById('editProductGeneralError').classList.remove('hidden');
                            } else {
                                document.getElementById('editProductGeneralError').textContent = 'Update failed.';
                                document.getElementById('editProductGeneralError').classList.remove('hidden');
                            }
                        })
                        .catch(() => {
                            document.getElementById('editProductGeneralError').textContent = 'Update failed.';
                            document.getElementById('editProductGeneralError').classList.remove('hidden');
                        });
                };

                // Delete Product Modal logic
                let deleteProductId = null;
                document.querySelectorAll('.delete-product-btn').forEach(btn => {
                    btn.onclick = function() {
                        deleteProductId = this.dataset.id;
                        document.getElementById('deleteProductConfirmModal').classList.remove('hidden');
                    };
                });
                document.getElementById('closeDeleteProductConfirmModal').onclick = function() {
                    document.getElementById('deleteProductConfirmModal').classList.add('hidden');
                    deleteProductId = null;
                };
                document.getElementById('cancelDeleteProductBtn').onclick = function() {
                    document.getElementById('deleteProductConfirmModal').classList.add('hidden');
                    deleteProductId = null;
                };
                document.getElementById('confirmDeleteProductBtn').onclick = function() {
                    if (!deleteProductId) return;
                    fetch(`{{ url('manage-products') }}/${deleteProductId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(async res => {
                            if (res.ok) {
                                document.getElementById('product-card-' + deleteProductId).remove();
                                document.getElementById('deleteProductConfirmModal').classList.add('hidden');
                                showProductSuccessPopup('Product deleted successfully!');
                                setTimeout(() => window.location.reload(), 1200);
                            } else {
                                document.getElementById('deleteProductConfirmModal').classList.add('hidden');
                                alert('Delete failed.');
                            }
                            deleteProductId = null;
                        })
                        .catch(() => {
                            document.getElementById('deleteProductConfirmModal').classList.add('hidden');
                            alert('Delete failed.');
                            deleteProductId = null;
                        });
                };

                // Auto-submit search/filter form on change (except search bar)
                document.getElementById('productCategorySelect').onchange =
                    document.getElementById('productBrandSelect').onchange =
                    document.getElementById('productDiscountSelect').onchange = function() {
                        document.getElementById('productSearchForm').submit();
                    };

                // Submit search form only on Enter for search bar
                document.getElementById('productSearchInput').addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        document.getElementById('productSearchForm').submit();
                    }
                });

                // Clear button handler
                var clearBtn = document.getElementById('clearProductFiltersBtn');
                if (clearBtn) {
                    clearBtn.onclick = function() {
                        if (clearBtn.disabled) return;
                        window.location.href = '{{ route("manage-products") }}';
                    };
                }
            </script>
        </main>
    </div>
</x-app-layout>