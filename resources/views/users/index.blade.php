@extends('templates.layoutApp')

@section('title', 'Users')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Master Data: Users</h1>
          <p class="text-body-secondary small mb-0">Kelola akun Administrator dan Kasir toko</p>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i>Tambah User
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
                <div class="text-body-secondary small">Total User</div>
                <div class="fs-4 fw-bold">{{ $summary['total'] }}</div>
              </div>
              <div class="icon-box bg-primary-subtle text-primary"><i class="bi bi-people"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Administrator</div>
                <div class="fs-4 fw-bold text-primary">{{ $summary['admins'] }}</div>
              </div>
              <div class="icon-box bg-info-subtle text-info"><i class="bi bi-shield-lock"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">Kasir</div>
                <div class="fs-4 fw-bold text-success">{{ $summary['kasirs'] }}</div>
              </div>
              <div class="icon-box bg-success-subtle text-success"><i class="bi bi-person-badge"></i></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-3">
          <div class="card stat-card">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
              <div>
                <div class="text-body-secondary small">User Aktif</div>
                <div class="fs-4 fw-bold">{{ $summary['active'] }}</div>
              </div>
              <div class="icon-box bg-warning-subtle text-warning"><i class="bi bi-person-check"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
              <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama, email, atau no. HP..." />
              </div>
            </div>
            <div class="col-md-3">
              <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $role === 'all' ? 'selected' : '' }}>Semua Role</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="kasir" {{ $role === 'kasir' ? 'selected' : '' }}>Kasir</option>
              </select>
            </div>
            <div class="col-auto d-flex gap-2">
              <button type="submit" class="btn btn-sm btn-primary">Filter</button>
              @if ($search !== '' || $role !== 'all')
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                  <th>Pengguna</th>
                  <th>Role</th>
                  <th>Telepon</th>
                  <th class="text-center">Transaksi</th>
                  <th class="text-center">Status</th>
                  <th class="text-end" style="width: 170px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($users as $user)
                  <tr>
                    <td class="text-body-secondary">{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover border" width="36" height="36" />
                        <div>
                          <a href="{{ route('users.show', $user) }}" class="fw-semibold text-decoration-none">
                            {{ $user->name }}
                          </a>
                          @if ($user->id === auth()->id())
                            <span class="badge text-bg-info ms-1">Anda</span>
                          @endif
                          <div class="small text-body-secondary">{{ $user->email }}</div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span class="badge text-bg-{{ $user->isAdmin() ? 'primary' : 'secondary' }}">
                        {{ ucfirst($user->role) }}
                      </span>
                    </td>
                    <td>{{ $user->phone ?: '-' }}</td>
                    <td class="text-center">
                      <span class="badge text-bg-light border">{{ number_format($user->completed_orders_count) }}x</span>
                    </td>
                    <td class="text-center">
                      <span class="badge text-bg-{{ $user->is_active ? 'success' : 'danger' }}">
                        {{ $user->is_active ? 'Aktif' : 'Non-Aktif' }}
                      </span>
                    </td>
                    <td class="text-end">
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-info" title="Detail">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-primary" title="Edit">
                          <i class="bi bi-pencil"></i>
                        </a>
                        @if ($user->id !== auth()->id())
                          <button
                            type="button"
                            class="btn btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#globalDeleteModal"
                            data-delete-url="{{ route('users.destroy', $user) }}"
                            data-delete-name="user {{ $user->name }}"
                            title="Hapus"
                          >
                            <i class="bi bi-trash"></i>
                          </button>
                        @endif
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center py-5 text-body-secondary">Belum ada user ditemukan.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        @if ($users->hasPages())
          <div class="card-footer d-flex justify-content-end">
            {{ $users->links('pagination::bootstrap-5') }}
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
