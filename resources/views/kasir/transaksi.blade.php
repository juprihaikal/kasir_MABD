@extends('layouts.app')

@section('title', 'Transaksi - Kasir Take One')
@section('page-title', 'Kasir / POS')

@push('styles')
<style>
    .pos-container {
        display: flex;
        gap: 20px;
        height: calc(100vh - 140px); /* Adjust based on navbar and padding */
    }
    
    .product-list-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    
    .cart-area {
        width: 380px;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    
    .category-filter {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    
    .category-filter::-webkit-scrollbar { height: 4px; }
    
    .btn-category {
        border-radius: 20px;
        white-space: nowrap;
        background: #fff;
        border: 1px solid #dee2e6;
        color: #495057;
    }
    
    .btn-category.active {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }
    
    .products-grid {
        flex: 1;
        overflow-y: auto;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
        align-content: start;
        padding-right: 5px;
    }
    
    .product-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid #e9ecef;
        display: flex;
        flex-direction: column;
        aspect-ratio: 1 / 1;
    }
    
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: var(--primary-light);
    }
    
    .product-img {
        height: 50%;
        width: 100%;
        object-fit: cover;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
    }
    
    .product-info {
        padding: 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .product-title {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 5px;
        line-height: 1.3;
    }
    
    .product-category {
        font-size: 0.75rem;
        color: #6c757d;
        margin-bottom: auto;
    }
    
    .product-price {
        font-weight: 700;
        color: #198754;
        margin-top: 8px;
        font-size: 1rem;
    }
    
    /* Cart Styles */
    .cart-header {
        padding: 15px 20px;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 10px;
    }
    
    .cart-item {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 10px;
        position: relative;
    }
    
    .cart-item-title {
        font-weight: 600;
        font-size: 0.9rem;
        padding-right: 25px;
    }
    
    .cart-item-details {
        font-size: 0.75rem;
        color: #6c757d;
        margin-bottom: 8px;
    }
    
    .cart-item-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .qty-control {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 6px;
        border: 1px solid #dee2e6;
        overflow: hidden;
    }
    
    .qty-btn {
        background: none;
        border: none;
        padding: 2px 10px;
        color: var(--primary);
        font-weight: bold;
    }
    
    .qty-input {
        width: 30px;
        text-align: center;
        border: none;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 2px 0;
    }
    
    .qty-input:focus { outline: none; }
    
    .cart-item-price {
        font-weight: 600;
        color: #212529;
    }
    
    .btn-remove-item {
        position: absolute;
        top: 10px;
        right: 10px;
        background: none;
        border: none;
        color: #dc3545;
        font-size: 1.1rem;
        padding: 0;
    }
    
    .cart-summary {
        padding: 15px 20px;
        border-top: 1px solid #e9ecef;
        background: #fff;
        border-radius: 0 0 12px 12px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .summary-total {
        display: flex;
        justify-content: space-between;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 2px dashed #e9ecef;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary);
    }
    
    .payment-methods {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        margin-bottom: 15px;
    }
    
    .payment-btn {
        flex: 1;
        padding: 10px;
        border: 1px solid #dee2e6;
        background: #fff;
        border-radius: 8px;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .payment-btn.active {
        background: var(--primary-light);
        border-color: var(--primary);
        color: var(--primary);
    }
    
    .btn-checkout {
        width: 100%;
        padding: 12px;
        font-weight: 600;
        font-size: 1rem;
    }

    /* Modal Styling */
    .option-card {
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px;
        cursor: pointer;
        transition: all 0.2s;
        background: #fff;
    }
    
    .option-card:hover {
        background: #f9fafb;
    }
    
    .option-input:checked + .option-card {
        border-color: #059669;
        background: #e6f4ea;
    }

    @media (max-width: 991px) {
        .pos-container {
            flex-direction: column;
            height: auto;
        }
        .cart-area {
            width: 100%;
            height: 600px;
            margin-top: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="pos-container">
    <!-- Products Area -->
    <div class="product-list-area">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="input-group w-50">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" id="searchInput" placeholder="Cari produk...">
            </div>
        </div>
        
        <div class="category-filter" id="categoryFilter">
            @foreach($kategori as $index => $k)
                <button class="btn btn-category {{ $index === 0 ? 'active' : '' }}" data-id="{{ $k->id }}">{{ $k->nama_kategori }}</button>
            @endforeach
        </div>
        
        <div class="products-grid" id="productsGrid">
            @foreach($produk as $p)
                <div class="product-card" data-id="{{ $p->id }}" data-category="{{ $p->kategori_id }}" data-name="{{ strtolower($p->nama_produk) }}" onclick="openProductModal({{ $p->id }})">
                    @if($p->foto)
                        <img src="{{ asset('storage/' . $p->foto) }}" class="product-img" alt="{{ $p->nama_produk }}">
                    @else
                        <div class="product-img"><i class="bi bi-image fs-1"></i></div>
                    @endif
                    <div class="product-info">
                        <div class="product-title">{{ $p->nama_produk }}</div>
                        <div class="product-category">{{ $p->kategori->nama_kategori }}</div>
                        <div class="product-price" data-price="{{ $p->harga_dasar }}">Rp {{ number_format($p->harga_dasar, 0, ',', '.') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- Cart Area -->
    <div class="cart-area">
        <div class="cart-header">
            <h6 class="m-0 fw-bold"><i class="bi bi-cart3 me-2"></i>Keranjang Pesanan</h6>
            <button class="btn btn-sm btn-outline-danger py-0" onclick="clearCart()">
                <i class="bi bi-trash"></i> Bersihkan
            </button>
        </div>
        
        <div class="cart-items" id="cartItems">
            <!-- Items will be populated here via JS -->
            <div class="text-center text-muted mt-5 empty-cart-msg">
                <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                <p>Keranjang masih kosong</p>
            </div>
        </div>
        
        <div class="cart-summary">
            <div class="summary-row">
                <span>Subtotal (<span id="totalItems">0</span> item)</span>
                <span id="subtotalDisplay" class="fw-semibold">Rp 0</span>
            </div>
            
            <div class="summary-total">
                <span>Grand Total</span>
                <span id="grandTotalDisplay">Rp 0</span>
            </div>
            
            <div class="payment-methods">
                <div class="payment-btn active" onclick="selectPayment('cash')" id="btnCash">
                    <i class="bi bi-cash me-1"></i> Cash
                </div>
                <div class="payment-btn" onclick="selectPayment('qris')" id="btnQris">
                    <i class="bi bi-qr-code-scan me-1"></i> QRIS
                </div>
            </div>
            
            <div id="cashInputArea" class="mb-3">
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control form-control-lg fw-bold" id="inputNominal" placeholder="Nominal Bayar" min="0">
                </div>
                <div class="d-flex justify-content-between mt-2 text-danger fw-semibold" id="kembalianArea" style="display: none !important;">
                    <span>Kembalian:</span>
                    <span id="kembalianDisplay">Rp 0</span>
                </div>
            </div>
            
            <button class="btn btn-primary btn-checkout" id="btnCheckout" onclick="processCheckout()" disabled>
                Proses Pembayaran
            </button>
        </div>
    </div>
</div>

<!-- Product Options Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold fs-4 text-dark" id="modalProductName">Nama Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <input type="hidden" id="modalProductId">
                <input type="hidden" id="modalBasePrice">
                
                <h6 class="fw-bold mb-2 text-dark">Pilih Ukuran <span class="text-danger">*</span></h6>
                <div class="row g-2 mb-4" id="modalSizesContainer">
                    <!-- Populated by JS -->
                </div>
                
                <h6 class="fw-bold mb-2 text-dark">Pilih Topping <span class="fw-normal text-muted">(Opsional)</span></h6>
                <div class="row g-2 mb-4" id="modalToppingsContainer">
                    @foreach($topping as $t)
                    <div class="col-6">
                        <label class="w-100 mb-0">
                            <input type="checkbox" class="d-none option-input topping-checkbox" value="{{ $t->id }}" data-name="{{ $t->nama_topping }}" data-price="{{ $t->harga_tambahan }}">
                            <div class="option-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span style="font-size:0.9rem; font-weight:500;" class="text-dark">{{ $t->nama_topping }}</span>
                                    <span class="text-success fw-bold" style="font-size:0.85rem">+Rp {{ number_format($t->harga_tambahan, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
                
                <div class="d-flex justify-content-between align-items-center mt-3 p-3 rounded" style="background-color: #f8f9fa;">
                    <span class="fw-bold fs-5 text-dark">Total Harga</span>
                    <span class="fw-bold fs-4" style="color: #2563eb;" id="modalTotalPriceDisplay">Rp 0</span>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 px-3">
                <button type="button" class="btn text-white w-100 py-3 fw-bold" style="background-color: #10b981; border-radius: 10px; font-size: 1.05rem; border: none;" onclick="addToCart()">
                    Tambahkan ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <div class="d-inline-flex justify-content-center align-items-center bg-success text-white rounded-circle" style="width:60px;height:60px;">
                        <i class="bi bi-check-lg fs-1"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-success mb-1">Transaksi Berhasil</h5>
                <p class="text-muted small mb-4" id="receiptTrxNo">TRX-XXXX</p>
                
                <a href="#" id="btnCetakStruk" target="_blank" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-printer me-2"></i>Cetak Struk
                </a>
                <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal" onclick="resetPOS()">
                    Tutup & Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Data Preparation
    const productsData = {
        @foreach($produk as $p)
        {{ $p->id }}: {
            id: {{ $p->id }},
            name: "{{ $p->nama_produk }}",
            price: {{ $p->harga_dasar }},
            category_name: "{{ strtolower($p->kategori->nama_kategori) }}",
            sizes: [
                @foreach($p->ukuran as $u)
                {
                    id: {{ $u->id }},
                    name: "{{ $u->nama_ukuran }}",
                    price: {{ $u->tambahan_harga }}
                },
                @endforeach
            ]
        },
        @endforeach
    };

    let cart = [];
    let paymentMethod = 'cash';
    let grandTotal = 0;

    // Filter Logic
    document.querySelectorAll('.btn-category').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.btn-category').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterProducts();
        });
    });

    document.getElementById('searchInput').addEventListener('input', filterProducts);

    function filterProducts() {
        const activeBtn = document.querySelector('.btn-category.active');
        if (!activeBtn) return;
        const catId = activeBtn.dataset.id;
        const search = document.getElementById('searchInput').value.toLowerCase();
        
        document.querySelectorAll('.product-card').forEach(card => {
            const isCatMatch = card.dataset.category === catId;
            const isSearchMatch = card.dataset.name.includes(search);
            
            if (isCatMatch && isSearchMatch) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Initialize filter on load
    document.addEventListener('DOMContentLoaded', filterProducts);

    // Modal Logic
    const productModal = new bootstrap.Modal(document.getElementById('productModal'));
    let currentModalPrice = 0;
    
    function openProductModal(id) {
        const product = productsData[id];
        
        // Kategori Dimsum langsung ditambahkan ke keranjang tanpa modal opsi
        if (product.category_name.includes('dimsum')) {
            if (product.sizes.length > 0) {
                addToCartDirectly(product, product.sizes[0], []);
            } else {
                Swal.fire('Error', 'Produk ini tidak memiliki ukuran default.', 'error');
            }
            return;
        }
        
        document.getElementById('modalProductId').value = product.id;
        document.getElementById('modalProductName').textContent = product.name;
        document.getElementById('modalBasePrice').value = product.price;
        
        // Populate sizes
        const sizeContainer = document.getElementById('modalSizesContainer');
        sizeContainer.innerHTML = '';
        
        product.sizes.forEach((size, index) => {
            let displayName = size.name;
            if (displayName.toLowerCase() === 'none') {
                displayName = 'Kecil';
            } else {
                displayName = displayName.charAt(0).toUpperCase() + displayName.slice(1);
            }

            const html = `
                <div class="col-6">
                    <label class="w-100 mb-0">
                        <input type="radio" name="modal_size" class="d-none option-input size-radio" 
                               value="${size.id}" data-name="${displayName}" data-price="${size.price}" 
                               onchange="calculateModalPrice()" ${index === 0 ? 'checked' : ''}>
                        <div class="option-card text-center">
                            <div class="fw-bold" style="font-size:0.95rem; color:#212529;">${displayName}</div>
                            <div class="text-success fw-semibold small mt-1">${size.price > 0 ? '+Rp ' + size.price.toLocaleString('id-ID') : '+Rp 0'}</div>
                        </div>
                    </label>
                </div>
            `;
            sizeContainer.innerHTML += html;
        });
        
        // Reset toppings
        document.querySelectorAll('.topping-checkbox').forEach(cb => {
            cb.checked = false;
        });
        
        calculateModalPrice();
        productModal.show();
    }
    
    // Add event listeners to topping checkboxes for live price update
    document.querySelectorAll('.topping-checkbox').forEach(cb => {
        cb.addEventListener('change', calculateModalPrice);
    });
    
    function calculateModalPrice() {
        let total = parseFloat(document.getElementById('modalBasePrice').value);
        
        // Add size price
        const selectedSize = document.querySelector('.size-radio:checked');
        if (selectedSize) {
            total += parseFloat(selectedSize.dataset.price);
        }
        
        // Add toppings price
        document.querySelectorAll('.topping-checkbox:checked').forEach(cb => {
            total += parseFloat(cb.dataset.price);
        });
        
        currentModalPrice = total;
        document.getElementById('modalTotalPriceDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Cart Logic
    function addToCart() {
        const productId = document.getElementById('modalProductId').value;
        const product = productsData[productId];
        
        const selectedSize = document.querySelector('.size-radio:checked');
        if (!selectedSize) {
            Swal.fire('Peringatan', 'Silakan pilih ukuran terlebih dahulu.', 'warning');
            return;
        }
        
        let toppings = [];
        document.querySelectorAll('.topping-checkbox:checked').forEach(cb => {
            toppings.push({
                id: cb.value,
                name: cb.dataset.name,
                price: parseFloat(cb.dataset.price)
            });
        });
        
        const sizeName = selectedSize.dataset.name;

        // Check if identical item already in cart
        let existingItemIndex = -1;
        const toppingsIdsStr = toppings.map(t => t.id).sort().join(',');
        
        for (let i = 0; i < cart.length; i++) {
            const cItemToppingIdsStr = cart[i].toppings.map(t => t.id).sort().join(',');
            if (cart[i].product_id == productId && 
                cart[i].size.id == selectedSize.value && 
                toppingsIdsStr === cItemToppingIdsStr) {
                existingItemIndex = i;
                break;
            }
        }
        
        if (existingItemIndex !== -1) {
            cart[existingItemIndex].qty += 1;
        } else {
            cart.push({
                cart_id: Date.now().toString(),
                product_id: product.id,
                name: product.name,
                base_price: product.price,
                size: {
                    id: selectedSize.value,
                    name: sizeName,
                    price: parseFloat(selectedSize.dataset.price)
                },
                toppings: toppings,
                unit_price: currentModalPrice,
                qty: 1
            });
        }
        
        productModal.hide();
        renderCart();
    }
    
    function addToCartDirectly(product, size, toppings) {
        let existingItemIndex = -1;
        const toppingsIdsStr = toppings.map(t => t.id).sort().join(',');
        
        for (let i = 0; i < cart.length; i++) {
            const cItemToppingIdsStr = cart[i].toppings.map(t => t.id).sort().join(',');
            if (cart[i].product_id == product.id && 
                cart[i].size.id == size.id && 
                toppingsIdsStr === cItemToppingIdsStr) {
                existingItemIndex = i;
                break;
            }
        }
        
        const unit_price = product.price + parseFloat(size.price) + toppings.reduce((sum, t) => sum + parseFloat(t.price), 0);
        
        if (existingItemIndex !== -1) {
            cart[existingItemIndex].qty += 1;
        } else {
            cart.push({
                cart_id: Date.now().toString(),
                product_id: product.id,
                name: product.name,
                base_price: product.price,
                size: {
                    id: size.id,
                    name: size.name,
                    price: parseFloat(size.price)
                },
                toppings: toppings,
                unit_price: unit_price,
                qty: 1
            });
        }
        
        renderCart();
    }
    
    function renderCart() {
        const container = document.getElementById('cartItems');
        
        if (cart.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted mt-5 empty-cart-msg">
                    <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                    <p>Keranjang masih kosong</p>
                </div>
            `;
            updateSummary();
            return;
        }
        
        let html = '';
        cart.forEach((item, index) => {
            let toppingsText = item.toppings.length > 0 
                ? '+ ' + item.toppings.map(t => t.name).join(', ') 
                : '';
                
            html += `
                <div class="cart-item">
                    <button class="btn-remove-item" onclick="removeFromCart(${index})"><i class="bi bi-x-circle-fill"></i></button>
                    <div class="cart-item-title">${item.name}</div>
                    <div class="cart-item-details">
                        Ukuran: ${item.size.name} <br>
                        ${toppingsText ? toppingsText : '<span class="text-transparent">.</span>'}
                    </div>
                    <div class="cart-item-actions">
                        <div class="cart-item-price">Rp ${(item.unit_price * item.qty).toLocaleString('id-ID')}</div>
                        <div class="qty-control">
                            <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                            <input type="text" class="qty-input" value="${item.qty}" readonly>
                            <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        updateSummary();
    }
    
    function updateQty(index, change) {
        if (cart[index].qty + change > 0) {
            cart[index].qty += change;
            renderCart();
        } else if (cart[index].qty + change === 0) {
            removeFromCart(index);
        }
    }
    
    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }
    
    function clearCart() {
        if (cart.length === 0) return;
        
        Swal.fire({
            title: 'Bersihkan Keranjang?',
            text: "Semua item akan dihapus.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Bersihkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                cart = [];
                renderCart();
            }
        });
    }
    
    function updateSummary() {
        let totalItems = 0;
        grandTotal = 0;
        
        cart.forEach(item => {
            totalItems += item.qty;
            grandTotal += (item.unit_price * item.qty);
        });
        
        document.getElementById('totalItems').textContent = totalItems;
        document.getElementById('subtotalDisplay').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        document.getElementById('grandTotalDisplay').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        
        const btnCheckout = document.getElementById('btnCheckout');
        if (cart.length > 0) {
            btnCheckout.disabled = false;
        } else {
            btnCheckout.disabled = true;
        }
        
        calculateKembalian();
    }

    // Payment Logic
    function selectPayment(method) {
        paymentMethod = method;
        document.getElementById('btnCash').classList.remove('active');
        document.getElementById('btnQris').classList.remove('active');
        
        if (method === 'cash') {
            document.getElementById('btnCash').classList.add('active');
            document.getElementById('cashInputArea').style.display = 'block';
            document.getElementById('inputNominal').required = true;
        } else {
            document.getElementById('btnQris').classList.add('active');
            document.getElementById('cashInputArea').style.display = 'none';
            document.getElementById('inputNominal').required = false;
        }
    }

    const inputNominal = document.getElementById('inputNominal');
    inputNominal.addEventListener('input', calculateKembalian);
    
    function calculateKembalian() {
        if (paymentMethod !== 'cash') return;
        
        const nominal = parseFloat(inputNominal.value) || 0;
        const kembalianArea = document.getElementById('kembalianArea');
        const kembalianDisplay = document.getElementById('kembalianDisplay');
        
        if (nominal >= grandTotal && grandTotal > 0) {
            const kembalian = nominal - grandTotal;
            kembalianDisplay.textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
            kembalianArea.style.setProperty('display', 'flex', 'important');
            kembalianArea.classList.remove('text-danger');
            kembalianArea.classList.add('text-success');
        } else if (nominal > 0) {
            kembalianDisplay.textContent = 'Nominal Kurang';
            kembalianArea.style.setProperty('display', 'flex', 'important');
            kembalianArea.classList.remove('text-success');
            kembalianArea.classList.add('text-danger');
        } else {
            kembalianArea.style.setProperty('display', 'none', 'important');
        }
    }

    // Checkout Logic
    function processCheckout() {
        if (cart.length === 0) return;
        
        const nominal = parseFloat(inputNominal.value) || 0;
        
        if (paymentMethod === 'cash' && nominal < grandTotal) {
            Swal.fire('Pembayaran Kurang', 'Nominal bayar tidak mencukupi total transaksi.', 'error');
            return;
        }
        
        // Prepare data for API
        const items = cart.map(item => ({
            produk_id: item.product_id,
            ukuran_produk_id: item.size.id,
            nama_ukuran: item.size.name,
            jumlah: item.qty,
            topping_ids: item.toppings.map(t => t.id)
        }));
        
        const payload = {
            items: items,
            metode_pembayaran: paymentMethod,
            nominal_bayar: paymentMethod === 'cash' ? nominal : grandTotal
        };
        
        // Show loading state
        const btnCheckout = document.getElementById('btnCheckout');
        const originalText = btnCheckout.innerHTML;
        btnCheckout.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        btnCheckout.disabled = true;
        
        // Send request
        fetch("{{ route('kasir.transaksi.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success modal
                document.getElementById('receiptTrxNo').textContent = data.transaksi.nomor_transaksi;
                
                // Set print link
                const printUrl = `{{ url('kasir/transaksi') }}/${data.transaksi.id}/struk`;
                document.getElementById('btnCetakStruk').href = printUrl;
                
                new bootstrap.Modal(document.getElementById('receiptModal')).show();
            } else {
                Swal.fire('Gagal', data.error || 'Terjadi kesalahan.', 'error');
                btnCheckout.innerHTML = originalText;
                btnCheckout.disabled = false;
            }
        })
        .catch(error => {
            Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error');
            btnCheckout.innerHTML = originalText;
            btnCheckout.disabled = false;
        });
    }

    function resetPOS() {
        cart = [];
        renderCart();
        inputNominal.value = '';
        selectPayment('cash');
        document.getElementById('btnCheckout').innerHTML = 'Proses Pembayaran';
    }
</script>
@endpush
