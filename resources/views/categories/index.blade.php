@extends('templates.layoutApp')

@section('title', 'Categories')

@section('content')
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-semibold">Master Data: Categories</h1>
          <p class="text-body-secondary small mb-0">Kelompokkan produk agar mudah dicari dan difilter di kasir</p>
        </div>
        <div class="col-sm-6 d-flex justify-content-sm-end gap-2">
          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card mb-3">
        <div class="card-body py-3">
          <form action="{{ route('categories.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
              <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau deskripsi kategori..." />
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
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
              @endif
            </div>
          </form>
        </div>
      </div>

      <div class="row g-3">
        @forelse ($categories as $category)
          <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="card stat-card h-100">
              <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-start justify-content-between mb-3">
                  <div class="icon-box bg-{{ $category->color }}-subtle text-{{ $category->color }}">
                    <i class="bi {{ $category->icon }}"></i>
                  </div>
                  <span class="badge text-bg-{{ $category->is_active ? 'success' : 'secondary' }}">
                    {{ $category->is_active ? 'Aktif' : 'Non-Aktif' }}
                  </span>
                </div>

                <h2 class="h5 fw-bold mb-1">
                  <a href="{{ route('categories.show', $category) }}" class="text-decoration-none text-body">
                    {{ $category->name }}
                  </a>
                </h2>
                <p class="text-body-secondary small flex-grow-1 mb-3">
                  {{ $category->description ?: 'Tidak ada deskripsi kategori.' }}
                </p>

                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                  <span class="badge text-bg-light border">
                    <i class="bi bi-box-seam me-1"></i>{{ $category->products_count }} Produk
                  </span>
                  <div class="btn-group btn-group-sm">
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-info" title="Detail">
                      <i class="bi bi-eye"></i>
                    </a>
                    <button
                      type="button"
                      class="btn btn-outline-primary btn-edit-category"
                      data-bs-toggle="modal"
                      data-bs-target="#editCategoryModal"
                      data-action="{{ route('categories.update', $category) }}"
                      data-name="{{ $category->name }}"
                      data-description="{{ $category->description }}"
                      data-icon="{{ $category->icon }}"
                      data-color="{{ $category->color }}"
                      data-active="{{ $category->is_active ? '1' : '0' }}"
                      title="Edit"
                    >
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#globalDeleteModal"
                      data-delete-url="{{ route('categories.destroy', $category) }}"
                      data-delete-name="kategori {{ $category->name }}"
                      title="Hapus"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="card">
              <div class="card-body text-center py-5 text-body-secondary">
                <i class="bi bi-tags fs-1 d-block mb-2 opacity-50"></i>
                Belum ada kategori ditemukan. Klik <strong>Tambah Kategori</strong> untuk membuat baru.
              </div>
            </div>
          </div>
        @endforelse
      </div>

      @if ($categories->hasPages())
        <div class="mt-3 d-flex justify-content-end">
          {{ $categories->links('pagination::bootstrap-5') }}
        </div>
      @endif
    </div>
  </div>

  <!-- Create Category Modal -->
  <div class="modal fade" id="createCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="{{ route('categories.store') }}" method="POST">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title fw-semibold"><i class="bi bi-tag me-2 text-primary"></i>Tambah Kategori</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="createCatName" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
              <input type="text" id="createCatName" name="name" class="form-control" required placeholder="Contoh: Minuman Dingin" />
            </div>
            <div class="row g-3 mb-3">
              <div class="col-6">
                <label for="createCatIcon" class="form-label">Ikon</label>
                <select id="createCatIcon" name="icon" class="form-select">
                  @foreach ($options['icons'] as $icon)
                    <option value="{{ $icon }}">{{ str_replace('bi-', '', $icon) }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-6">
                <label for="createCatColor" class="form-label">Warna Badge</label>
                <select id="createCatColor" name="color" class="form-select">
                  @foreach ($options['colors'] as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label for="createCatDesc" class="form-label">Deskripsi</label>
              <textarea id="createCatDesc" name="description" rows="2" class="form-control" placeholder="Deskripsi singkat kategori..."></textarea>
            </div>
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="createCatActive" name="is_active" value="1" checked />
              <label class="form-check-label" for="createCatActive">Kategori Aktif</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Category Modal -->
  <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="editCategoryForm" action="" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title fw-semibold"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Kategori</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="editCatName" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
              <input type="text" id="editCatName" name="name" class="form-control" required />
            </div>
            <div class="row g-3 mb-3">
              <div class="col-6">
                <label for="editCatIcon" class="form-label">Ikon</label>
                <select id="editCatIcon" name="icon" class="form-select">
                  @foreach ($options['icons'] as $icon)
                    <option value="{{ $icon }}">{{ str_replace('bi-', '', $icon) }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-6">
                <label for="editCatColor" class="form-label">Warna Badge</label>
                <select id="editCatColor" name="color" class="form-select">
                  @foreach ($options['colors'] as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label for="editCatDesc" class="form-label">Deskripsi</label>
              <textarea id="editCatDesc" name="description" rows="2" class="form-control"></textarea>
            </div>
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="editCatActive" name="is_active" value="1" />
              <label class="form-check-label" for="editCatActive">Kategori Aktif</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.querySelectorAll('.btn-edit-category').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.getElementById('editCategoryForm').action = btn.dataset.action;
        document.getElementById('editCatName').value = btn.dataset.name || '';
        document.getElementById('editCatDesc').value = btn.dataset.description || '';
        document.getElementById('editCatIcon').value = btn.dataset.icon || 'bi-tag';
        document.getElementById('editCatColor').value = btn.dataset.color || 'primary';
        document.getElementById('editCatActive').checked = btn.dataset.active === '1';
      });
    });
  </script>
@endpush
