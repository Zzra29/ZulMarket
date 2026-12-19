@extends('templates.layoutApp')

@section('title', 'Riwayat Transaksi')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Transactions: History</h1>
          <p class="text-body-secondary small mb-0">Daftar seluruh transaksi penjualan dan cetak struk</p>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('transactions.order') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-cart-plus me-1"></i>Transaksi Baru (POS)
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Total Transaksi</div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total_orders']) }}</div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-receipt"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Transaksi Sukses</div>
                <div class="fs-4 fw-bold text-success">{{ number_format($summary['completed_orders']) }}</div>
              </div>
              <div class="icon-box bg-success-subtle text-success"><i class="bi bi-check-circle"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Total Omzet</div>
                <div class="fs-5 fw-bold text-primary">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-info-subtle text-info"><i class="bi bi-cash-coin"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Rata-rata Order</div>
                <div class="fs-5 fw-bold">Rp {{ number_format($summary['avg_order'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <form action="{{ route('transactions.history') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
              <label class="form-label small mb-1">Cari Invoice / Member</label>
              <input type="search" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="INV-... atau nama" />
            </div>
            <div class="col-md-2">
              <label class="form-label small mb-1">Dari Tanggal</label>
              <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-2">
              <label class="form-label small mb-1">Sampai Tanggal</label>
              <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-2">
              <label class="form-label small mb-1">Metode</label>
              <select name="payment_method" class="form-select form-select-sm">
                <option value="all" {{ $paymentMethod === 'all' ? 'selected' : '' }}>Semua</option>
                <option value="cash" {{ $paymentMethod === 'cash' ? 'selected' : '' }}>Tunai</option>
                <option value="qris" {{ $paymentMethod === 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="transfer" {{ $paymentMethod === 'transfer' ? 'selected' : '' }}>Transfer</option>
                <option value="debit" {{ $paymentMethod === 'debit' ? 'selected' : '' }}>Debit</option>
              </select>
            </div>
            <div class="col-md-1">
              <label class="form-label small mb-1">Status</label>
              <select name="status" class="form-select form-select-sm">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Batal</option>
              </select>
            </div>
            <div class="col-auto d-flex gap-1">
              <button type="submit" class="btn btn-sm btn-primary">Filter</button>
              <a href="{{ route('transactions.history') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
          </form>
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Invoice</th>
                  <th>Tanggal</th>
                  <th>Pelanggan</th>
                  <th>Kasir</th>
                  <th class="text-center">Item</th>
                  <th>Metode</th>
                  <th class="text-end">Total</th>
                  <th class="text-center">Status</th>
                  <th class="text-end" style="width: 170px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($orders as $order)
                  <tr>
                    <td>
                      <a href="{{ route('transactions.show', $order) }}" class="fw-semibold text-decoration-none">
                        {{ $order->invoice_number }}
                      </a>
                    </td>
                    <td class="small">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->member?->name ?? 'Umum' }}</td>
                    <td class="small text-body-secondary">{{ $order->user?->name ?? '-' }}</td>
                    <td class="text-center">
                      <span class="badge text-bg-light border">{{ $order->items_count }}</span>
                    </td>
                    <td>
                      <span class="badge text-bg-light border">{{ $order->payment_method_label }}</span>
                    </td>
                    <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="text-center">
                      <span class="badge text-bg-{{ $order->status === 'completed' ? 'success' : 'danger' }}">
                        {{ $order->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                      </span>
                    </td>
                    <td class="text-end">
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('transactions.show', $order) }}" class="btn btn-outline-info" title="Detail">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('transactions.receipt', $order) }}" target="_blank" class="btn btn-outline-primary" title="Cetak Struk">
                          <i class="bi bi-printer"></i>
                        </a>
                        @if ($order->status === 'completed')
                          <form action="{{ route('transactions.cancel', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan transaksi {{ $order->invoice_number }} dan kembalikan stok produk?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Batalkan Transaksi">
                              <i class="bi bi-x-circle"></i>
                            </button>
                          </form>
                        @endif
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="9" class="text-center py-5 text-body-secondary">
                      <i class="bi bi-receipt fs-1 d-block mb-2 opacity-50"></i>
                      Belum ada riwayat transaksi sesuai filter.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        @if ($orders->hasPages())
          <div class="card-footer d-flex justify-content-end">
            {{ $orders->links('pagination::bootstrap-5') }}
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
