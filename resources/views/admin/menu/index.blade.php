@extends('admin.layout')
@section('title', 'Menu')

@section('breadcrumb')
  <a href="{{ route('admin.menu.index') }}">Menu</a>
@endsection

@push('styles')
<style>
  .page-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 24px; gap: 12px; flex-wrap: wrap; }
  .page-header-left .title { font-size: 20px; font-weight: 800; color: var(--text-1); }
  .page-header-left .subtitle { font-size: 13px; color: var(--text-2); margin-top: 3px; }

  .menu-img {
    width: 48px; height: 48px;
    border-radius: var(--radius-sm);
    object-fit: cover;
    flex-shrink: 0;
  }
  .menu-img-placeholder {
    width: 48px; height: 48px;
    border-radius: var(--radius-sm);
    background: var(--brand-light);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .menu-name { font-size: 14px; font-weight: 700; color: var(--text-1); }
  .menu-desc { font-size: 12px; color: var(--text-3); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px; }

  .cat-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 10px;
    background: var(--surface-3);
    color: var(--text-2);
    border-radius: 20px;
    font-size: 12px; font-weight: 600;
  }

  .featured-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 10px;
    background: #FFFBEB; color: #92400E;
    border-radius: 20px; font-size: 12px; font-weight: 600;
    border: 1px solid #FCD34D;
  }

  .table-action-btn {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 12px;
    border-radius: var(--radius-sm);
    font-size: 12px; font-weight: 600;
    font-family: 'Inter', sans-serif;
    border: 1.5px solid var(--border);
    cursor: pointer; transition: all .15s;
    text-decoration: none;
    white-space: nowrap;
  }
  .table-action-btn:hover { text-decoration: none; }
  .btn-edit { background: var(--surface); color: var(--text-2); }
  .btn-edit:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-light); }
  .btn-del { background: var(--surface); color: var(--text-2); }
  .btn-del:hover { border-color: var(--red); color: var(--red); background: var(--red-light); }

  .empty-row td { text-align: center; padding: 48px; }
  .empty-row .empty-icon { font-size: 32px; margin-bottom: 8px; display: block; color: var(--text-3); }

  /* Search bar */
  .search-bar {
    display: flex; gap: 8px; align-items: center; padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: var(--surface-2);
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    flex-wrap: wrap;
  }
  .search-input {
    flex: 1; padding: 8px 14px 8px 36px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 13px; font-family: 'Inter', sans-serif;
    outline: none; background: var(--surface);
    transition: border-color .15s;
    position: relative;
  }
  .search-input:focus { border-color: var(--brand); }
  .search-wrap { position: relative; flex: 1; min-width: 160px; }
  .search-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--text-3); font-size: 14px; pointer-events: none; }

  .toggle-btn {
    position: relative; display: inline-flex; align-items: center;
    width: 36px; height: 20px; cursor: pointer;
  }
  .toggle-btn input { opacity: 0; width: 0; height: 0; }
  .toggle-slider {
    position: absolute; inset: 0;
    background: var(--border);
    border-radius: 20px;
    transition: .2s;
  }
  .toggle-slider::before {
    content: ''; position: absolute;
    width: 14px; height: 14px;
    left: 3px; top: 3px;
    background: white; border-radius: 50%;
    transition: .2s;
  }
  .toggle-btn input:checked + .toggle-slider { background: var(--green); }
  .toggle-btn input:checked + .toggle-slider::before { transform: translateX(16px); }

  /* ══════════════════════════════════
     RESPONSIVE
     ══════════════════════════════════ */

  /* Tablet ≤1024px */
  @media (max-width: 1024px) {
    .col-hide-md { display: none !important; }
    .menu-desc { max-width: 160px; }
    .search-bar { gap: 6px; }
    .search-bar select { min-width: 120px !important; }
  }

  /* Mobile ≤640px */
  @media (max-width: 640px) {
    .page-header { margin-bottom: 16px; }

    /* Search bar jadi vertikal */
    .search-bar { flex-direction: column; align-items: stretch; padding: 12px 14px; gap: 8px; }
    .search-wrap { width: 100%; }
    .search-bar select { width: 100% !important; min-width: 0 !important; }

    /* Tabel scroll horizontal */
    .table-wrap { -webkit-overflow-scrolling: touch; }
    table { font-size: 12px; }
    th, td { padding: 9px 10px !important; }

    .menu-img, .menu-img-placeholder { width: 38px; height: 38px; }
    .menu-name { font-size: 13px; }
    .menu-desc { max-width: 120px; font-size: 11px; }

    .table-action-btn { padding: 4px 8px; font-size: 11px; }

    /* Footer stats wrap */
    .menu-footer-stats { flex-wrap: wrap; gap: 8px !important; }
  }

  /* Extra small ≤400px */
  @media (max-width: 400px) {
    .content { padding: 12px !important; }
    .page-header { margin-bottom: 12px; }
  }
</style>
@endpush

@section('content')

{{-- Page header --}}
<div class="page-header">
  <div class="page-header-left">
    <!-- <div class="title">Manajemen Menu</div>
    <div class="subtitle">{{ $items->count() }} item terdaftar</div> -->
  </div>
  <a href="{{ route('admin.menu.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> Tambah Menu
  </a>
</div>

{{-- Table --}}
<div class="card">

  {{-- Search + filter bar --}}
  <div class="search-bar">
    <div class="search-wrap">
      <i class="bi bi-search search-icon"></i>
      <input type="text" class="search-input" id="menuSearch" placeholder="Cari nama menu..." oninput="filterTable()">
    </div>
    <select class="form-control" id="categoryFilter" style="width:auto;min-width:150px;padding:8px 12px;font-size:13px" onchange="filterTable()">
      <option value="">Semua Kategori</option>
      @foreach($items->pluck('category.name', 'category_id')->unique() as $catName)
        <option value="{{ $catName }}">{{ $catName }}</option>
      @endforeach
    </select>
    <select class="form-control" id="statusFilter" style="width:auto;min-width:140px;padding:8px 12px;font-size:13px" onchange="filterTable()">
      <option value="">Semua Status</option>
      <option value="tersedia">Tersedia</option>
      <option value="habis">Habis</option>
    </select>
  </div>

  <div class="table-wrap">
    <table id="menuTable">
      <thead>
        <tr>
          <th style="width:60px">Foto</th>
          <th>Nama Menu</th>
          <th class="col-hide-md">Kategori</th>
          <th>Harga</th>
          <th class="col-hide-md">Stok</th>
          <th>Status</th>
          <th class="col-hide-md">Unggulan</th>
          <th style="text-align:center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
        <tr data-name="{{ strtolower($item->name) }}"
            data-category="{{ $item->category->name }}"
            data-status="{{ $item->is_available ? 'tersedia' : 'habis' }}">

          {{-- Foto --}}
          <td>
            @if($item->image)
              <img src="{{ Storage::url($item->image) }}" class="menu-img">
            @else
              <div class="menu-img-placeholder">
                <i class="bi bi-egg-fried" style="color:var(--brand);font-size:20px"></i>
              </div>
            @endif
          </td>

          {{-- Nama --}}
          <td>
            <div class="menu-name">{{ $item->name }}</div>
            @if($item->description)
              <div class="menu-desc">{{ Str::limit($item->description, 55) }}</div>
            @endif
          </td>

          {{-- Kategori --}}
          <td class="col-hide-md">
            <span class="cat-badge">
              {{ $item->category->name }}
            </span>
          </td>

          {{-- Harga --}}
          <td>
            <span style="font-size:14px;font-weight:700">Rp {{ number_format($item->price,0,',','.') }}</span>
          </td>

          {{-- Stok --}}
          <td class="col-hide-md">
            @if($item->stock === null)
              <span style="font-size:13px;color:var(--text-3)">Tidak terbatas</span>
            @elseif($item->stock <= 5)
              <span style="font-size:13px;font-weight:700;color:var(--red)">{{ $item->stock }}</span>
            @else
              <span style="font-size:13px;font-weight:600">{{ $item->stock }}</span>
            @endif
          </td>

          {{-- Status --}}
          <td>
            @if($item->is_available)
              <span class="badge badge-paid">
                <i class="bi bi-check-circle-fill"></i> Tersedia
              </span>
            @else
              <span class="badge badge-cancelled">
                <i class="bi bi-x-circle-fill"></i> Habis
              </span>
            @endif
          </td>

          {{-- Unggulan --}}
          <td class="col-hide-md">
            @if($item->is_featured)
              <span class="featured-badge">
                <i class="bi bi-star-fill"></i> Unggulan
              </span>
            @else
              <span style="color:var(--text-3);font-size:13px">—</span>
            @endif
          </td>

          {{-- Aksi --}}
          <td>
            <div style="display:flex;gap:6px;justify-content:center">
              <a href="{{ route('admin.menu.edit', $item) }}" class="table-action-btn btn-edit">
                <i class="bi bi-pencil"></i> Edit
              </a>
            <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" id="delForm-{{ $item->id }}">
              @csrf @method('DELETE')
              <button type="button"
                      class="table-action-btn btn-del"
                      onclick="confirmDelete(this.closest('form'), '{{ addslashes($item->name) }}')">
                <i class="bi bi-trash"></i>
              </button>
            </form>
            </div>
          </td>
        </tr>
        @empty
        <tr class="empty-row">
          <td colspan="8">
            <i class="bi bi-journal-x empty-icon"></i>
            Belum ada menu.
            <a href="{{ route('admin.menu.create') }}" style="color:var(--brand);font-weight:600">Tambah sekarang</a>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Footer info --}}
  @if($items->count() > 0)
  <div class="menu-footer-stats" style="padding:12px 20px;border-top:1px solid var(--border);font-size:12px;color:var(--text-3);display:flex;gap:16px">
    <span><i class="bi bi-check-circle" style="color:var(--green)"></i> {{ $items->where('is_available', true)->count() }} tersedia</span>
    <span><i class="bi bi-x-circle" style="color:var(--red)"></i> {{ $items->where('is_available', false)->count() }} habis</span>
    <span><i class="bi bi-star" style="color:var(--yellow)"></i> {{ $items->where('is_featured', true)->count() }} unggulan</span>
  </div>
  @endif

</div>

@endsection

@push('scripts')
<script>
function filterTable() {
  const search   = document.getElementById('menuSearch').value.toLowerCase();
  const category = document.getElementById('categoryFilter').value;
  const status   = document.getElementById('statusFilter').value;
  const rows     = document.querySelectorAll('#menuTable tbody tr[data-name]');

  rows.forEach(row => {
    const name     = row.dataset.name ?? '';
    const cat      = row.dataset.category ?? '';
    const rowStatus= row.dataset.status ?? '';

    const matchSearch   = name.includes(search);
    const matchCategory = !category || cat === category;
    const matchStatus   = !status   || rowStatus === status;

    row.style.display = (matchSearch && matchCategory && matchStatus) ? '' : 'none';
  });
}
</script>
@endpush