@extends('templates.layoutApp')

@section('title', 'Products')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Master Data: Products</h1>
          <p class="text-body-secondary small mb-0">Kelola katalog barang, harga jual, kategori, dan stok gudang</p>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Produk
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <!-- Summary strip -->
      <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Total Produk</div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total']) }}</div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Produk Aktif</div>
                <div class="fs-4 fw-bold text-success">{{ number_format($summary['active']) }}</div>
              </div>
              <div class="icon-box bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Stok Menipis</div>
                <div class="fs-4 fw-bold text-warning">{{ number_format($summary['low_stock']) }}</div>
              </div>
              <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Stok Habis</div>
                <div class="fs-4 fw-bold text-danger">{{ number_format($summary['out_of_stock']) }}</div>
              </div>
              <div class="icon-box bg-danger-subtle text-danger"><i class="bi bi-x-octagon"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="view" value="{{ $viewMode }}" />
            <div class="col-md-4">
              <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama produk atau SKU..." />
              </div>
            </div>
            <div class="col-md-3">
              <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                  <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <select name="stock" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $stockFilter === 'all' ? 'selected' : '' }}>Semua Stok</option>
                <option value="available" {{ $stockFilter === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="low" {{ $stockFilter === 'low' ? 'selected' : '' }}>Menipis (&le;10)</option>
                <option value="out" {{ $stockFilter === 'out' ? 'selected' : '' }}>Habis (0)</option>
              </select>
            </div>
            <div class="col-auto d-flex gap-2">
              <button type="submit" class="btn btn-sm btn-primary">Filter</button>
              @if ($search !== '' || $categoryId || $stockFilter !== 'all')
                <a href="{{ route('products.index', ['view' => $viewMode]) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
              @endif
            </div>
            <div class="col-auto ms-auto">
              <div class="btn-group btn-group-sm" role="group" aria-label="Mode tampilan">
                <a
                  href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                  class="btn {{ $viewMode !== 'grid' ? 'btn-primary' : 'btn-outline-secondary' }}"
                  title="Tampilan Tabel"
                >
                  <i class="bi bi-list-ul"></i>
                </a>
                <a
                  href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}"
                  class="btn {{ $viewMode === 'grid' ? 'btn-primary' : 'btn-outline-secondary' }}"
                  title="Tampilan Grid"
                >
                  <i class="bi bi-grid-3x3-gap"></i>
                </a>
              </div>
            </div>
          </form>
        </div>

        @if ($viewMode === 'grid')
          <div class="card-body">
            <div class="row g-3">
              @forelse ($products as $product)
                <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                  <div class="card stat-card h-100">
                    <div class="position-relative bg-body-tertiary rounded-top overflow-hidden" style="height: 150px;">
                      @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover" />
                      @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-body-secondary">
                          <i class="bi bi-box-seam fs-1 opacity-50"></i>
                        </div>
                      @endif
                      <span class="position-absolute top-0 end-0 m-2 badge text-bg-{{ $product->stock <= 0 ? 'danger' : ($product->stock <= 10 ? 'warning' : 'success') }}">
                        Stok: {{ $product->stock }}
                      </span>
                    </div>
                    <div class="card-body d-flex flex-column">
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge text-bg-{{ $product->category?->color ?? 'secondary' }}-subtle text-{{ $product->category?->color ?? 'secondary' }}">
                          {{ $product->category?->name ?? 'Umum' }}
                        </span>
                        <code class="small">{{ $product->sku ?: '-' }}</code>
                      </div>
                      <h2 class="h6 fw-bold mb-1">
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-body">{{ $product->name }}</a>
                      </h2>
                      <p class="small text-body-secondary flex-grow-1 mb-2">
                        {{ \Illuminate\Support\Str::limit($product->description ?: 'Tanpa deskripsi.', 60) }}
                      </p>
                      <div class="d-flex align-items-center justify-content-between border-top pt-2">
                        <span class="fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <div class="btn-group btn-group-sm">
                          <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                          <button
                            type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#globalDeleteModal"
                            data-delete-url="{{ route('products.destroy', $product) }}"
                            data-delete-name="produk {{ $product->name }}"
                          >
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              @empty
                <div class="col-12 text-center py-5 text-body-secondary">
                  <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
                  Tidak ada produk ditemukan.
                </div>
              @endforelse
            </div>
          </div>
        @else
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th style="width: 56px">#</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                    <th class="text-end" style="width: 200px">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($products as $product)
                    <tr>
                      <td class="text-body-secondary">{{ $products->firstItem() + $loop->index }}</td>
                      <td>
                        <div class="d-flex align-items-center gap-3">
                          @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="avatar-thumb border" />
                          @else
                            <div class="avatar-thumb bg-body-tertiary border d-flex align-items-center justify-content-center text-body-secondary">
                              <i class="bi bi-box-seam"></i>
                            </div>
                          @endif
                          <div>
                            <a href="{{ route('products.show', $product) }}" class="fw-semibold text-decoration-none">
                              {{ $product->name }}
                            </a>
                            <div class="small text-body-secondary">
                              <code>{{ $product->sku ?: '-' }}</code>
                              @if ($product->description)
                                &middot; {{ \Illuminate\Support\Str::limit($product->description, 40) }}
                              @endif
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        @if ($product->category)
                          <span class="badge text-bg-{{ $product->category->color }}-subtle text-{{ $product->category->color }}">
                            <i class="bi {{ $product->category->icon }} me-1"></i>{{ $product->category->name }}
                          </span>
                        @else
                          <span class="text-body-secondary small">-</span>
                        @endif
                      </td>
                      <td class="text-end fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                      <td class="text-center">
                        <button
                          type="button"
                          class="btn btn-sm btn-{{ $product->stock <= 0 ? 'danger' : ($product->stock <= 10 ? 'warning' : 'outline-success') }} btn-pill px-2 py-0 btn-adjust-stock"
                          data-bs-toggle="modal"
                          data-bs-target="#adjustStockModal"
                          data-action="{{ route('products.adjust-stock', $product) }}"
                          data-name="{{ $product->name }}"
                          data-stock="{{ $product->stock }}"
                          title="Klik untuk sesuaikan stok"
                        >
                          {{ number_format($product->stock) }}
                        </button>
                      </td>
                      <td class="text-center">
                        <span class="badge text-bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                          {{ $product->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                      </td>
                      <td class="text-end">
                        <div class="btn-group btn-group-sm">
                          <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info" title="Detail">
                            <i class="bi bi-eye"></i>
                          </a>
                          <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <button
                            type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#globalDeleteModal"
                            data-delete-url="{{ route('products.destroy', $product) }}"
                            data-delete-name="produk {{ $product->name }}"
                            title="Hapus"
                          >
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="7" class="text-center py-5 text-body-secondary">
                        <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada produk ditemukan.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        @endif

        @if ($products->hasPages())
          <div class="card-footer d-flex justify-content-end">
            {{ $products->links('pagination::bootstrap-5') }}
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Adjust Stock Modal -->
  <div class="modal fade" id="adjustStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <form id="adjustStockForm" action="" method="POST">
          @csrf
          @method('PATCH')
          <div class="modal-header">
            <h5 class="modal-title fw-semibold">Sesuaikan Stok</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="small mb-2">Produk: <strong id="adjustProductName"></strong></p>
            <p class="small text-body-secondary mb-3">Stok saat ini: <strong id="adjustCurrentStock"></strong></p>
            <label for="adjustmentInput" class="form-label small">Tambah / Kurangi (+/-)</label>
            <input type="number" id="adjustmentInput" name="adjustment" class="form-control" value="10" required />
            <div class="form-text">Gunakan angka negatif (mis. -5) untuk mengurangi stok.</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-sm btn-primary">Simpan Stok</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.querySelectorAll('.btn-adjust-stock').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.getElementById('adjustStockForm').action = btn.dataset.action;
        document.getElementById('adjustProductName').textContent = btn.dataset.name || '';
        document.getElementById('adjustCurrentStock').textContent = btn.dataset.stock || '0';
      });
    });
  </script>
@endpush
