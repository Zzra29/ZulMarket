<!doctype html>
<html lang="id">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') | ZulMarket</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable.
        }

        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#0d6efd" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <link rel="preload" href="{{ asset('assets/css/adminlte.css') }}" as="style" />

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.css') }}" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
      .card {
        border-radius: 0.75rem;
        border: 1px solid var(--bs-border-color-translucent);
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
      }
      .card-header {
        background-color: transparent;
        border-bottom-color: var(--bs-border-color-translucent);
      }
      .stat-card {
        transition: transform 0.16s ease, box-shadow 0.16s ease;
      }
      .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
      }
      .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
      }
      .table > :not(caption) > * > * {
        vertical-align: middle;
      }
      .avatar-thumb {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 0.5rem;
      }
      .pos-product-card {
        cursor: pointer;
        transition: transform 0.14s ease, border-color 0.14s ease, box-shadow 0.14s ease;
      }
      .pos-product-card:hover:not(.pos-out-of-stock) {
        transform: translateY(-2px);
        border-color: var(--bs-primary) !important;
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.14);
      }
      .pos-product-card.pos-out-of-stock {
        opacity: 0.55;
        cursor: not-allowed;
      }
      .btn-pill {
        border-radius: 999px;
      }
      @media print {
        .app-header,
        .app-sidebar,
        .app-footer,
        .no-print {
          display: none !important;
        }
        .app-main {
          margin: 0 !important;
          padding: 0 !important;
        }
        .card {
          box-shadow: none !important;
          border: 1px solid #dee2e6 !important;
        }
      }
    </style>

    @stack('styles')
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      @include('templates.nav')
      <!--begin::App Main-->
      <main class="app-main">
        @if (session('success') || session('error') || session('warning') || $errors->any())
          <div class="container-fluid pt-3 no-print">
            @if (session('success'))
              <div class="alert alert-success alert-dismissible fade show shadow-sm mb-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif
            @if (session('error'))
              <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-0 mt-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif
            @if (session('warning'))
              <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-0 mt-2" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif
            @if ($errors->any())
              <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-0 mt-2" role="alert">
                <div class="fw-semibold mb-1">
                  <i class="bi bi-exclamation-octagon-fill me-2"></i>Terjadi kesalahan validasi:
                </div>
                <ul class="mb-0 ps-3 small">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif
          </div>
        @endif

        @yield('content')
      </main>
      <!--end::App Main-->
      @include('templates.footer')
