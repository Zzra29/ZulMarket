<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login | ZulMarket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script>
      (() => {
        'use strict';
        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {}
        const resolved = stored === 'dark' || stored === 'light'
          ? stored
          : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', resolved);
      })();
    </script>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.css') }}" />
    <style>
      .login-page {
        min-height: 100vh;
      }
      .login-box {
        width: 100%;
        max-width: 420px;
      }
      .card {
        border-radius: 0.9rem;
        border: 1px solid var(--bs-border-color-translucent);
      }
    </style>
  </head>
  <body class="login-page bg-body-tertiary d-flex align-items-center justify-content-center p-3">
    <div class="login-box">
      <div class="text-center mb-3">
        <img
          src="{{ asset('assets/assets/img/Zz.png') }}"
          alt="ZulMarket Logo"
          width="64"
          height="64"
          class="rounded-3 shadow-sm mb-2 object-fit-cover"
        />
        <h1 class="h3 fw-bold mb-0">ZulMarket<span class="text-primary">Zzz</span></h1>
        <p class="text-body-secondary small mb-0">Point of Sale &amp; Inventory Management</p>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h2 class="h5 fw-semibold mb-1 text-center">Masuk ke Dashboard</h2>
          <p class="text-body-secondary small text-center mb-4">
            Silakan login menggunakan akun petugas Anda
          </p>

          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show small" role="alert">
              <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger small" role="alert">
              <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
          @endif

          <form action="{{ route('login.attempt') }}" method="POST" id="loginForm">
            @csrf

            <div class="mb-3">
              <label for="email" class="form-label small fw-semibold">Email</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input
                  type="email"
                  name="email"
                  id="email"
                  value="{{ old('email') }}"
                  class="form-control @error('email') is-invalid @enderror"
                  placeholder="admin@zulmarket.com"
                  required
                  autofocus
                />
              </div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label small fw-semibold">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input
                  type="password"
                  name="password"
                  id="password"
                  class="form-control @error('password') is-invalid @enderror"
                  placeholder="Masukkan password"
                  required
                />
                <button
                  type="button"
                  class="btn btn-outline-secondary"
                  id="togglePasswordBtn"
                  aria-label="Tampilkan password"
                >
                  <i class="bi bi-eye" id="togglePasswordIcon"></i>
                </button>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="form-check">
                <input
                  class="form-check-input"
                  type="checkbox"
                  name="remember"
                  id="remember"
                  value="1"
                  {{ old('remember') ? 'checked' : '' }}
                />
                <label class="form-check-label small" for="remember">Ingat saya</label>
              </div>
            </div>

            <div class="d-grid mb-3">
              <button type="submit" class="btn btn-primary fw-semibold py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
              </button>
            </div>
          </form>

          <div class="border-top pt-3">
            <div class="text-center text-body-secondary small mb-2">Akses cepat akun demo:</div>
            <div class="d-flex gap-2">
              <button
                type="button"
                class="btn btn-sm btn-outline-primary flex-fill"
                onclick="fillDemo('admin@zulmarket.com', 'password')"
              >
                <i class="bi bi-shield-check me-1"></i>Demo Admin
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary flex-fill"
                onclick="fillDemo('kasir@zulmarket.com', 'password')"
              >
                <i class="bi bi-person-badge me-1"></i>Demo Kasir
              </button>
            </div>
          </div>
        </div>
      </div>

      <p class="text-center text-body-secondary small mt-3 mb-0">
        &copy; {{ date('Y') }} ZulMarket &middot; PPLG-RPL 3
      </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script>
      function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
      }

      document.getElementById('togglePasswordBtn')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
      });
    </script>
  </body>
</html>
