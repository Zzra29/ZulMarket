@extends('templates.layoutApp')

@section('title', 'Edit Produk')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Edit Produk</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title fw-semibold mb-0">Perbarui Produk: {{ $product->name }}</h3>
              </div>
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-8">
                    <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required />
                  </div>
                  <div class="col-md-4">
                    <label for="sku" class="form-label">SKU / Kode</label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control @error('sku') is-invalid @enderror" />
                  </div>
                  <div class="col-md-4">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                      <option value="">-- Pilih Kategori --</option>
                      @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                          {{ $category->name }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label for="price" class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" required />
                  </div>
                  <div class="col-md-4">
                    <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock) }}" class="form-control @error('stock') is-invalid @enderror" required />
                  </div>
                  <div class="col-12">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title fw-semibold mb-0">Gambar &amp; Status</h3>
              </div>
              <div class="card-body">
                <div class="mb-3 text-center">
                  <div class="border rounded bg-body-tertiary d-flex align-items-center justify-content-center overflow-hidden mx-auto" style="height: 200px;">
                    @if ($product->image_url)
                      <img id="productImagePreview" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover" />
                    @else
                      <img id="productImagePreview" src="" alt="Preview" class="w-100 h-100 object-fit-cover d-none" />
                      <div id="productImagePlaceholder" class="text-body-secondary">
                        <i class="bi bi-image fs-1 d-block mb-1 opacity-50"></i>
                        <span class="small">Belum ada gambar</span>
                      </div>
                    @endif
                  </div>
                </div>
                <div class="mb-3">
                  <label for="image" class="form-label">Ganti Gambar</label>
                  <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" />
                </div>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} />
                  <label class="form-check-label" for="is_active">Tampilkan produk di POS Kasir</label>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.getElementById('image')?.addEventListener('change', function (e) {
      const file = e.target.files?.[0];
      const preview = document.getElementById('productImagePreview');
      const placeholder = document.getElementById('productImagePlaceholder');
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function (ev) {
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
        if (placeholder) placeholder.classList.add('d-none');
      };
      reader.readAsDataURL(file);
    });
  </script>
@endpush
