@extends('templates.layoutApp')

@section('title', 'Profil Saya')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Profil Pengguna</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Profile</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card text-center h-100">
            <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center">
              <img
                src="{{ $user->avatar_url }}"
                alt="{{ $user->name }}"
                id="profileAvatarPreview"
                class="rounded-circle shadow-sm object-fit-cover mb-3"
                width="112"
                height="112"
              />
              <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
              <p class="text-body-secondary small mb-2">{{ $user->email }}</p>
              <span class="badge text-bg-{{ $user->isAdmin() ? 'primary' : 'info' }} px-3 py-2 mb-4">
                <i class="bi bi-shield-check me-1"></i>{{ ucfirst($user->role) }}
              </span>

              <div class="row w-100 g-2 border-top pt-3">
                <div class="col-6">
                  <div class="p-2 rounded bg-body-tertiary">
                    <div class="text-body-secondary small">Transaksi</div>
                    <div class="fs-5 fw-bold">{{ number_format($stats['orders_count']) }}</div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="p-2 rounded bg-body-tertiary">
                    <div class="text-body-secondary small">Total Omzet</div>
                    <div class="fs-6 fw-bold text-success">Rp {{ number_format($stats['orders_total'], 0, ',', '.') }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="card mb-4">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">
                <i class="bi bi-person-lines-fill me-2 text-primary"></i>Informasi Akun
              </h3>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input
                      type="text"
                      id="name"
                      name="name"
                      value="{{ old('name', $user->name) }}"
                      class="form-control @error('name') is-invalid @enderror"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input
                      type="email"
                      id="email"
                      name="email"
                      value="{{ old('email', $user->email) }}"
                      class="form-control @error('email') is-invalid @enderror"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="phone" class="form-label">No. Telepon</label>
                    <input
                      type="text"
                      id="phone"
                      name="phone"
                      value="{{ old('phone', $user->phone) }}"
                      class="form-control @error('phone') is-invalid @enderror"
                      placeholder="08xxxxxxxxxx"
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="avatar" class="form-label">Foto Profil</label>
                    <input
                      type="file"
                      id="avatar"
                      name="avatar"
                      accept="image/*"
                      class="form-control @error('avatar') is-invalid @enderror"
                    />
                    <div class="form-text">Format JPG, PNG, WebP (maks. 2MB).</div>
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save me-1"></i>Simpan Profil
                </button>
              </div>
            </form>
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">
                <i class="bi bi-key-fill me-2 text-warning"></i>Ubah Password
              </h3>
            </div>
            <form action="{{ route('profile.password') }}" method="POST">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-4">
                    <label for="current_password" class="form-label">Password Saat Ini</label>
                    <input
                      type="password"
                      id="current_password"
                      name="current_password"
                      class="form-control @error('current_password') is-invalid @enderror"
                      required
                    />
                  </div>
                  <div class="col-md-4">
                    <label for="password" class="form-label">Password Baru</label>
                    <input
                      type="password"
                      id="password"
                      name="password"
                      class="form-control @error('password') is-invalid @enderror"
                      required
                    />
                  </div>
                  <div class="col-md-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input
                      type="password"
                      id="password_confirmation"
                      name="password_confirmation"
                      class="form-control"
                      required
                    />
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-warning">
                  <i class="bi bi-shield-lock me-1"></i>Perbarui Password
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.getElementById('avatar')?.addEventListener('change', function (e) {
      const file = e.target.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function (ev) {
        document.getElementById('profileAvatarPreview').src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  </script>
@endpush
