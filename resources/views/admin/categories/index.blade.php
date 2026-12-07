@extends('admin.layout')
@section('title', 'Kategori')

@section('breadcrumb')
  <a href="{{ route('admin.categories.index') }}">Kategori Menu</a>
@endsection

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════════
   Semua class pakai prefix "cat-" agar tidak bentrok Bootstrap
   ═══════════════════════════════════════════════════════════ */

/* ── Icon Picker ── */
.cat-picker-wrap { position: relative; }

.cat-picker-btn {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
  padding: 9px 14px !important;
  border: 1.5px solid #E5E7EB !important;
  border-radius: 8px !important;
  background: #F9FAFB !important;
  cursor: pointer !important;
  width: 100% !important;
  font-family: 'Inter', sans-serif !important;
  font-size: 14px !important;
  color: #111827 !important;
  transition: border-color .15s !important;
  text-align: left !important;
  box-shadow: none !important;
}
.cat-picker-btn:hover { border-color: #FF6B35 !important; }
.cat-picker-btn .cat-pi { font-size: 20px; color: #FF6B35; flex-shrink: 0; }
.cat-picker-btn .cat-ph { color: #9CA3AF; }

.cat-picker-dropdown {
  display: none;
  position: absolute;
  top: calc(100% + 6px);
  left: 0; right: 0;
  background: #FFFFFF;
  border: 1.5px solid #E5E7EB;
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0,0,0,.15);
  z-index: 1050;
  padding: 12px;
}
.cat-picker-dropdown.is-open { display: block; }

.cat-ip-search {
  width: 100% !important;
  padding: 8px 12px !important;
  border: 1.5px solid #E5E7EB !important;
  border-radius: 8px !important;
  font-size: 13px !important;
  font-family: 'Inter', sans-serif !important;
  outline: none !important;
  background: #F9FAFB !important;
  color: #111827 !important;
  margin-bottom: 10px !important;
  box-sizing: border-box !important;
  box-shadow: none !important;
}
.cat-ip-search:focus { border-color: #FF6B35 !important; background: #fff !important; }

/* ── Tombol aksi kategori: netral default, berwarna saat hover ── */
.cat-action-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 5px 9px;
  border-radius: 6px;
  cursor: pointer;
  background: #F9FAFB;
  border: 1px solid #E5E7EB;
  color: #6B7280;
  transition: all .15s;
}
.cat-action-btn.edit:hover {
  background: #EFF6FF;
  color: #1D4ED8;
  border-color: #BFDBFE;
}
.cat-action-btn.delete:hover {
  background: #FEF2F2;
  color: #991B1B;
  border-color: #FECACA;
}

.cat-ip-grid {
  display: grid;
  grid-template-columns: repeat(8, 1fr);
  gap: 4px;
  max-height: 200px;
  overflow-y: auto;
}
.cat-ip-item {
  width: 100%;
  aspect-ratio: 1;
  border: none !important;
  background: transparent !important;
  border-radius: 8px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  color: #374151;
  transition: background .12s, color .12s;
  padding: 0 !important;
  box-shadow: none !important;
}
.cat-ip-item:hover { background: #FFF4F0 !important; color: #FF6B35 !important; }
.cat-ip-item.is-selected { background: #FF6B35 !important; color: #fff !important; }

/* ── Icon badge tabel ── */
.cat-icon-badge {
  width: 36px; height: 36px;
  border-radius: 9px;
  background: #F3F4F6;
  border: 1px solid #E5E7EB;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; color: #374151;
}

/* ── Overlay + dialog ── */
.cat-overlay {
  display: none;
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,.5);
  z-index: 1060;
  align-items: center;
  justify-content: center;
}
.cat-overlay.is-open { display: flex !important; }

.cat-dialog {
  background: #FFFFFF;
  border-radius: 14px;
  padding: 28px;
  width: 90%;
  max-width: 460px;
  position: relative;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0,0,0,.25);
  color: #111827;
}

.cat-dialog-title {
  font-size: 16px;
  font-weight: 700;
  color: #111827;
  margin: 0 0 20px 0;
  padding-right: 36px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.cat-close-btn {
  position: absolute;
  top: 14px; right: 14px;
  width: 32px; height: 32px;
  background: #F3F4F6 !important;
  border: none !important;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  color: #374151 !important;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 !important;
  line-height: 1;
  box-shadow: none !important;
  transition: background .12s;
}
.cat-close-btn:hover { background: #FEE2E2 !important; color: #EF4444 !important; }

.cat-field { margin-bottom: 16px; }
.cat-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: #374151;
  margin-bottom: 6px;
}
.cat-input {
  width: 100% !important;
  padding: 9px 12px !important;
  border: 1.5px solid #E5E7EB !important;
  border-radius: 8px !important;
  background: #FFFFFF !important;
  color: #111827 !important;
  font-size: 14px !important;
  font-family: 'Inter', sans-serif !important;
  outline: none !important;
  box-shadow: none !important;
  transition: border-color .15s;
}
.cat-input:focus { border-color: #FF6B35 !important; }

.cat-check-row {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px;
  background: #F9FAFB;
  border-radius: 8px;
  border: 1px solid #E5E7EB;
}
.cat-check-row input[type="checkbox"] {
  width: 16px; height: 16px;
  cursor: pointer;
  accent-color: #FF6B35;
  flex-shrink: 0;
}

.cat-dialog-footer {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}
.cat-btn-save {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  padding: 9px 20px !important;
  background: var(--brand, #FF6B35) !important;
  color: #fff !important;
  border: none !important;
  border-radius: 6px !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  white-space: nowrap !important;
  box-shadow: none !important;
}
.cat-btn-save:hover { background: var(--brand-dark, #E85A24) !important; }
.cat-btn-cancel {
  display: inline-flex !important;
  align-items: center !important;
  padding: 9px 16px !important;
  background: #F3F4F6 !important;
  color: #374151 !important;
  border: 1.5px solid #E5E7EB !important;
  border-radius: 6px !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  white-space: nowrap !important;
  box-shadow: none !important;
}
.cat-btn-cancel:hover { background: #E5E7EB !important; }

.cat-err { font-size: 12px; color: #EF4444; margin-top: 4px; }

/* ══════════════════════════════════
   RESPONSIVE
   ══════════════════════════════════ */

/* Layout grid utama */
.cat-main-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  align-items: start;
}

/* Tablet ≤900px — form di atas, tabel di bawah */
@media (max-width: 900px) {
  .cat-main-grid {
    grid-template-columns: 1fr;
  }
}

/* Mobile ≤640px */
@media (max-width: 640px) {
  .cat-dialog {
    padding: 20px 16px;
    width: 95%;
  }
  .cat-ip-grid {
    grid-template-columns: repeat(6, 1fr);
  }
  .cat-dialog-footer {
    flex-direction: column;
  }
  .cat-btn-save, .cat-btn-cancel {
    width: 100% !important;
    justify-content: center !important;
  }
  th, td { padding: 9px 10px !important; }
}

/* Extra small ≤400px */
@media (max-width: 400px) {
  .content { padding: 12px !important; }
  .cat-ip-grid { grid-template-columns: repeat(5, 1fr); }
}
</style>
@endpush

@section('content')
<div class="cat-main-grid">

  {{-- ── Form Tambah ── --}}
  <div class="card">
    <div class="card-header"><span class="card-title">Tambah Kategori</span></div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <input type="hidden" name="icon" id="icon-value" value="{{ old('icon','') }}">

        {{-- Icon --}}
        <div style="margin-bottom:18px">
          <label class="form-label">Icon</label>
          <div class="cat-picker-wrap" id="picker-wrap">
            <button type="button" class="cat-picker-btn"
                    onclick="catTogglePicker('icon-dd','ip-search','ip-grid','icon-value','pi0','pl0')">
              @if(old('icon'))
                <i id="pi0" class="cat-pi ti ti-{{ old('icon') }}"></i>
                <span id="pl0">{{ old('icon') }}</span>
              @else
                <i id="pi0" class="cat-pi ti" style="display:none"></i>
                <span id="pl0" class="cat-ph">Pilih icon...</span>
              @endif
              <i class="ti ti-chevron-down" style="margin-left:auto;font-size:13px;color:#9CA3AF"></i>
            </button>
            <div class="cat-picker-dropdown" id="icon-dd">
              <input type="text" class="cat-ip-search" id="ip-search" placeholder="Cari icon..."
                     oninput="catFilter(this.value,'ip-grid','icon-value','pi0','pl0')">
              <div class="cat-ip-grid" id="ip-grid"></div>
            </div>
          </div>
          @error('icon')<div class="cat-err">{{ $message }}</div>@enderror
          <div style="font-size:11px;color:#9CA3AF;margin-top:4px">
            Dari <a href="https://tabler.io/icons" target="_blank" style="color:var(--brand,#FF6B35)">Tabler Icons</a>
          </div>
        </div>

        {{-- Nama --}}
        <div style="margin-bottom:18px">
          <label class="form-label">Nama Kategori *</label>
          <input type="text" name="name" class="form-control" placeholder="Makanan Utama"
                 value="{{ old('name') }}" required>
          @error('name')<div class="cat-err">{{ $message }}</div>@enderror
        </div>

        {{-- Sort --}}
        <div style="margin-bottom:18px">
          <label class="form-label">Urutan</label>
          <input type="number" name="sort_order" class="form-control"
                 value="{{ old('sort_order',0) }}" min="0">
          @error('sort_order')<div class="cat-err">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary" style="gap:6px">
          <i class="ti ti-plus"></i> Tambah
        </button>
      </form>
    </div>
  </div>

  {{-- ── Daftar Kategori ── --}}
  <div class="card">
    <div class="card-header"><span class="card-title">Daftar Kategori</span></div>
    <div class="table-wrap" style="overflow-x:auto">
      <table class="table table-hover mb-0" style="min-width:480px">
        <thead>
          <tr>
            <th style="width:52px">Icon</th>
            <th>Nama</th>
            <th class="text-center" style="width:60px">Urut</th>
            <th class="text-center" style="width:60px">Menu</th>
            <th class="text-center" style="width:80px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $cat)
          <tr>
            <td>
              <div class="cat-icon-badge">
                @if($cat->icon)
                  <i class="ti ti-{{ $cat->icon }}"></i>
                @else
                  <i class="ti ti-tag" style="color:#9CA3AF"></i>
                @endif
              </div>
            </td>
            <td style="font-weight:600">{{ $cat->name }}</td>
            <td class="text-center" style="color:#9CA3AF;font-size:13px">{{ $cat->sort_order }}</td>
            <td class="text-center">{{ $cat->menu_items_count }}</td>
            <td>
              <div style="display:flex;gap:6px;justify-content:center">
                <button class="btn btn-sm cat-action-btn edit"
                        title="Edit"
                        onclick="catOpenEdit(
                          {{ $cat->id }},
                          '{{ addslashes($cat->name) }}',
                          '{{ $cat->icon ?? '' }}',
                          {{ $cat->sort_order }},
                          {{ $cat->is_active ? 'true' : 'false' }}
                        )">
                  <i class="ti ti-pencil" style="font-size:13px"></i>
                </button>
                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" id="delCatForm-{{ $cat->id }}">
                  @csrf @method('DELETE')
                  <button type="button" class="btn btn-sm cat-action-btn delete"
                          title="Hapus"
                          onclick="confirmDelete(this.closest('form'), '{{ addslashes($cat->name) }}')">
                    <i class="ti ti-trash" style="font-size:13px"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-4" style="color:#9CA3AF">
              <i class="ti ti-tag-off" style="font-size:28px;display:block;margin-bottom:6px;opacity:.4"></i>
              Belum ada kategori
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>{{-- /cat-main-grid --}}


{{-- ══════════════════════════════════════════════════════════
     Dialog Edit
     ══════════════════════════════════════════════════════════ --}}
<div class="cat-overlay" id="cat-edit-overlay" onclick="catCloseEditBackdrop(event)">
  <div class="cat-dialog" onclick="event.stopPropagation()">

    <p class="cat-dialog-title">
      <i class="ti ti-pencil" style="color:var(--brand,#FF6B35)"></i>
      Edit Kategori
    </p>

    <button type="button" class="cat-close-btn" onclick="catCloseEdit()" title="Tutup">
      <i class="ti ti-x"></i>
    </button>

    <form method="POST" id="cat-edit-form" action="">
      @csrf @method('PUT')
      <input type="hidden" name="icon" id="ei-icon" value="">

      {{-- Icon picker --}}
      <div class="cat-field">
        <label class="cat-label">Icon</label>
        <div class="cat-picker-wrap" id="ei-picker-wrap" style="position:relative">
          <button type="button" class="cat-picker-btn"
                  onclick="catTogglePicker('ei-dd','ei-search','ei-grid','ei-icon','ei-pi','ei-pl')">
            <i id="ei-pi" class="cat-pi ti" style="display:none"></i>
            <span id="ei-pl" class="cat-ph">Pilih icon...</span>
            <i class="ti ti-chevron-down" style="margin-left:auto;font-size:13px;color:#9CA3AF"></i>
          </button>
          <div class="cat-picker-dropdown" id="ei-dd">
            <input type="text" class="cat-ip-search" id="ei-search" placeholder="Cari icon..."
                   oninput="catFilter(this.value,'ei-grid','ei-icon','ei-pi','ei-pl')">
            <div class="cat-ip-grid" id="ei-grid"></div>
          </div>
        </div>
      </div>

      {{-- Nama --}}
      <div class="cat-field">
        <label class="cat-label">Nama Kategori *</label>
        <input type="text" name="name" id="ei-name" class="cat-input" required placeholder="Makanan Utama">
      </div>

      {{-- Urutan --}}
      <div class="cat-field">
        <label class="cat-label">Urutan</label>
        <input type="number" name="sort_order" id="ei-sort" class="cat-input" min="0" value="0">
      </div>

      <div class="cat-dialog-footer">
        <button type="submit" class="cat-btn-save">
          <i class="ti ti-device-floppy" style="font-size:15px"></i> Simpan
        </button>
        <button type="button" class="cat-btn-cancel" onclick="catCloseEdit()">Batal</button>
      </div>
    </form>
  </div>
</div>


@push('scripts')
<script>
let CAT_ICONS = [];

async function catLoadIcons() {
  try {
    const res = await fetch('https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css');
    const css = await res.text();
    const matches = css.matchAll(/\.ti-([a-z0-9-]+):before/g);
    CAT_ICONS = [...new Set([...matches].map(m => m[1]))].sort();

    const old = document.getElementById('icon-value')?.value || '';
    catSelected['ip-grid'] = old;
    catRenderGrid('ip-grid', 'icon-value', 'pi0', 'pl0');
    if (old) {
      const pi = document.getElementById('pi0');
      const pl = document.getElementById('pl0');
      if (pi) { pi.className = `cat-pi ti ti-${old}`; pi.style.display = 'inline-block'; }
      if (pl) { pl.textContent = old; pl.classList.remove('cat-ph'); }
    }
  } catch (e) {
    console.warn('Gagal load icons, pakai fallback', e);
    CAT_ICONS = ['tools-kitchen-2','soup','salad','pizza','burger','coffee','tea','beer',
                 'fish','egg','bread','cake','star','heart','flame','tag','list'];
    catRenderGrid('ip-grid', 'icon-value', 'pi0', 'pl0');
  }
}

document.addEventListener('DOMContentLoaded', catLoadIcons);

const catSelected = {};

function catRenderGrid(gridId, hiddenId, piId, plId, query='') {
  const grid = document.getElementById(gridId);
  if (!grid) return;
  const q   = query.toLowerCase().trim();
  const cur = catSelected[gridId] || '';
  const list = q ? CAT_ICONS.filter(ic => ic.includes(q)) : CAT_ICONS;

  if (!list.length) {
    grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:20px;font-size:13px;color:#9CA3AF">Tidak ditemukan</div>';
    return;
  }
  grid.innerHTML = list.map(ic => `
    <button type="button" class="cat-ip-item${ic===cur?' is-selected':''}" title="${ic}"
      onclick="catSelectIcon('${ic}','${gridId}','${hiddenId}','${piId}','${plId}')">
      <i class="ti ti-${ic}"></i>
    </button>`).join('');
}

function catSelectIcon(name, gridId, hiddenId, piId, plId) {
  catSelected[gridId] = name;
  const inp = document.getElementById(hiddenId);
  const pi  = document.getElementById(piId);
  const pl  = document.getElementById(plId);
  if (inp) inp.value = name;
  if (pi)  { pi.className = `cat-pi ti ti-${name}`; pi.style.display = 'inline-block'; }
  if (pl)  { pl.textContent = name; pl.classList.remove('cat-ph'); }
  const srch = document.getElementById(gridId.replace('-grid','-search'));
  catRenderGrid(gridId, hiddenId, piId, plId, srch?.value || '');
  const dd = document.getElementById(gridId.replace('-grid','-dd'));
  if (dd) dd.classList.remove('is-open');
}

function catTogglePicker(ddId, srchId, gridId, hiddenId, piId, plId) {
  const dd = document.getElementById(ddId);
  if (!dd) return;
  const wasOpen = dd.classList.contains('is-open');
  document.querySelectorAll('.cat-picker-dropdown.is-open').forEach(el => el.classList.remove('is-open'));
  if (!wasOpen) {
    dd.classList.add('is-open');
    catRenderGrid(gridId, hiddenId, piId, plId);
    setTimeout(() => document.getElementById(srchId)?.focus(), 60);
  }
}

function catFilter(val, gridId, hiddenId, piId, plId) {
  catRenderGrid(gridId, hiddenId, piId, plId, val);
}

document.addEventListener('click', function(e) {
  document.querySelectorAll('.cat-picker-wrap').forEach(wrap => {
    if (!wrap.contains(e.target))
      wrap.querySelectorAll('.cat-picker-dropdown.is-open').forEach(dd => dd.classList.remove('is-open'));
  });
});

function catOpenEdit(id, name, icon, sortOrder, isActive) {
  document.getElementById('cat-edit-form').action = '/admin/categories/' + id;
  document.getElementById('ei-name').value   = name;
  document.getElementById('ei-sort').value   = sortOrder;

  const ic = icon || '';
  catSelected['ei-grid'] = ic;
  document.getElementById('ei-icon').value = ic;
  const pi = document.getElementById('ei-pi');
  const pl = document.getElementById('ei-pl');
  if (ic) {
    pi.className = `cat-pi ti ti-${ic}`;
    pi.style.display = 'inline-block';
    pl.textContent = ic;
    pl.classList.remove('cat-ph');
  } else {
    pi.className = 'cat-pi ti';
    pi.style.display = 'none';
    pl.textContent = 'Pilih icon...';
    pl.classList.add('cat-ph');
  }
  catRenderGrid('ei-grid','ei-icon','ei-pi','ei-pl');

  document.getElementById('cat-edit-overlay').classList.add('is-open');
  document.body.style.overflow = 'hidden';
}

function catCloseEdit() {
  document.getElementById('cat-edit-overlay').classList.remove('is-open');
  document.body.style.overflow = '';
  document.querySelectorAll('#cat-edit-overlay .cat-picker-dropdown.is-open')
          .forEach(dd => dd.classList.remove('is-open'));
}

function catCloseEditBackdrop(e) {
  if (e.target === document.getElementById('cat-edit-overlay')) catCloseEdit();
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') catCloseEdit(); });
</script>
@endpush
@endsection