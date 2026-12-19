@extends('templates.layoutApp')

@section('title', 'Edit Member')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Edit Member</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Members</a></li>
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
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title fw-semibold mb-0">Perbarui Data: {{ $member->name }}</h3>
            </div>
            <form action="{{ route('members.update', $member) }}" method="POST">
              @csrf
              @method('PUT')
              <div class="card-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}" class="form-control @error('name') is-invalid @enderror" required />
                  </div>
                  <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" class="form-control @error('email') is-invalid @enderror" />
                  </div>
                  <div class="col-md-6">
                    <label for="phone" class="form-label">No. Telepon / WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $member->phone) }}" class="form-control @error('phone') is-invalid @enderror" />
                  </div>
                  <div class="col-md-6">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                      <option value="active" {{ old('status', $member->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                      <option value="inactive" {{ old('status', $member->status) === 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea id="address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $member->address) }}</textarea>
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
