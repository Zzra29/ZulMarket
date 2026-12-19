@extends('templates.layoutApp')

@section('title', 'Dashboard')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Dashboard</h1>
          <p class="text-body-secondary small mb-0">
            Ringkasan performa toko ZulMarket &middot; {{ now()->translatedFormat('l, d F Y') }}
          </p>
        </div>
        <div class="col-sm-6 d-flex flex-wrap justify-content-sm-end gap-2">
          <a href="{{ route('transactions.order') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-cart-plus me-1"></i>Buka Kasir (POS)
          </a>
          <a href="{{ route('products.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Produk
          </a>
          <a href="{{ route('reports.transactions') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-graph-up me-1"></i>Laporan
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <!-- KPI Cards -->
      <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <div class="text-body-secondary small fw-semibold text-uppercase">Pendapatan Hari Ini</div>
                <div class="fs-4 fw-bold mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                <div class="small mt-1">
                  @if ($revenueGrowth >= 0)
                    <span class="text-success fw-semibold">
                      <i class="bi bi-arrow-up-right"></i> +{{ $revenueGrowth }}%
                    </span>
                  @else
                    <span class="text-danger fw-semibold">
                      <i class="bi bi-arrow-down-right"></i> {{ $revenueGrowth }}%
                    </span>
                  @endif
                  <span class="text-body-secondary">vs kemarin</span>
                </div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary">
                <i class="bi bi-cash-stack"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <div class="text-body-secondary small fw-semibold text-uppercase">Transaksi Hari Ini</div>
                <div class="fs-4 fw-bold mt-1">{{ number_format($todayOrdersCount) }}</div>
                <div class="small text-body-secondary mt-1">
                  <i class="bi bi-bag-check text-success me-1"></i>{{ number_format($todayItemsSold) }} item terjual
                </div>
              </div>
              <div class="icon-box bg-success-subtle text-success">
                <i class="bi bi-receipt-cutoff"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <div class="text-body-secondary small fw-semibold text-uppercase">Total Produk</div>
                <div class="fs-4 fw-bold mt-1">{{ number_format($totalProducts) }}</div>
                <div class="small mt-1">
                  @if ($lowStockCount > 0)
                    <span class="text-warning fw-semibold">
                      <i class="bi bi-exclamation-triangle me-1"></i>{{ $lowStockCount }} stok menipis
                    </span>
                  @else
                    <span class="text-success">
                      <i class="bi bi-check-circle me-1"></i>Semua stok aman
                    </span>
                  @endif
                </div>
              </div>
              <div class="icon-box bg-warning-subtle text-warning">
                <i class="bi bi-box-seam"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <div class="text-body-secondary small fw-semibold text-uppercase">Member Aktif</div>
                <div class="fs-4 fw-bold mt-1">{{ number_format($activeMembers) }}</div>
                <div class="small text-body-secondary mt-1">
                  dari {{ number_format($totalMembers) }} member &middot; {{ $totalCategories }} kategori
                </div>
              </div>
              <div class="icon-box bg-info-subtle text-info">
                <i class="bi bi-people"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts Row -->
      <div class="row g-3 mb-4">
        <div class="col-lg-8">
          <div class="card h-100">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
              <div>
                <h3 class="card-title fw-semibold mb-0">
                  <i class="bi bi-bar-chart-line me-2 text-primary"></i>Tren Pendapatan &amp; Transaksi
                </h3>
              </div>
              <div class="btn-group btn-group-sm" role="group" aria-label="Pilih rentang hari">
                @foreach ([7 => '7 Hari', 14 => '14 Hari', 30 => '30 Hari'] as $days => $label)
                  <a
                    href="{{ route('dashboard', ['range' => $days]) }}"
                    class="btn {{ $range === $days ? 'btn-primary' : 'btn-outline-secondary' }}"
                  >
                    {{ $label }}
                  </a>
                @endforeach
              </div>
            </div>
            <div class="card-body">
              <div style="height: 290px;">
                <canvas id="revenueChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card h-100">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">
                <i class="bi bi-pie-chart me-2 text-success"></i>Metode Pembayaran ({{ $range }} Hari)
              </h3>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
              @if (count($paymentTotals) > 0)
                <div style="height: 230px; width: 100%;">
                  <canvas id="paymentChart"></canvas>
                </div>
              @else
                <div class="text-center text-body-secondary py-5">
                  <i class="bi bi-wallet2 fs-1 d-block mb-2 opacity-50"></i>
                  Belum ada transaksi pada periode ini.
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Widgets -->
      <div class="row g-3">
        <div class="col-lg-7">
          <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
              <h3 class="card-title fw-semibold mb-0">
                <i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru
              </h3>
              <a href="{{ route('transactions.history') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua
              </a>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Invoice</th>
                      <th>Member / Pelanggan</th>
                      <th>Metode</th>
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
                          <div class="small text-body-secondary">{{ $order->created_at->format('d M H:i') }}</div>
                        </td>
                        <td>{{ $order->member?->name ?? 'Umum' }}</td>
                        <td><span class="badge text-bg-light border">{{ strtoupper($order->payment_method) }}</span></td>
                        <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
                          @if ($order->status === 'completed')
                            <span class="badge text-bg-success">Selesai</span>
                          @else
                            <span class="badge text-bg-danger">Dibatalkan</span>
                          @endif
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="5" class="text-center text-body-secondary py-4">
                          Belum ada transaksi tercatat.
                        </td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="card mb-3">
            <div class="card-header d-flex align-items-center justify-content-between">
              <h3 class="card-title fw-semibold mb-0">
                <i class="bi bi-exclamation-diamond me-2 text-warning"></i>Stok Menipis (&le; 10)
              </h3>
              <a href="{{ route('products.index', ['stock' => 'low']) }}" class="btn btn-sm btn-outline-warning">
                Kelola
              </a>
            </div>
            <div class="card-body p-0">
              <ul class="list-group list-group-flush">
                @forelse ($lowStockProducts as $product)
                  <li class="list-group-item d-flex align-items-center justify-content-between">
                    <div>
                      <div class="fw-semibold">{{ $product->name }}</div>
                      <small class="text-body-secondary">{{ $product->category?->name ?? 'Tanpa Kategori' }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <span class="badge text-bg-{{ $product->stock === 0 ? 'danger' : 'warning' }}">
                        Stok: {{ $product->stock }}
                      </span>
                      <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary" title="Edit Stok">
                        <i class="bi bi-pencil"></i>
                      </a>
                    </div>
                  </li>
                @empty
                  <li class="list-group-item text-center text-body-secondary py-3">
                    <i class="bi bi-check2-circle text-success me-1"></i>Semua stok produk dalam kondisi aman.
                  </li>
                @endforelse
              </ul>
            </div>
          </div>

          <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
              <h3 class="card-title fw-semibold mb-0">
                <i class="bi bi-trophy me-2 text-info"></i>Produk Terlaris
              </h3>
              <a href="{{ route('reports.products') }}" class="btn btn-sm btn-outline-info">Detail</a>
            </div>
            <div class="card-body p-0">
              <ul class="list-group list-group-flush">
                @forelse ($topProducts as $idx => $item)
                  <li class="list-group-item d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                      <span class="badge rounded-pill text-bg-primary">{{ $idx + 1 }}</span>
                      <span class="fw-medium">{{ $item->product_name }}</span>
                    </div>
                    <div class="text-end">
                      <div class="fw-semibold small">{{ number_format($item->total_qty) }} terjual</div>
                      <div class="text-body-secondary" style="font-size: 0.75rem;">
                        Rp {{ number_format($item->total_sales, 0, ',', '.') }}
                      </div>
                    </div>
                  </li>
                @empty
                  <li class="list-group-item text-center text-body-secondary py-3">
                    Belum ada data penjualan produk.
                  </li>
                @endforelse
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" crossorigin="anonymous"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const revenueCanvas = document.getElementById('revenueChart');
      if (revenueCanvas && typeof Chart !== 'undefined') {
        new Chart(revenueCanvas, {
          type: 'bar',
          data: {
            labels: @json($chartLabels),
            datasets: [
              {
                label: 'Pendapatan (Rp)',
                data: @json($chartRevenues),
                backgroundColor: 'rgba(13, 110, 253, 0.75)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1,
                borderRadius: 6,
                yAxisID: 'y',
              },
              {
                label: 'Jumlah Transaksi',
                data: @json($chartOrderCounts),
                type: 'line',
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.15)',
                tension: 0.35,
                fill: false,
                yAxisID: 'y1',
              },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
              y: {
                beginAtZero: true,
                position: 'left',
                ticks: {
                  callback: (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val),
                },
              },
              y1: {
                beginAtZero: true,
                position: 'right',
                grid: { drawOnChartArea: false },
                ticks: { precision: 0 },
              },
            },
          },
        });
      }

      const paymentCanvas = document.getElementById('paymentChart');
      if (paymentCanvas && typeof Chart !== 'undefined' && @json(count($paymentTotals)) > 0) {
        new Chart(paymentCanvas, {
          type: 'doughnut',
          data: {
            labels: @json($paymentLabels),
            datasets: [{
              data: @json($paymentTotals),
              backgroundColor: ['#0d6efd', '#198754', '#0dcaf0', '#ffc107', '#6f42c1'],
              borderWidth: 0,
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { position: 'bottom' },
            },
          },
        });
      }
    });
  </script>
@endpush
