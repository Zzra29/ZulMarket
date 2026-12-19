@extends('templates.layoutApp')

@section('title', 'Members')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Master Data: Members</h1>
          <p class="text-body-secondary small mb-0">Kelola data pelanggan dan riwayat belanja member</p>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i>Tambah Member
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <!-- Summary strip -->
      <div class="row g-3 mb-3">
        <div class="col-sm-4">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Total Member</div>
                <div class="fs-4 fw-bold">{{ number_format($summary['total']) }}</div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-people"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Member Aktif</div>
                <div class="fs-4 fw-bold text-success">{{ number_format($summary['active']) }}</div>
              </div>
              <div class="icon-box bg-success-subtle text-success"><i class="bi bi-person-check"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Non-Aktif</div>
                <div class="fs-4 fw-bold text-secondary">{{ number_format($summary['inactive']) }}</div>
              </div>
              <div class="icon-box bg-secondary-subtle text-secondary"><i class="bi bi-person-dash"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <form action="{{ route('members.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
              <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input
                  type="search"
                  name="search"
                  value="{{ $search }}"
                  class="form-control"
                  placeholder="Cari nama, email, atau no. HP..."
                />
              </div>
            </div>
            <div class="col-md-3">
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
              </select>
            </div>
            <div class="col-auto d-flex gap-2">
              <button type="submit" class="btn btn-sm btn-primary">Filter</button>
              @if ($search !== '' || $status !== 'all')
                <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
              @endif
            </div>
          </form>
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-light">
                <tr>
                  <th style="width: 56px">#</th>
                  <th>Nama Member</th>
                  <th>Kontak</th>
                  <th>Alamat</th>
                  <th class="text-center">Transaksi</th>
                  <th class="text-end">Total Belanja</th>
                  <th class="text-center">Status</th>
                  <th class="text-end" style="width: 170px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($members as $member)
                  <tr>
                    <td class="text-body-secondary">{{ $members->firstItem() + $loop->index }}</td>
                    <td>
                      <a href="{{ route('members.show', $member) }}" class="fw-semibold text-decoration-none">
                        {{ $member->name }}
                      </a>
                      <div class="small text-body-secondary">Terdaftar {{ $member->created_at?->format('d M Y') }}</div>
                    </td>
                    <td>
                      <div class="small"><i class="bi bi-envelope me-1 text-body-secondary"></i>{{ $member->email ?: '-' }}</div>
                      <div class="small"><i class="bi bi-telephone me-1 text-body-secondary"></i>{{ $member->phone ?: '-' }}</div>
                    </td>
                    <td>
                      <span class="small text-body-secondary">{{ \Illuminate\Support\Str::limit($member->address ?: '-', 40) }}</span>
                    </td>
                    <td class="text-center">
                      <span class="badge text-bg-light border">{{ number_format($member->completed_orders_count) }}x</span>
                    </td>
                    <td class="text-end fw-semibold">
                      Rp {{ number_format((int) $member->total_spent, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                      <form action="{{ route('members.toggle-status', $member) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button
                          type="submit"
                          class="btn btn-sm {{ $member->status === 'active' ? 'btn-success' : 'btn-outline-secondary' }} btn-pill px-2 py-0"
                          title="Klik untuk ubah status"
                        >
                          {{ $member->status === 'active' ? 'Aktif' : 'Non-Aktif' }}
                        </button>
                      </form>
                    </td>
                    <td class="text-end">
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('members.show', $member) }}" class="btn btn-outline-info" title="Detail">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-primary" title="Edit">
                          <i class="bi bi-pencil"></i>
                        </a>
                        <button
                          type="button"
                          class="btn btn-outline-danger"
                          data-bs-toggle="modal"
                          data-bs-target="#globalDeleteModal"
                          data-delete-url="{{ route('members.destroy', $member) }}"
                          data-delete-name="member {{ $member->name }}"
                          title="Hapus"
                        >
                          <i class="bi bi-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center py-5 text-body-secondary">
                      <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                      Belum ada data member ditemukan.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        @if ($members->hasPages())
          <div class="card-footer d-flex justify-content-end">
            {{ $members->links('pagination::bootstrap-5') }}
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
