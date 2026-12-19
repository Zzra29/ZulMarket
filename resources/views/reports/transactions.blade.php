@extends('templates.layoutApp')

@section('title', 'Laporan Transaksi')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Reports: Transactions</h1>
          <p class="text-body-secondary small mb-0">Analisis pendapatan, tren harian, dan metode pembayaran</p>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2 no-print">
          <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
          </a>
          <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card mb-3 no-print">
        <div class="card-body">
          <form action="{{ route('reports.transactions') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
              <label class="form-label small mb-1">Dari Tanggal</label>
              <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-2">
              <label class="form-label small mb-1">Sampai Tanggal</label>
              <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-2">
              <label class="form-label small mb-1">Metode Pembayaran</label>
              <select name="payment_method" class="form-select form-select-sm">
                <option value="all" {{ $paymentMethod === 'all' ? 'selected' : '' }}>Semua</option>
                <option value="cash" {{ $paymentMethod === 'cash' ? 'selected' : '' }}>Tunai</option>
                <option value="qris" {{ $paymentMethod === 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="transfer" {{ $paymentMethod === 'transfer' ? 'selected' : '' }}>Transfer</option>
                <option value="debit" {{ $paymentMethod === 'debit' ? 'selected' : '' }}>Debit</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label small mb-1">Status</label>
              <select name="status" class="form-select form-select-sm">
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
              </select>
            </div>
            <div class="col-auto d-flex gap-1">
              <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
              <a href="{{ route('reports.transactions', ['start_date' => now()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="btn btn-sm btn-outline-secondary">Hari Ini</a>
              <a href="{{ route('reports.transactions', ['start_date' => now()->subDays(6)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="btn btn-sm btn-outline-secondary">7 Hari</a>
              <a href="{{ route('reports.transactions', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="btn btn-sm btn-outline-secondary">Bulan Ini</a>
            </div>
          </form>
        </div>
      </div>

      <!-- KPIs -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Total Pendapatan</div>
                <div class="fs-5 fw-bold text-primary">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-cash-stack"></i></div>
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
              <div class="icon-box bg-success-subtle text-success"><i class="bi bi-receipt"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Rata-rata Transaksi</div>
                <div class="fs-5 fw-bold">Rp {{ number_format($summary['avg_order'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-info-subtle text-info"><i class="bi bi-graph-up"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Total Diskon</div>
                <div class="fs-5 fw-bold text-warning">Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-percent"></i></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts -->
      <div class="row g-3 mb-4">
        <div class="col-lg-8">
          <div class="card h-100">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Grafik Pendapatan Harian</h3>
            </div>
            <div class="card-body">
              @if ($chartLabels->isNotEmpty())
                <div style="height: 270px;"><canvas id="reportTxChart"></canvas></div>
              @else
                <div class="text-center text-body-secondary py-5">Tidak ada data transaksi pada rentang ini.</div>
              @endif
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card h-100">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Proporsi Metode Bayar</h3>
            </div>
            <div class="card-body">
              @if ($paymentTotals->isNotEmpty())
                <div style="height: 270px;"><canvas id="reportPayChart"></canvas></div>
              @else
                <div class="text-center text-body-secondary py-5">Belum ada data metode pembayaran.</div>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title fw-semibold mb-0">Rincian Transaksi ({{ $startDate }} s/d {{ $endDate }})</h3>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Invoice</th>
                  <th>Tanggal</th>
                  <th>Member</th>
                  <th>Kasir</th>
                  <th>Metode</th>
                  <th class="text-end">Subtotal</th>
                  <th class="text-end">Diskon</th>
                  <th class="text-end">Total</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($orders as $order)
                  <tr>
                    <td>
                      <a href="{{ route('transactions.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->invoice_number }}</a>
                    </td>
                    <td class="small">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->member?->name ?? 'Umum' }}</td>
                    <td class="small text-body-secondary">{{ $order->user?->name ?? '-' }}</td>
                    <td>{{ $order->payment_method_label }}</td>
                    <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    <td class="text-end text-danger">Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td>
                      <span class="badge text-bg-{{ $order->status === 'completed' ? 'success' : 'danger' }}">
                        {{ $order->status === 'completed' ? 'Selesai' : 'Batal' }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="9" class="text-center py-4 text-body-secondary">Tidak ada data transaksi pada periode ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
        @if ($orders->hasPages())
          <div class="card-footer d-flex justify-content-end no-print">
            {{ $orders->links('pagination::bootstrap-5') }}
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" crossorigin="anonymous"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const txEl = document.getElementById('reportTxChart');
      if (txEl && typeof Chart !== 'undefined' && @json($chartLabels->isNotEmpty())) {
        new Chart(txEl, {
          type: 'line',
          data: {
            labels: @json($chartLabels),
            datasets: [{
              label: 'Pendapatan (Rp)',
              data: @json($chartRevenues),
              borderColor: '#0d6efd',
              backgroundColor: 'rgba(13, 110, 253, 0.15)',
              fill: true,
              tension: 0.3,
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              y: {
                beginAtZero: true,
                ticks: { callback: (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) },
              },
            },
          },
        });
      }

      const payEl = document.getElementById('reportPayChart');
      if (payEl && typeof Chart !== 'undefined' && @json($paymentTotals->isNotEmpty())) {
        new Chart(payEl, {
          type: 'doughnut',
          data: {
            labels: @json($paymentLabels),
            datasets: [{
              data: @json($paymentTotals),
              backgroundColor: ['#0d6efd', '#198754', '#0dcaf0', '#ffc107'],
              borderWidth: 0,
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
          },
        });
      }
    });
  </script>
@endpush
