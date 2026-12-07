@extends('admin.layout')
@section('title', 'Meja')

@section('breadcrumb')
  <a href="{{ route('admin.tables.index') }}">Meja</a>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<style>
  .page-header { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:1.5rem; gap:12px; flex-wrap:wrap; }
  .ph-title { font-size:18px; font-weight:500; color:var(--text-1); margin:0; }
  .ph-sub   { font-size:12px; color:var(--text-2); margin:3px 0 0; }

  .tables-grid { display:grid; grid-template-columns:300px 1fr; gap:16px; align-items:start; }
  @media(max-width:900px){ .tables-grid { grid-template-columns:1fr; } }

  .form-hint { font-size:11px; color:var(--text-3); margin-top:4px; display:flex; align-items:center; gap:4px; }

  .num-badge { width:28px; height:28px; background:var(--brand-light); border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:500; color:var(--brand); }
  .table-name { display:flex; align-items:center; gap:8px; }
  .table-icon { width:28px; height:28px; background:var(--surface); border:0.5px solid var(--border); border-radius:6px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
  .table-icon i { font-size:13px; color:var(--text-2); }
  .name-text { font-weight:500; font-size:13px; }

  .cap-cell { display:flex; align-items:center; gap:5px; font-size:12px; color:var(--text-2); }

  .act-btn {
    display:inline-flex; align-items:center; gap:4px;
    padding:4px 10px; border-radius:6px; font-size:11px;
    border:0.5px solid var(--border); background:transparent;
    cursor:pointer; color:var(--text-2); white-space:nowrap;
    transition:all .15s; font-family:inherit;
    text-decoration:none;
  }
  .act-btn:hover        { border-color:var(--blue);  color:var(--blue);  background:var(--blue-light); }
  .act-btn.del:hover    { border-color:var(--red);   color:var(--red);   background:var(--red-light); }
  .act-btn.qr:hover     { border-color:var(--brand); color:var(--brand); background:var(--brand-light); }

  .url-link { font-size:11px; color:var(--brand); text-decoration:none; display:inline-flex; align-items:center; gap:3px; }
  .url-link:hover { text-decoration:underline; }
  .act-group { display:flex; gap:5px; justify-content:center; }

  thead th { font-size:11px; font-weight:500; text-transform:uppercase; letter-spacing:.04em; }
</style>
@endpush

@section('content')
<div class="tables-grid">

  {{-- Form tambah meja --}}
  <div class="card">
    <div class="card-header"><span class="card-title">Tambah meja baru</span></div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.tables.store') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Nama meja *</label>
          <input type="text" name="name" class="form-control" placeholder="Contoh: Meja 1, Meja VIP" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nomor meja *</label>
          <input type="number" name="number" class="form-control" placeholder="1" min="1" required>
          <div class="form-hint">
            <i class="ti ti-info-circle"></i> Harus unik, digunakan untuk URL QR
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Kapasitas</label>
          <input type="number" name="capacity" class="form-control" value="4" min="1">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;display:flex;align-items:center;justify-content:center;gap:6px">
          <i class="ti ti-plus"></i> Tambah &amp; generate QR
        </button>
      </form>
    </div>
  </div>

  {{-- Daftar meja --}}
  <div class="card">
    <div class="card-header">
      <span class="card-title">Daftar meja</span>
      <span style="font-size:12px;color:var(--text-3)">{{ $tables->count() }} meja</span>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama meja</th>
            <th>Kapasitas</th>
            <th>Status</th>
            <th>QR code</th>
            <th>URL menu</th>
            <th style="text-align:center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tables as $table)
          <tr>
            <td><div class="num-badge">{{ $table->number }}</div></td>

            <td>
              <div class="table-name">
                <div class="table-icon"><i class="ti ti-layout-grid"></i></div>
                <span class="name-text">{{ $table->name }}</span>
              </div>
            </td>

            <td>
              <div class="cap-cell">
                <i class="ti ti-users"></i> {{ $table->capacity }} orang
              </div>
            </td>

            <td>
              @if($table->status === 'available')
                <span class="badge badge-paid">
                  <i class="ti ti-circle-check" style="font-size:11px"></i> Tersedia
                </span>
              @else
                <span class="badge badge-pending">
                  <i class="ti ti-clock" style="font-size:11px"></i> {{ ucfirst($table->status) }}
                </span>
              @endif
            </td>

            <td>
              @if($table->qr_code)
                <a href="{{ Storage::url($table->qr_code) }}" target="_blank" class="act-btn qr">
                  <i class="ti ti-qrcode"></i> Lihat QR
                </a>
              @else
                <span style="font-size:11px;color:var(--text-3);display:inline-flex;align-items:center;gap:3px">
                  <i class="ti ti-minus"></i> Belum ada
                </span>
              @endif
            </td>

            <td>
              <a href="{{ url('/menu?table=' . $table->number) }}" target="_blank" class="url-link">
                <i class="ti ti-external-link" style="font-size:11px"></i>
                /menu?table={{ $table->number }}
              </a>
            </td>

            <td>
              <div class="act-group">
                <form method="POST" action="{{ route('admin.tables.regenerate-qr', $table) }}">
                  @csrf
                  <button type="submit" class="act-btn" title="Generate ulang QR">
                    <i class="ti ti-refresh"></i> QR
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" id="delTableForm-{{ $table->id }}">
                  @csrf @method('DELETE')
                  <button type="button" class="act-btn del" title="Hapus meja"
                          onclick="confirmDelete(this.closest('form'), '{{ addslashes($table->name) }}')">
                    <i class="ti ti-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" style="text-align:center;padding:2.5rem;color:var(--text-3)">
              <i class="ti ti-layout-grid" style="font-size:28px;display:block;margin-bottom:8px"></i>
              Belum ada meja. Tambahkan meja di form sebelah kiri.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection