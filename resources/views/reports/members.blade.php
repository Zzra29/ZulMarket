@extends('templates.layoutApp')

@section('title', 'Laporan Member')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Reports: Members</h1>
          <p class="text-body-secondary small mb-0">Aktivitas belanja member dan pelanggan paling loyal</p>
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
          <form action="{{ route('reports.members') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
              <label class="form-label small mb-1">Dari Tanggal</label>
              <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-3">
              <label class="form-label small mb-1">Sampai Tanggal</label>
              <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" />
            </div>
            <div class="col-md-3">
              <label class="form-label small mb-1">Status Member</label>
              <select name="status" class="form-select form-select-sm">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
              </select>
            </div>
            <div class="col-auto d-flex gap-1">
              <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
              <a href="{{ route('reports.members') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                <div class="text-body-secondary small">Total Member</div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total_members']) }}</div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-people"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Member Bertransaksi</div>
                <div class="fs-4 fw-bold text-success">{{ number_format($summary['active_buyers']) }}</div>
              </div>
              <div class="icon-box bg-success-subtle text-success"><i class="bi bi-bag-heart"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Total Belanja Member</div>
                <div class="fs-5 fw-bold text-primary">Rp {{ number_format($summary['total_spent'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-info-subtle text-info"><i class="bi bi-wallet2"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Rata-rata / Member</div>
                <div class="fs-5 fw-bold">Rp {{ number_format($summary['avg_spent'], 0, ',', '.') }}</div>
              </div>
              <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-bar-chart"></i></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Chart -->
      <div class="card mb-4">
        <div class="card-header">
          <h3 class="card-title fw-semibold mb-0">Top Member Berdasarkan Total Belanja ({{ $startDate }} s/d {{ $endDate }})</h3>
        </div>
        <div class="card-body">
          @if ($chartLabels->isNotEmpty())
            <div style="height: 260px;"><canvas id="reportMemChart"></canvas></div>
          @else
            <div class="text-center text-body-secondary py-5">Belum ada transaksi member pada periode ini.</div>
          @endif
        </div>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title fw-semibold mb-0">Rekap Aktivitas Member ({{ $rows->count() }})</h3>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th>Nama Member</th>
                  <th>Kontak</th>
                  <th class="text-center">Status</th>
                  <th class="text-center">Transaksi</th>
                  <th class="text-center">Total Item</th>
                  <th class="text-end">Total Belanja</th>
                  <th>Transaksi Terakhir</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($rows as $row)
                  @php($m = $row['member'])
                  <tr>
                    <td>
                      <a href="{{ route('members.show', $m) }}" class="fw-semibold text-decoration-none">{{ $m->name }}</a>
                    </td>
                    <td class="small text-body-secondary">
                      {{ $m->phone ?: ($m->email ?: '-') }}
                    </td>
                    <td class="text-center">
                      <span class="badge text-bg-{{ $m->status === 'active' ? 'success' : 'secondary' }}">
                        {{ $m->status === 'active' ? 'Aktif' : 'Non-Aktif' }}
                      </span>
                    </td>
                    <td class="text-center fw-semibold">{{ number_format($row['order_count']) }}x</td>
                    <td class="text-center">{{ number_format($row['total_items']) }}</td>
                    <td class="text-end fw-semibold text-primary">Rp {{ number_format($row['total_spent'], 0, ',', '.') }}</td>
                    <td class="small text-body-secondary">{{ $row['last_order_at']?->format('d M Y H:i') ?? '-' }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center py-4 text-body-secondary">Belum ada data member.</td>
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
      const el = document.getElementById('reportMemChart');
      if (el && typeof Chart !== 'undefined' && @json($chartLabels->isNotEmpty())) {
        new Chart(el, {
          type: 'bar',
          data: {
            labels: @json($chartLabels),
            datasets: [{
              label: 'Total Belanja (Rp)',
              data: @json($chartSpends),
              backgroundColor: 'rgba(13, 110, 253, 0.78)',
              borderRadius: 6,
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
    });
  </script>
@endpush
