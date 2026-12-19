@extends('templates.layoutApp')

@section('title', 'Detail User')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Detail User</h1>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('users.edit', $user) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit User
          </a>
          <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-3">
        <div class="col-lg-4">
          <div class="card text-center">
            <div class="card-body p-4">
              <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover shadow-sm mb-3" width="96" height="96" />
              <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
              <p class="small text-body-secondary mb-2">{{ $user->email }}</p>
              <span class="badge text-bg-{{ $user->isAdmin() ? 'primary' : 'secondary' }} mb-3">{{ ucfirst($user->role) }}</span>
              <div class="row g-2 border-top pt-3">
                <div class="col-6">
                  <div class="small text-body-secondary">Transaksi</div>
                  <div class="fs-5 fw-bold">{{ number_format($user->completed_orders_count) }}</div>
                </div>
                <div class="col-6">
                  <div class="small text-body-secondary">Total Omzet</div>
                  <div class="fs-6 fw-bold text-success">Rp {{ number_format((int) $user->total_sales, 0, ',', '.') }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Transaksi Ditangani</h3>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Invoice</th>
                      <th>Tanggal</th>
                      <th>Member</th>
                      <th class="text-end">Total</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($recentOrders as $order)
                      <tr>
                        <td>
                          <a href="{{ route('transactions.show', $order) }}" class="fw-semibold text-decoration-none">
                            {{ $order->invoice_number }}
                          </a>
                        </td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->member?->name ?? 'Umum' }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
                          <span class="badge text-bg-{{ $order->status === 'completed' ? 'success' : 'danger' }}">
                            {{ $order->status === 'completed' ? 'Selesai' : 'Dibatalkan' }}
                          </span>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="5" class="text-center py-4 text-body-secondary">Belum ada transaksi.</td>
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
