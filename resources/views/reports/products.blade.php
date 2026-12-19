@extends('templates.layoutApp')

@section('title', 'Laporan Produk')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Reports: Products</h1>
          <p class="text-body-secondary small mb-0">Performa penjualan produk, kontribusi omzet, dan pantauan stok</p>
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
          <form action="{{ route('reports.products') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
              <label class="form-label small mb-1">Dari Tanggal</label>
              <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-3">
              <label class="form-label small mb-1">Sampai Tanggal</label>
              <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-3">
              <label class="form-label small mb-1">Kategori</label>
              <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-auto d-flex gap-1">
              <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
              <a href="{{ route('reports.products') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                <div class="text-body-secondary small">Total Unit Terjual</div>
                <div class="fs-4 fw-bold text-primary">{{ number_format($summary['total_qty_sold']) }}</div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-bag-check"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Omzet Penjualan Produk</div>
                <div class="fs-5 fw-bold text-success">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-success-subtle text-success"><i class="bi bi-currency-dollar"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Produk Terlaris</div>
                <div class="fs-6 fw-bold text-truncate" style="max-width: 150px;" title="{{ $summary['best_seller'] }}">{{ $summary['best_seller'] }}</div>
              </div>
              <div class="icon-box bg-info-subtle text-info"><i class="bi bi-trophy"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Stok Menipis (&le;10)</div>
                <div class="fs-4 fw-bold text-warning">{{ number_format($summary['low_stock_count']) }}</div>
              </div>
              <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Chart -->
      <div class="card mb-4">
        <div class="card-header">
          <h3 class="card-title fw-semibold mb-0">Top 10 Produk Terlaris ({{ $startDate }} s/d {{ $endDate }})</h3>
        </div>
        <div class="card-body">
          @if ($chartLabels->isNotEmpty())
            <div style="height: 280px;"><canvas id="reportProdChart"></canvas></div>
          @else
            <div class="text-center text-body-secondary py-5">Belum ada penjualan produk pada periode ini.</div>
          @endif
        </div>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title fw-semibold mb-0">Performa Seluruh Produk ({{ $rows->count() }})</h3>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Produk</th>
                  <th>Kategori</th>
                  <th class="text-end">Harga</th>
                  <th class="text-center">Stok</th>
                  <th class="text-center">Qty Terjual</th>
                  <th class="text-end">Total Omzet</th>
                  <th class="text-end">Kontribusi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($rows as $row)
                  @php
                    $p = $row['product'];
                    $share = $summary['total_revenue'] > 0 ? round(($row['revenue'] / $summary['total_revenue']) * 100, 1) : 0;
                  @endphp
                  <tr>
                    <td>
                      <a href="{{ route('products.show', $p) }}" class="fw-semibold text-decoration-none">{{ $p->name }}</a>
                      <div class="small text-body-secondary"><code>{{ $p->sku ?: '-' }}</code></div>
                    </td>
                    <td>{{ $p->category?->name ?? '-' }}</td>
                    <td class="text-end">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td class="text-center">
                      <span class="badge text-bg-{{ $p->stock <= 0 ? 'danger' : ($p->stock <= 10 ? 'warning' : 'success') }}">
                        {{ $p->stock }}
                      </span>
                    </td>
                    <td class="text-center fw-semibold">{{ number_format($row['qty_sold']) }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                    <td class="text-end">
                      <span class="badge text-bg-light border">{{ $share }}%</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center py-4 text-body-secondary">Belum ada data produk.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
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
      const el = document.getElementById('reportProdChart');
      if (el && typeof Chart !== 'undefined' && @json($chartLabels->isNotEmpty())) {
        new Chart(el, {
          type: 'bar',
          data: {
            labels: @json($chartLabels),
            datasets: [{
              label: 'Qty Terjual',
              data: @json($chartQtys),
              backgroundColor: 'rgba(25, 135, 84, 0.78)',
              borderRadius: 6,
            }],
          },
          options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } },
          },
        });
      }
    });
  </script>
@endpush
