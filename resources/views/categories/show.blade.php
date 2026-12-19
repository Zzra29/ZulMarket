@extends('templates.layoutApp')

@section('title', 'Detail Kategori')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Detail Kategori: {{ $category->name }}</h1>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('products.create', ['category_id' => $category->id]) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Produk di Kategori Ini
          </a>
          <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card mb-3">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="icon-box bg-{{ $category->color }}-subtle text-{{ $category->color }} fs-3">
            <i class="bi {{ $category->icon }}"></i>
          </div>
          <div>
            <h2 class="h5 fw-bold mb-1">{{ $category->name }}</h2>
            <p class="text-body-secondary mb-0">{{ $category->description ?: 'Tidak ada deskripsi.' }}</p>
          </div>
          <div class="ms-auto">
            <span class="badge text-bg-{{ $category->is_active ? 'success' : 'secondary' }} px-3 py-2">
              {{ $category->is_active ? 'Aktif' : 'Non-Aktif' }} &middot; {{ $category->products_count }} Produk
            </span>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title fw-semibold mb-0">Daftar Produk</h3>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Produk</th>
                  <th>SKU</th>
                  <th class="text-end">Harga</th>
                  <th class="text-center">Stok</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($products as $product)
                  <tr>
                    <td class="fw-semibold">{{ $product->name }}</td>
                    <td><code>{{ $product->sku ?: '-' }}</code></td>
                    <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="text-center">
                      <span class="badge text-bg-{{ $product->stock <= 0 ? 'danger' : ($product->stock <= 10 ? 'warning' : 'success') }}">
                        {{ $product->stock }}
                      </span>
                    </td>
                    <td class="text-end">
                      <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-4 text-body-secondary">Belum ada produk dalam kategori ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
        @if ($products->hasPages())
          <div class="card-footer d-flex justify-content-end">
            {{ $products->links('pagination::bootstrap-5') }}
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
