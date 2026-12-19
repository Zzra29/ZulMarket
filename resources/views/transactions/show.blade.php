@extends('templates.layoutApp')

@section('title', 'Detail Transaksi ' . $order->invoice_number)

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Invoice {{ $order->invoice_number }}</h1>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2 no-print">
          <a href="{{ route('transactions.receipt', $order) }}" target="_blank" class="btn btn-primary btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak Struk
          </a>
          @if ($order->status === 'completed')
            <form action="{{ route('transactions.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan transaksi ini dan kembalikan stok?')">
              @csrf
              @method('PATCH')
              <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-x-circle me-1"></i>Batalkan Transaksi
              </button>
            </form>
          @endif
          <a href="{{ route('transactions.history') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title fw-semibold mb-0">Item Pembelian</h3>
              <span class="badge text-bg-{{ $order->status === 'completed' ? 'success' : 'danger' }}">
                {{ $order->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
              </span>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>#</th>
                      <th>Produk</th>
                      <th class="text-end">Harga</th>
                      <th class="text-center">Qty</th>
                      <th class="text-end">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($order->items as $item)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                          <div class="fw-semibold">{{ $item->product_name }}</div>
                          @if ($item->product_sku)
                            <code class="small">{{ $item->product_sku }}</code>
                          @endif
                        </td>
                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card mb-3">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Info Transaksi</h3>
            </div>
            <div class="card-body small">
              <dl class="row mb-0">
                <dt class="col-5 text-body-secondary">No. Invoice</dt>
                <dd class="col-7 fw-semibold">{{ $order->invoice_number }}</dd>
                <dt class="col-5 text-body-secondary">Tanggal</dt>
                <dd class="col-7">{{ $order->created_at->format('d M Y H:i:s') }}</dd>
                <dt class="col-5 text-body-secondary">Kasir</dt>
                <dd class="col-7">{{ $order->user?->name ?? '-' }}</dd>
                <dt class="col-5 text-body-secondary">Pelanggan</dt>
                <dd class="col-7">{{ $order->member?->name ?? 'Umum (Non-Member)' }}</dd>
                <dt class="col-5 text-body-secondary">Pembayaran</dt>
                <dd class="col-7">{{ $order->payment_method_label }}</dd>
                @if ($order->notes)
                  <dt class="col-5 text-body-secondary">Catatan</dt>
                  <dd class="col-7">{{ $order->notes }}</dd>
                @endif
              </dl>
            </div>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Ringkasan Pembayaran</h3>
            </div>
            <div class="card-body small">
              <div class="d-flex justify-content-between mb-1">
                <span class="text-body-secondary">Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
              </div>
              <div class="d-flex justify-content-between mb-1">
                <span class="text-body-secondary">Diskon ({{ $order->discount_percent }}%)</span>
                <span class="text-danger">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="text-body-secondary">Pajak ({{ $order->tax_percent }}%)</span>
                <span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
              </div>
              <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2 mb-2">
                <span>Total Tagihan</span>
                <span class="text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
              </div>
              <div class="d-flex justify-content-between mb-1">
                <span class="text-body-secondary">Jumlah Bayar</span>
                <span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
              </div>
              <div class="d-flex justify-content-between fw-semibold text-success">
                <span>Kembalian</span>
                <span>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
