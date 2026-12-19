@extends('templates.layoutApp')

@section('title', 'Kasir (POS) - Order')

@push('styles')
  <style>
    .pos-category-pills {
      display: flex;
      gap: 0.5rem;
      overflow-x: auto;
      padding-bottom: 0.25rem;
    }
    .pos-category-pills .btn {
      white-space: nowrap;
      border-radius: 999px;
    }
    .pos-cart-sticky {
      position: sticky;
      top: 1rem;
    }
    .pos-cart-items {
      max-height: 280px;
      overflow-y: auto;
    }
    .pos-product-thumb {
      height: 112px;
      background-color: var(--bs-tertiary-bg);
    }
  </style>
@endpush

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Kasir / Point of Sale</h1>
          <p class="text-body-secondary small mb-0">Pilih produk, atur diskon &amp; pembayaran, lalu cetak struk</p>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('transactions.history') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-clock-history me-1"></i>Riwayat Transaksi
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <!-- Left: Product Catalog -->
        <div class="col-lg-7 col-xl-8">
          <div class="card mb-3">
            <div class="card-body pb-2">
              <div class="row g-2 align-items-center mb-3">
                <div class="col">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input
                      type="search"
                      id="posSearchInput"
                      class="form-control"
                      placeholder="Cari nama produk atau ketik SKU lalu tekan Enter..."
                      autocomplete="off"
                    />
                  </div>
                </div>
                <div class="col-auto">
                  <span class="badge text-bg-light border py-2 px-3" id="posVisibleCount">
                    {{ $products->count() }} produk
                  </span>
                </div>
              </div>

              <!-- Category Pills -->
              <div class="pos-category-pills">
                <button type="button" class="btn btn-sm btn-primary pos-cat-btn active" data-category="all">
                  <i class="bi bi-grid me-1"></i>Semua
                </button>
                @foreach ($categories as $category)
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary pos-cat-btn"
                    data-category="{{ $category->id }}"
                  >
                    <i class="bi {{ $category->icon }} me-1"></i>{{ $category->name }}
                  </button>
                @endforeach
              </div>
            </div>
          </div>

          <!-- Product Grid -->
          <div class="row g-3" id="posProductGrid">
            @forelse ($products as $product)
              <div
                class="col-6 col-md-4 col-xl-3 pos-product-col"
                data-id="{{ $product->id }}"
                data-name="{{ strtolower($product->name) }}"
                data-sku="{{ strtolower((string) $product->sku) }}"
                data-category="{{ $product->category_id ?? '' }}"
              >
                <div
                  class="card h-100 pos-product-card {{ $product->stock <= 0 ? 'pos-out-of-stock' : '' }}"
                  data-product-id="{{ $product->id }}"
                >
                  <div class="pos-product-thumb position-relative rounded-top overflow-hidden d-flex align-items-center justify-content-center">
                    @if ($product->image_url)
                      <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover" />
                    @else
                      <i class="bi bi-box-seam fs-1 text-body-secondary opacity-50"></i>
                    @endif
                    <span
                      class="position-absolute top-0 end-0 m-2 badge text-bg-{{ $product->stock <= 0 ? 'danger' : ($product->stock <= 10 ? 'warning' : 'success') }} pos-stock-badge"
                      data-stock-badge="{{ $product->id }}"
                    >
                      Stok: {{ $product->stock }}
                    </span>
                  </div>
                  <div class="card-body p-2 p-sm-3 d-flex flex-column">
                    <div class="small text-body-secondary text-truncate mb-1">
                      {{ $product->category?->name ?? 'Umum' }}
                      @if ($product->sku)
                        &middot; <span>{{ $product->sku }}</span>
                      @endif
                    </div>
                    <h3 class="h6 fw-semibold mb-2 text-truncate" title="{{ $product->name }}">
                      {{ $product->name }}
                    </h3>
                    <div class="mt-auto d-flex align-items-center justify-content-between">
                      <span class="fw-bold text-primary small">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                      </span>
                      <span class="badge text-bg-primary-subtle text-primary rounded-pill">
                        <i class="bi bi-plus-lg"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            @empty
              <div class="col-12">
                <div class="card">
                  <div class="card-body text-center py-5 text-body-secondary">
                    <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
                    Belum ada produk aktif untuk dijual.
                    <div class="mt-2">
                      <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">Tambah Produk</a>
                    </div>
                  </div>
                </div>
              </div>
            @endforelse
          </div>

          <div id="posNoMatch" class="card d-none mt-3">
            <div class="card-body text-center py-4 text-body-secondary">
              <i class="bi bi-search fs-2 d-block mb-2 opacity-50"></i>
              Tidak ada produk yang cocok dengan pencarian Anda.
            </div>
          </div>
        </div>

        <!-- Right: Cart & Checkout -->
        <div class="col-lg-5 col-xl-4">
          <div class="card pos-cart-sticky">
            <div class="card-header d-flex align-items-center justify-content-between">
              <h2 class="card-title fw-semibold mb-0">
                <i class="bi bi-cart3 me-2 text-primary"></i>Keranjang Belanja
              </h2>
              <button type="button" id="posClearCartBtn" class="btn btn-sm btn-outline-danger d-none">
                <i class="bi bi-trash me-1"></i>Kosongkan
              </button>
            </div>

            <div class="card-body">
              <!-- Alert area for POS errors -->
              <div id="posAlertBox" class="alert alert-danger small py-2 d-none" role="alert"></div>

              <!-- Member Selection -->
              <div class="mb-3">
                <label for="posMemberId" class="form-label small fw-semibold mb-1">Pelanggan / Member</label>
                <select id="posMemberId" class="form-select form-select-sm">
                  <option value="">Umum (Non-Member)</option>
                  @foreach ($members as $member)
                    <option value="{{ $member->id }}">
                      {{ $member->name }} {{ $member->phone ? "({$member->phone})" : '' }}
                    </option>
                  @endforeach
                </select>
              </div>

              <!-- Cart Items -->
              <div class="border rounded bg-body-tertiary p-2 mb-3 pos-cart-items" id="posCartContainer">
                <div class="text-center text-body-secondary py-4 small" id="posEmptyCartState">
                  <i class="bi bi-bag fs-2 d-block mb-1 opacity-50"></i>
                  Klik produk di sebelah kiri untuk menambahkan ke keranjang.
                </div>
                <div id="posCartList" class="d-flex flex-column gap-2"></div>
              </div>

              <!-- Discount & Tax -->
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label for="posDiscountInput" class="form-label small mb-1">Diskon (%)</label>
                  <input type="number" id="posDiscountInput" class="form-control form-control-sm" min="0" max="100" step="0.5" value="0" />
                </div>
                <div class="col-6">
                  <label for="posTaxInput" class="form-label small mb-1">Pajak / PPN (%)</label>
                  <input type="number" id="posTaxInput" class="form-control form-control-sm" min="0" max="100" step="0.5" value="0" />
                </div>
              </div>

              <!-- Totals Summary -->
              <div class="border-top border-bottom py-2 mb-3 small">
                <div class="d-flex justify-content-between mb-1">
                  <span class="text-body-secondary">Subtotal (<span id="posTotalQty">0</span> item)</span>
                  <span id="posSubtotalText">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                  <span class="text-body-secondary">Diskon</span>
                  <span class="text-danger" id="posDiscountText">- Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                  <span class="text-body-secondary">Pajak</span>
                  <span id="posTaxText">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-1 mt-1 border-top">
                  <span class="fw-bold fs-6">Total Tagihan</span>
                  <span class="fw-bold fs-5 text-primary" id="posGrandTotalText">Rp 0</span>
                </div>
              </div>

              <!-- Payment Method -->
              <div class="mb-3">
                <label class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                <div class="row g-1" id="posPaymentMethods">
                  @foreach (['cash' => ['Tunai', 'bi-cash'], 'qris' => ['QRIS', 'bi-qr-code'], 'transfer' => ['Transfer', 'bi-bank'], 'debit' => ['Debit', 'bi-credit-card']] as $code => [$label, $icon])
                    <div class="col-6">
                      <input
                        type="radio"
                        class="btn-check"
                        name="payment_method"
                        id="pay_{{ $code }}"
                        value="{{ $code }}"
                        {{ $code === 'cash' ? 'checked' : '' }}
                      />
                      <label class="btn btn-outline-primary btn-sm w-100" for="pay_{{ $code }}">
                        <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                      </label>
                    </div>
                  @endforeach
                </div>
              </div>

              <!-- Paid Amount & Quick Cash -->
              <div class="mb-3" id="posCashSection">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label for="posPaidInput" class="form-label small fw-semibold mb-0">Jumlah Bayar (Rp)</label>
                  <button type="button" id="posExactCashBtn" class="btn btn-link btn-sm p-0 text-decoration-none">Uang Pas</button>
                </div>
                <input type="number" id="posPaidInput" class="form-control mb-2" min="0" value="0" />
                <div class="d-flex flex-wrap gap-1 mb-2">
                  @foreach ([20000 => '20rb', 50000 => '50rb', 100000 => '100rb', 200000 => '200rb'] as $amt => $label)
                    <button type="button" class="btn btn-outline-secondary btn-sm pos-quick-cash" data-amount="{{ $amt }}">
                      {{ $label }}
                    </button>
                  @endforeach
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-body-tertiary">
                  <span class="small fw-semibold">Kembalian</span>
                  <span class="fw-bold text-success" id="posChangeText">Rp 0</span>
                </div>
              </div>

              <div class="mb-3">
                <input type="text" id="posNotesInput" class="form-control form-control-sm" placeholder="Catatan transaksi (opsional)..." />
              </div>

              <div class="d-grid">
                <button type="button" id="posCheckoutBtn" class="btn btn-primary fw-semibold py-2" disabled>
                  <i class="bi bi-check-circle me-1"></i>Proses Pembayaran
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Receipt Modal -->
  <div class="modal fade" id="posReceiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-success-subtle">
          <h5 class="modal-title fw-bold text-success">
            <i class="bi bi-check-circle-fill me-2"></i>Transaksi Berhasil!
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="posReceiptContent"></div>
        <div class="modal-footer justify-content-between">
          <a href="#" id="posModalDetailLink" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-text me-1"></i>Detail
          </a>
          <div class="d-flex gap-2">
            <a href="#" target="_blank" id="posModalPrintLink" class="btn btn-outline-primary btn-sm">
              <i class="bi bi-printer me-1"></i>Cetak Struk
            </a>
            <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal">
              <i class="bi bi-plus-circle me-1"></i>Transaksi Baru
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  @php
    $productsJson = $products->mapWithKeys(fn ($p) => [
      $p->id => [
        'id' => $p->id,
        'name' => $p->name,
        'sku' => $p->sku,
        'price' => (int) $p->price,
        'stock' => (int) $p->stock,
        'category_id' => $p->category_id,
      ],
    ]);
  @endphp
  <script>
    (() => {
      const productsData = @json($productsJson);

      const cart = new Map();
      let activeCategory = 'all';

      const searchInput = document.getElementById('posSearchInput');
      const productCols = Array.from(document.querySelectorAll('.pos-product-col'));
      const noMatchEl = document.getElementById('posNoMatch');
      const visibleCountEl = document.getElementById('posVisibleCount');
      const cartListEl = document.getElementById('posCartList');
      const emptyCartEl = document.getElementById('posEmptyCartState');
      const clearCartBtn = document.getElementById('posClearCartBtn');
      const discountInput = document.getElementById('posDiscountInput');
      const taxInput = document.getElementById('posTaxInput');
      const paidInput = document.getElementById('posPaidInput');
      const checkoutBtn = document.getElementById('posCheckoutBtn');
      const alertBox = document.getElementById('posAlertBox');
      const cashSection = document.getElementById('posCashSection');

      function showAlert(msg) {
        alertBox.textContent = msg;
        alertBox.classList.remove('d-none');
      }

      function hideAlert() {
        alertBox.classList.add('d-none');
      }

      function filterProducts() {
        const term = (searchInput.value || '').trim().toLowerCase();
        let visible = 0;

        productCols.forEach((col) => {
          const matchesCat = activeCategory === 'all' || String(col.dataset.category) === String(activeCategory);
          const matchesSearch = !term || col.dataset.name.includes(term) || col.dataset.sku.includes(term);
          const show = matchesCat && matchesSearch;
          col.classList.toggle('d-none', !show);
          if (show) visible++;
        });

        visibleCountEl.textContent = `${visible} produk`;
        noMatchEl.classList.toggle('d-none', visible > 0 || productCols.length === 0);
      }

      document.querySelectorAll('.pos-cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.pos-cat-btn').forEach((b) => {
            b.classList.remove('btn-primary', 'active');
            b.classList.add('btn-outline-secondary');
          });
          btn.classList.remove('btn-outline-secondary');
          btn.classList.add('btn-primary', 'active');
          activeCategory = btn.dataset.category;
          filterProducts();
        });
      });

      searchInput.addEventListener('input', filterProducts);
      searchInput.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const term = (searchInput.value || '').trim().toLowerCase();
        if (!term) return;

        const exactSku = productCols.find((c) => !c.classList.contains('d-none') && c.dataset.sku === term);
        const visibleCols = productCols.filter((c) => !c.classList.contains('d-none'));
        const target = exactSku || (visibleCols.length === 1 ? visibleCols[0] : null);
        if (target) {
          addToCart(Number(target.dataset.id));
          searchInput.select();
        }
      });

      function addToCart(productId) {
        hideAlert();
        const product = productsData[productId];
        if (!product || product.stock <= 0) {
          showAlert('Stok produk habis.');
          return;
        }
        const currentQty = cart.get(productId) || 0;
        if (currentQty + 1 > product.stock) {
          showAlert(`Stok ${product.name} hanya tersisa ${product.stock}.`);
          return;
        }
        cart.set(productId, currentQty + 1);
        renderCart();
      }

      document.querySelectorAll('.pos-product-card').forEach((card) => {
        card.addEventListener('click', () => {
          addToCart(Number(card.dataset.productId));
        });
      });

      function getCalculations() {
        let subtotal = 0;
        let totalQty = 0;
        cart.forEach((qty, id) => {
          const p = productsData[id];
          if (p) {
            subtotal += p.price * qty;
            totalQty += qty;
          }
        });

        const discPct = Math.min(100, Math.max(0, Number(discountInput.value) || 0));
        const taxPct = Math.min(100, Math.max(0, Number(taxInput.value) || 0));
        const discAmt = Math.round(subtotal * (discPct / 100));
        const afterDisc = Math.max(0, subtotal - discAmt);
        const taxAmt = Math.round(afterDisc * (taxPct / 100));
        const grandTotal = afterDisc + taxAmt;

        return { subtotal, totalQty, discPct, discAmt, taxPct, taxAmt, grandTotal };
      }

      function updateTotalsUI() {
        const calc = getCalculations();
        document.getElementById('posTotalQty').textContent = calc.totalQty;
        document.getElementById('posSubtotalText').textContent = formatRupiah(calc.subtotal);
        document.getElementById('posDiscountText').textContent = '- ' + formatRupiah(calc.discAmt);
        document.getElementById('posTaxText').textContent = formatRupiah(calc.taxAmt);
        document.getElementById('posGrandTotalText').textContent = formatRupiah(calc.grandTotal);

        const method = document.querySelector('input[name="payment_method"]:checked')?.value || 'cash';
        if (method !== 'cash') {
          paidInput.value = calc.grandTotal;
        }

        const paid = Number(paidInput.value) || 0;
        const change = Math.max(0, paid - calc.grandTotal);
        document.getElementById('posChangeText').textContent = formatRupiah(change);

        const isCashInsufficient = method === 'cash' && paid < calc.grandTotal;
        checkoutBtn.disabled = cart.size === 0 || isCashInsufficient;
      }

      function renderCart() {
        cartListEl.innerHTML = '';
        const hasItems = cart.size > 0;
        emptyCartEl.classList.toggle('d-none', hasItems);
        clearCartBtn.classList.toggle('d-none', !hasItems);

        cart.forEach((qty, id) => {
          const p = productsData[id];
          if (!p) return;

          const row = document.createElement('div');
          row.className = 'card border shadow-none';
          row.innerHTML = `
            <div class="card-body p-2">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <div class="fw-semibold small text-truncate">${p.name}</div>
                <button type="button" class="btn btn-link btn-sm text-danger p-0" data-remove="${id}" title="Hapus">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="small text-body-secondary">${formatRupiah(p.price)}</span>
                <div class="input-group input-group-sm" style="width: 108px;">
                  <button class="btn btn-outline-secondary" type="button" data-dec="${id}">-</button>
                  <input type="number" class="form-control text-center px-1" min="1" max="${p.stock}" value="${qty}" data-qty="${id}">
                  <button class="btn btn-outline-secondary" type="button" data-inc="${id}">+</button>
                </div>
                <span class="fw-semibold small">${formatRupiah(p.price * qty)}</span>
              </div>
            </div>
          `;
          cartListEl.appendChild(row);
        });

        cartListEl.querySelectorAll('[data-remove]').forEach((btn) => {
          btn.addEventListener('click', () => {
            cart.delete(Number(btn.dataset.remove));
            renderCart();
          });
        });

        cartListEl.querySelectorAll('[data-dec]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const id = Number(btn.dataset.dec);
            const q = (cart.get(id) || 1) - 1;
            if (q <= 0) cart.delete(id);
            else cart.set(id, q);
            renderCart();
          });
        });

        cartListEl.querySelectorAll('[data-inc]').forEach((btn) => {
          btn.addEventListener('click', () => addToCart(Number(btn.dataset.inc)));
        });

        cartListEl.querySelectorAll('[data-qty]').forEach((input) => {
          input.addEventListener('change', () => {
            const id = Number(input.dataset.qty);
            const p = productsData[id];
            let q = Math.max(1, Number(input.value) || 1);
            if (p && q > p.stock) {
              q = p.stock;
              showAlert(`Maksimal stok ${p.name} adalah ${p.stock}.`);
            }
            cart.set(id, q);
            renderCart();
          });
        });

        updateTotalsUI();
      }

      clearCartBtn.addEventListener('click', () => {
        cart.clear();
        paidInput.value = 0;
        renderCart();
      });

      [discountInput, taxInput, paidInput].forEach((el) => {
        el.addEventListener('input', updateTotalsUI);
      });

      document.querySelectorAll('input[name="payment_method"]').forEach((radio) => {
        radio.addEventListener('change', () => {
          const isCash = radio.value === 'cash';
          cashSection.classList.toggle('opacity-75', !isCash);
          if (!isCash) {
            paidInput.value = getCalculations().grandTotal;
          }
          updateTotalsUI();
        });
      });

      document.getElementById('posExactCashBtn').addEventListener('click', () => {
        paidInput.value = getCalculations().grandTotal;
        updateTotalsUI();
      });

      document.querySelectorAll('.pos-quick-cash').forEach((btn) => {
        btn.addEventListener('click', () => {
          paidInput.value = btn.dataset.amount;
          updateTotalsUI();
        });
      });

      checkoutBtn.addEventListener('click', async () => {
        if (cart.size === 0) return;
        hideAlert();

        const calc = getCalculations();
        const method = document.querySelector('input[name="payment_method"]:checked')?.value || 'cash';
        const items = [];
        cart.forEach((quantity, product_id) => items.push({ product_id, quantity }));

        checkoutBtn.disabled = true;
        const originalHtml = checkoutBtn.innerHTML;
        checkoutBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';

        try {
          const response = await fetch('{{ route('transactions.order.store') }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
              member_id: document.getElementById('posMemberId').value || null,
              payment_method: method,
              discount_percent: calc.discPct,
              tax_percent: calc.taxPct,
              paid_amount: Number(paidInput.value) || 0,
              notes: document.getElementById('posNotesInput').value || null,
              items,
            }),
          });

          const data = await response.json();
          if (!response.ok) {
            const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal memproses transaksi.');
            showAlert(firstErr);
            checkoutBtn.disabled = false;
            checkoutBtn.innerHTML = originalHtml;
            return;
          }

          // Update local product stock badges
          if (data.updated_stocks) {
            Object.entries(data.updated_stocks).forEach(([pid, newStock]) => {
              const id = Number(pid);
              if (productsData[id]) productsData[id].stock = Number(newStock);
              const badge = document.querySelector(`[data-stock-badge="${id}"]`);
              const card = document.querySelector(`.pos-product-card[data-product-id="${id}"]`);
              if (badge) {
                badge.textContent = `Stok: ${newStock}`;
                badge.className = `position-absolute top-0 end-0 m-2 badge pos-stock-badge text-bg-${newStock <= 0 ? 'danger' : (newStock <= 10 ? 'warning' : 'success')}`;
              }
              if (card) {
                card.classList.toggle('pos-out-of-stock', Number(newStock) <= 0);
              }
            });
          }

          // Show receipt modal
          const order = data.order;
          const itemsHtml = order.items.map((it) => `
            <tr>
              <td>${it.name}<div class="text-body-secondary" style="font-size:0.75rem;">${it.quantity} x ${formatRupiah(it.price)}</div></td>
              <td class="text-end fw-semibold">${formatRupiah(it.subtotal)}</td>
            </tr>
          `).join('');

          document.getElementById('posReceiptContent').innerHTML = `
            <div class="text-center border-bottom pb-2 mb-2">
              <div class="fw-bold">ZulMarketZzz</div>
              <div class="small text-body-secondary">${order.invoice_number} &middot; ${order.created_at}</div>
              <div class="small text-body-secondary">Kasir: ${order.cashier} &middot; Pelanggan: ${order.member}</div>
            </div>
            <table class="table table-sm mb-2">
              <tbody>${itemsHtml}</tbody>
            </table>
            <div class="border-top pt-2 small">
              <div class="d-flex justify-content-between"><span>Subtotal</span><span>${formatRupiah(order.subtotal)}</span></div>
              <div class="d-flex justify-content-between"><span>Diskon (${order.discount_percent}%)</span><span>- ${formatRupiah(order.discount_amount)}</span></div>
              <div class="d-flex justify-content-between"><span>Pajak (${order.tax_percent}%)</span><span>${formatRupiah(order.tax_amount)}</span></div>
              <div class="d-flex justify-content-between fw-bold fs-6 border-top mt-1 pt-1"><span>Total</span><span class="text-primary">${formatRupiah(order.total_amount)}</span></div>
              <div class="d-flex justify-content-between"><span>Bayar (${order.payment_method_label})</span><span>${formatRupiah(order.paid_amount)}</span></div>
              <div class="d-flex justify-content-between fw-semibold text-success"><span>Kembalian</span><span>${formatRupiah(order.change_amount)}</span></div>
            </div>
          `;
          document.getElementById('posModalPrintLink').href = order.receipt_url;
          document.getElementById('posModalDetailLink').href = order.show_url;

          const modal = new bootstrap.Modal(document.getElementById('posReceiptModal'));
          modal.show();

          // Reset cart
          cart.clear();
          discountInput.value = 0;
          taxInput.value = 0;
          paidInput.value = 0;
          document.getElementById('posNotesInput').value = '';
          renderCart();
        } catch (err) {
          showAlert('Terjadi kesalahan jaringan saat memproses pembayaran.');
        } finally {
          checkoutBtn.innerHTML = originalHtml;
          updateTotalsUI();
        }
      });
    })();
  </script>
@endpush
