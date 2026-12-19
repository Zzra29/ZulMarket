@extends('templates.layoutApp')

@section('title', 'Pencarian Global')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Pencarian Global</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Search</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card mb-4">
        <div class="card-body">
          <form action="{{ route('search') }}" method="GET" class="row g-2 align-items-center">
            <div class="col">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input
                  type="search"
                  name="q"
                  value="{{ $q }}"
                  class="form-control"
                  placeholder="Cari nama produk, SKU, member, kategori, atau nomor invoice..."
                  autofocus
                />
              </div>
            </div>
            <div class="col-auto">
              <button type="submit" class="btn btn-primary px-4">Cari</button>
            </div>
          </form>
        </div>
      </div>

      @if ($q === '')
        <div class="card">
          <div class="card-body text-center py-5 text-body-secondary">
            <i class="bi bi-search fs-1 d-block mb-2 opacity-50"></i>
            Masukkan kata kunci untuk mencari Produk, Member, Kategori, atau Invoice Transaksi.
          </div>
        </div>
      @else
        <div class="row g-3">
          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title fw-semibold mb-0">Produk ({{ $products->count() }})</h3>
                <a href="{{ route('products.index', ['search' => $q]) }}" class="btn btn-sm btn-outline-primary">Semua</a>
              </div>
              <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                  @forelse ($products as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <div>
                        <a href="{{ route('products.show', $product) }}" class="fw-semibold text-decoration-none">{{ $product->name }}</a>
                        <div class="small text-body-secondary">{{ $product->sku }} &middot; {{ $product->category?->name ?? '-' }}</div>
                      </div>
                      <span class="fw-semibold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </li>
                  @empty
                    <li class="list-group-item text-body-secondary text-center py-3">Tidak ada produk cocok.</li>
                  @endforelse
                </ul>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title fw-semibold mb-0">Transaksi ({{ $orders->count() }})</h3>
                <a href="{{ route('transactions.history', ['search' => $q]) }}" class="btn btn-sm btn-outline-primary">Semua</a>
              </div>
              <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                  @forelse ($orders as $order)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <div>
                        <a href="{{ route('transactions.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->invoice_number }}</a>
                        <div class="small text-body-secondary">{{ $order->member?->name ?? 'Umum' }} &middot; {{ $order->created_at->format('d M Y H:i') }}</div>
                      </div>
                      <span class="fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </li>
                  @empty
                    <li class="list-group-item text-body-secondary text-center py-3">Tidak ada transaksi cocok.</li>
                  @endforelse
                </ul>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title fw-semibold mb-0">Member ({{ $members->count() }})</h3>
                <a href="{{ route('members.index', ['search' => $q]) }}" class="btn btn-sm btn-outline-primary">Semua</a>
              </div>
              <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                  @forelse ($members as $member)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <div>
                        <a href="{{ route('members.show', $member) }}" class="fw-semibold text-decoration-none">{{ $member->name }}</a>
                        <div class="small text-body-secondary">{{ $member->phone ?: ($member->email ?: '-') }}</div>
                      </div>
                      <span class="badge text-bg-{{ $member->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($member->status) }}</span>
                    </li>
                  @empty
                    <li class="list-group-item text-body-secondary text-center py-3">Tidak ada member cocok.</li>
                  @endforelse
                </ul>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title fw-semibold mb-0">Kategori ({{ $categories->count() }})</h3>
                <a href="{{ route('categories.index', ['search' => $q]) }}" class="btn btn-sm btn-outline-primary">Semua</a>
              </div>
              <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                  @forelse ($categories as $category)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <div>
                        <span class="badge text-bg-{{ $category->color }} me-2"><i class="bi {{ $category->icon }}"></i></span>
                        <span class="fw-semibold">{{ $category->name }}</span>
                      </div>
                      <span class="text-body-secondary small">{{ $category->products_count }} produk</span>
                    </li>
                  @empty
                    <li class="list-group-item text-body-secondary text-center py-3">Tidak ada kategori cocok.</li>
                  @endforelse
                </ul>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection
