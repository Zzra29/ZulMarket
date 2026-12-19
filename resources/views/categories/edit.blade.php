@extends('templates.layoutApp')

@section('title', 'Edit Kategori')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Edit Kategori</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Perbarui Kategori: {{ $category->name }}</h3>
            </div>
            <form action="{{ route('categories.update', $category) }}" method="POST">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="mb-3">
                  <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                  <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control" required />
                </div>
                <div class="row g-3 mb-3">
                  <div class="col-md-6">
                    <label for="icon" class="form-label">Ikon</label>
                    <select id="icon" name="icon" class="form-select">
                      @foreach ($options['icons'] as $icon)
                        <option value="{{ $icon }}" {{ old('icon', $category->icon) === $icon ? 'selected' : '' }}>{{ str_replace('bi-', '', $icon) }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label for="color" class="form-label">Warna</label>
                    <select id="color" name="color" class="form-select">
                      @foreach ($options['colors'] as $key => $label)
                        <option value="{{ $key }}" {{ old('color', $category->color) === $key ? 'selected' : '' }}>{{ $label }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="description" class="form-label">Deskripsi</label>
                  <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
                </div>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} />
                  <label class="form-check-label" for="is_active">Kategori Aktif</label>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
