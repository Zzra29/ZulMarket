@extends('templates.layoutApp')

@section('title', 'Detail Member')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Detail Member</h1>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('members.edit', $member) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit Member
          </a>
          <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">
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
          <div class="card h-100">
            <div class="card-body">
              <div class="d-flex align-items-center gap-3 mb-3">
                <div class="icon-box bg-primary-subtle text-primary fs-3">
                  <i class="bi bi-person-circle"></i>
                </div>
                <div>
                  <h2 class="h5 fw-bold mb-1">{{ $member->name }}</h2>
                  <span class="badge text-bg-{{ $member->status === 'active' ? 'success' : 'secondary' }}">
                    {{ $member->status === 'active' ? 'Aktif' : 'Non-Aktif' }}
                  </span>
                </div>
              </div>

              <dl class="row small mb-0">
                <dt class="col-4 text-body-secondary">Email</dt>
                <dd class="col-8">{{ $member->email ?: '-' }}</dd>
                <dt class="col-4 text-body-secondary">Telepon</dt>
                <dd class="col-8">{{ $member->phone ?: '-' }}</dd>
                <dt class="col-4 text-body-secondary">Alamat</dt>
                <dd class="col-8">{{ $member->address ?: '-' }}</dd>
                <dt class="col-4 text-body-secondary">Bergabung</dt>
                <dd class="col-8">{{ $member->created_at?->format('d M Y') }}</dd>
              </dl>

              <div class="row g-2 border-top pt-3 mt-3 text-center">
                <div class="col-6">
                  <div class="p-2 rounded bg-body-tertiary">
                    <div class="small text-body-secondary">Transaksi</div>
                    <div class="fs-5 fw-bold">{{ number_format($member->completed_orders_count) }}</div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="p-2 rounded bg-body-tertiary">
                    <div class="small text-body-secondary">Total Belanja</div>
                    <div class="fs-6 fw-bold text-success">Rp {{ number_format((int) $member->total_spent, 0, ',', '.') }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="card h-100">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Riwayat Transaksi Member</h3>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Invoice</th>
                      <th>Tanggal</th>
                      <th>Kasir</th>
                      <th>Metode</th>
                      <th class="text-end">Total</th>
                      <th>Status</th>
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
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->user?->name ?? '-' }}</td>
                        <td>{{ $order->payment_method_label }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
                          <span class="badge text-bg-{{ $order->status === 'completed' ? 'success' : 'danger' }}">
                            {{ $order->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                          </span>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="6" class="text-center py-4 text-body-secondary">
                          Member ini belum memiliki transaksi.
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
    </div>
  </div>
@endsection
