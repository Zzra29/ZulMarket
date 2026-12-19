@extends('templates.layoutApp')

@section('title', 'Detail Produk')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Detail Produk</h1>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('products.edit', $product) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit Produk
          </a>
          <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <div class="col-lg-4">
          <div class="card">
            <div class="bg-body-tertiary rounded-top overflow-hidden d-flex align-items-center justify-content-center" style="height: 240px;">
              @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover" />
              @else
                <i class="bi bi-box-seam fs-1 text-body-secondary opacity-50"></i>
              @endif
            </div>
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge text-bg-{{ $product->category?->color ?? 'secondary' }}">
                  {{ $product->category?->name ?? 'Tanpa Kategori' }}
                </span>
                <span class="badge text-bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                  {{ $product->is_active ? 'Aktif' : 'Non-Aktif' }}
                </span>
              </div>
              <h2 class="h4 fw-bold mb-1">{{ $product->name }}</h2>
              <p class="small text-body-secondary mb-3">SKU: <code>{{ $product->sku ?: '-' }}</code></p>
              <div class="fs-4 fw-bold text-primary mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
              <div class="mb-3">
                Stok Tersisa:
                <span class="badge text-bg-{{ $product->stock <= 0 ? 'danger' : ($product->stock <= 10 ? 'warning' : 'success') }}">
                  {{ number_format($product->stock) }} unit
                </span>
              </div>
              <p class="small text-body-secondary mb-0">{{ $product->description ?: 'Tidak ada deskripsi produk.' }}</p>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="card h-100">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Riwayat Penjualan Produk Ini</h3>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Invoice</th>
                      <th>Tanggal</th>
                      <th class="text-center">Qty</th>
                      <th class="text-end">Harga Satuan</th>
                      <th class="text-end">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($recentItems as $item)
                      <tr>
                        <td>
                          @if ($item->order)
                            <a href="{{ route('transactions.show', $item->order) }}" class="fw-semibold text-decoration-none">
                              {{ $item->order->invoice_number }}
                            </a>
                          @else
                            -
                          @endif
                        </td>
                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="5" class="text-center py-4 text-body-secondary">Produk ini belum pernah terjual.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
