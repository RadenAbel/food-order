@extends('admin.layout')
@section('title', 'Edit Menu')
@section('breadcrumb')
  <a href="{{ route('admin.menu.index') }}">Menu</a>
  <span class="sep">›</span>
  <span>Edit</span>
@endsection

@push('styles')
<style>
.create-wrap {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 20px;
}
@media(max-width:1000px){ .create-wrap{ grid-template-columns:1fr 320px; } }
@media(max-width:800px){ .create-wrap{ grid-template-columns:1fr; } }

.form-section {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow);
  overflow: hidden;
  transition: box-shadow .2s;
}
.form-section:focus-within { box-shadow: 0 0 0 3px rgba(255,107,53,.08), var(--shadow-md); }

.fs-header {
  padding: 14px 20px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 10px;
  background: var(--surface-2);
}
.fs-icon {
  width: 30px; height: 30px;
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; flex-shrink: 0;
}
.fs-icon-orange { background: var(--brand-light); color: var(--brand); }
.fs-icon-green  { background: var(--green-light); color: var(--green); }
.fs-icon-purple { background: var(--purple-light); color: var(--purple); }
.fs-title { font-size: 13px; font-weight: 700; color: var(--text-1); }
.fs-body  { padding: 20px; }

.fo-group { margin-bottom: 18px; }
.fo-group:last-child { margin-bottom: 0; }
.fo-label {
  display: flex; align-items: center; gap: 5px;
  font-size: 12px; font-weight: 600; color: var(--text-2);
  margin-bottom: 6px;
}
.fo-label .req { color: var(--brand); }
.fo-control {
  width: 100%;
  padding: 9px 13px;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  font-size: 13px; font-family: 'Inter', sans-serif;
  outline: none; background: var(--surface); color: var(--text-1);
  transition: border-color .15s, box-shadow .15s;
  -webkit-appearance: none;
}
.fo-control:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(255,107,53,.1); }
.fo-control::placeholder { color: var(--text-3); }
.fo-control.is-error { border-color: var(--red); box-shadow: 0 0 0 3px rgba(239,68,68,.08); }
textarea.fo-control { resize: vertical; min-height: 80px; line-height: 1.5; }
select.fo-control {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236B7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: right 12px center;
  padding-right: 36px; cursor: pointer;
}
.fo-input-group { display: flex; }
.fo-prefix {
  display: flex; align-items: center;
  padding: 9px 12px;
  background: var(--surface-3);
  border: 1.5px solid var(--border); border-right: none;
  border-radius: var(--radius-sm) 0 0 var(--radius-sm);
  font-size: 12px; font-weight: 600; color: var(--text-3);
  flex-shrink: 0;
}
.fo-input-group .fo-control { border-radius: 0 var(--radius-sm) var(--radius-sm) 0; }
.fo-hint  { font-size: 11px; color: var(--text-3); margin-top: 5px; }
.fo-error { font-size: 11px; color: #991B1B; margin-top: 5px; display: flex; align-items: center; gap: 4px; }
.price-display { font-size: 11px; color: var(--text-3); margin-top: 5px; font-weight: 500; transition: color .2s; }
.price-display.has-value { color: var(--green); }

/* Current image display */
.current-img-wrap {
  display: flex; align-items: flex-start; gap: 12px;
  padding: 12px;
  background: var(--surface-2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  margin-bottom: 10px;
}
.current-img-thumb {
  width: 72px; height: 72px;
  border-radius: var(--radius-sm);
  object-fit: cover;
  flex-shrink: 0;
  border: 1px solid var(--border);
}
.current-img-info {}
.current-img-label { font-size: 12px; font-weight: 600; color: var(--text-1); margin-bottom: 3px; }
.current-img-hint  { font-size: 11px; color: var(--text-3); line-height: 1.5; }
.current-img-remove {
  display: inline-flex; align-items: center; gap: 4px;
  margin-top: 6px;
  font-size: 11px; font-weight: 600; color: var(--red);
  background: var(--red-light); border: 1px solid #FECACA;
  padding: 3px 9px; border-radius: 20px;
  cursor: pointer; border: none; font-family: 'Inter', sans-serif;
  transition: background .15s;
}
.current-img-remove:hover { background: var(--red); color: #fff; }

/* Upload zone */
.img-upload-zone {
  border: 2px dashed var(--border);
  border-radius: var(--radius);
  padding: 24px 16px;
  text-align: center; cursor: pointer;
  transition: border-color .2s, background .2s;
  position: relative; background: var(--surface-2);
}
.img-upload-zone:hover, .img-upload-zone.dragover { border-color: var(--brand); background: var(--brand-light); }
.img-upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
.img-upload-icon {
  width: 40px; height: 40px;
  background: var(--surface-3); border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 8px; font-size: 18px; color: var(--text-3);
  transition: background .2s, color .2s;
}
.img-upload-zone:hover .img-upload-icon { background: var(--brand-light); color: var(--brand); }
.img-upload-title { font-size: 12px; font-weight: 600; color: var(--text-1); }
.img-upload-sub   { font-size: 11px; color: var(--text-3); margin-top: 2px; }

.img-preview-wrap { display: none; position: relative; border-radius: var(--radius); overflow: hidden; }
.img-preview-wrap img { width: 100%; height: 180px; object-fit: cover; display: block; }
.img-preview-remove {
  position: absolute; top: 8px; right: 8px;
  width: 28px; height: 28px;
  background: rgba(0,0,0,.55); color: #fff; border: none; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; font-size: 13px; transition: background .15s;
}
.img-preview-remove:hover { background: var(--red); }

/* Toggle */
.toggle-row {
  display: flex; align-items: center; justify-content: space-between;
  padding: 12px 0; border-bottom: 1px solid var(--surface-3);
}
.toggle-row:last-child { border-bottom: none; padding-bottom: 0; }
.toggle-row:first-child { padding-top: 0; }
.toggle-label { font-size: 13px; font-weight: 600; color: var(--text-1); display: flex; align-items: center; gap: 6px; }
.toggle-desc  { font-size: 11px; color: var(--text-3); margin-top: 2px; }
.switch { position: relative; display: inline-block; width: 40px; height: 22px; flex-shrink: 0; }
.switch input { opacity: 0; width: 0; height: 0; position: absolute; }
.switch-track {
  position: absolute; inset: 0; background: var(--border);
  border-radius: 20px; cursor: pointer; transition: background .2s;
}
.switch-track::after {
  content: ''; position: absolute;
  width: 16px; height: 16px; left: 3px; top: 3px;
  background: #fff; border-radius: 50%;
  transition: transform .2s; box-shadow: 0 1px 3px rgba(0,0,0,.2);
}
.switch input:checked + .switch-track { background: var(--brand); }
.switch input:checked + .switch-track::after { transform: translateX(18px); }

/* Sidebar */
.action-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius-lg); box-shadow: var(--shadow);
  overflow: hidden; position: sticky; top: 76px;
}
.action-card-head { padding: 14px 18px; border-bottom: 1px solid var(--border); background: var(--surface-2); }
.action-card-title { font-size: 13px; font-weight: 700; color: var(--text-1); }
.action-card-body  { padding: 18px; }

/* Preview card */
.menu-preview { border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; margin-bottom: 16px; background: var(--surface-2); }
.mp-img { height: 160px; background: var(--surface-3); display: flex; align-items: center; justify-content: center; color: var(--text-3); font-size: 40px; overflow: hidden; }
.mp-img img { width: 100%; height: 100%; object-fit: cover; display: none; }
.mp-body { padding: 14px; }
.mp-category { font-size: 10px; font-weight: 700; color: var(--brand); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 4px; }
.mp-name { font-size: 14px; font-weight: 700; color: var(--text-1); margin-bottom: 5px; min-height: 20px; }
.mp-name.placeholder { color: var(--text-3); font-weight: 400; font-style: italic; }
.mp-price { font-size: 18px; font-weight: 800; color: var(--brand); }
.mp-price.placeholder { color: var(--text-3); font-size: 12px; font-weight: 400; font-style: italic; }
.mp-badges { display: flex; gap: 4px; margin-top: 8px; flex-wrap: wrap; }
.mp-badge { font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 20px; }
.mp-badge-green  { background: var(--green-light); color: #065F46; }
.mp-badge-star   { background: var(--yellow-light); color: #78350F; }
.mp-badge-grey   { background: var(--surface-3); color: var(--text-3); }

/* Buttons */
.btn-submit {
  width: 100%; padding: 11px 16px;
  background: var(--brand); color: #fff; border: none;
  border-radius: var(--radius-sm);
  font-size: 14px; font-weight: 700; font-family: 'Inter', sans-serif;
  cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
  transition: background .15s, transform .1s, box-shadow .15s;
  box-shadow: 0 2px 8px rgba(255,107,53,.25);
}
.btn-submit:hover { background: var(--brand-dark); box-shadow: 0 4px 12px rgba(255,107,53,.35); }
.btn-submit:active { transform: scale(.98); }
.btn-cancel {
  width: 100%; padding: 9px 16px; margin-top: 8px;
  background: var(--surface); color: var(--text-2);
  border: 1px solid var(--border); border-radius: var(--radius-sm);
  font-size: 13px; font-weight: 600; font-family: 'Inter', sans-serif;
  cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;
  text-decoration: none; transition: all .15s;
}
.btn-cancel:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); text-decoration: none; }

/* Danger zone */
.danger-zone {
  margin-top: 8px;
  border: 1px solid #FECACA;
  border-radius: var(--radius);
  overflow: hidden;
}
.dz-header {
  padding: 10px 14px;
  background: var(--red-light);
  display: flex; align-items: center; gap: 7px;
  border-bottom: 1px solid #FECACA;
}
.dz-title { font-size: 12px; font-weight: 700; color: #991B1B; }
.dz-body  { padding: 12px 14px; background: var(--surface); }
.dz-desc  { font-size: 11px; color: var(--text-2); margin-bottom: 10px; line-height: 1.5; }
.btn-delete {
  width: 100%; padding: 8px;
  background: var(--red-light); color: #991B1B;
  border: 1px solid #FECACA; border-radius: var(--radius-sm);
  font-size: 12px; font-weight: 600; font-family: 'Inter', sans-serif;
  cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;
  transition: all .15s;
}
.btn-delete:hover { background: var(--red); color: #fff; border-color: var(--red); }

/* Meta info strip */
.meta-strip {
  display: flex; flex-wrap: wrap; gap: 6px;
  padding: 10px 14px;
  background: var(--surface-2);
  border-top: 1px solid var(--border);
  border-radius: 0 0 var(--radius) var(--radius);
}
.meta-item { font-size: 11px; color: var(--text-3); display: flex; align-items: center; gap: 4px; }
.meta-item i { font-size: 12px; }
.meta-sep { color: var(--border); font-size: 10px; }

/* Back link */
.back-link {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 12px; font-weight: 500; color: var(--text-3);
  text-decoration: none; margin-bottom: 16px; transition: color .15s;
}
.back-link:hover { color: var(--brand); text-decoration: none; }
</style>
@endpush

@section('content')
<a href="{{ route('admin.menu.index') }}" class="back-link">
  <i class="bi bi-arrow-left"></i> Kembali ke Menu
</a>

<form method="POST" action="{{ route('admin.menu.update', $menu) }}" enctype="multipart/form-data" id="menuForm">
@csrf
@method('PUT')

<div class="create-wrap">

  {{-- ══ KOLOM KIRI ══ --}}
  <div style="display:flex;flex-direction:column;gap:16px">

    {{-- Informasi Dasar --}}
    <div class="form-section">
      <div class="fs-header">
        <div class="fs-icon fs-icon-orange"><i class="bi bi-journal-text"></i></div>
        <div class="fs-title">Informasi Dasar</div>
      </div>
      <div class="fs-body">

        <div class="fo-group">
          <label class="fo-label">Kategori <span class="req">*</span></label>
          <select name="category_id" class="fo-control {{ $errors->has('category_id') ? 'is-error' : '' }}" required id="selCategory">
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}"
                {{ old('category_id', $menu->category_id) == $cat->id ? 'selected' : '' }}
                data-name="{{ $cat->name }}">
                {{ $cat->name }}
              </option>
            @endforeach
          </select>
          @error('category_id')
            <div class="fo-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="fo-group">
          <label class="fo-label">Nama Menu <span class="req">*</span></label>
          <input type="text" name="name" id="inputName"
                 class="fo-control {{ $errors->has('name') ? 'is-error' : '' }}"
                 value="{{ old('name', $menu->name) }}"
                 required autocomplete="off">
          @error('name')
            <div class="fo-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="fo-group">
          <label class="fo-label">Deskripsi</label>
          <textarea name="description" class="fo-control" rows="3"
                    placeholder="Ceritakan keistimewaan menu ini...">{{ old('description', $menu->description) }}</textarea>
        </div>

      </div>
    </div>

    {{-- Harga & Stok --}}
    <div class="form-section">
      <div class="fs-header">
        <div class="fs-icon fs-icon-green"><i class="bi bi-tag"></i></div>
        <div class="fs-title">Harga & Stok</div>
      </div>
      <div class="fs-body">

        <div class="fo-group">
          <label class="fo-label">Harga <span class="req">*</span></label>
          <div class="fo-input-group">
            <span class="fo-prefix">Rp</span>
            <input type="number" name="price" id="inputPrice"
                   class="fo-control {{ $errors->has('price') ? 'is-error' : '' }}"
                   value="{{ old('price', $menu->price) }}"
                   min="0" required>
          </div>
          <div class="price-display {{ $menu->price ? 'has-value' : '' }}" id="priceDisplay">
            {{ $menu->price ? 'Rp '.number_format($menu->price,0,',','.') : 'Masukkan harga menu' }}
          </div>
          @error('price')
            <div class="fo-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="fo-group">
          <label class="fo-label">
            Stok
            <span style="font-size:11px;font-weight:400;color:var(--text-3);margin-left:4px">(kosongkan = tidak terbatas)</span>
          </label>
          <input type="number" name="stock" class="fo-control"
                 value="{{ old('stock', $menu->stock) }}"
                 placeholder="Unlimited jika dikosongkan" min="0">
          <div class="fo-hint">Sistem akan menampilkan peringatan saat stok ≤ 5.</div>
        </div>

      </div>
    </div>

    {{-- Pengaturan --}}
    <div class="form-section">
      <div class="fs-header">
        <div class="fs-icon fs-icon-purple"><i class="bi bi-sliders"></i></div>
        <div class="fs-title">Pengaturan Tampilan</div>
      </div>
      <div class="fs-body" style="padding-bottom:8px">

        <div class="toggle-row">
          <div>
            <div class="toggle-label"><i class="bi bi-check-circle" style="color:var(--green)"></i> Tersedia</div>
            <div class="toggle-desc">Menu tampil dan dapat dipesan pelanggan</div>
          </div>
          <label class="switch">
            <input type="checkbox" name="is_available" value="1" id="swAvailable"
                   {{ old('is_available', $menu->is_available) ? 'checked' : '' }}>
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="toggle-row">
          <div>
            <div class="toggle-label">⭐ Unggulan</div>
            <div class="toggle-desc">Tampil di bagian rekomendasi / featured</div>
          </div>
          <label class="switch">
            <input type="checkbox" name="is_featured" value="1" id="swFeatured"
                   {{ old('is_featured', $menu->is_featured) ? 'checked' : '' }}>
            <span class="switch-track"></span>
          </label>
        </div>

      </div>
    </div>

  </div>{{-- /kolom kiri --}}

  {{-- ══ KOLOM KANAN ══ --}}
  <div>
    <div class="action-card">
      <div class="action-card-head">
        <div class="action-card-title">Pratinjau & Simpan</div>
      </div>
      <div class="action-card-body">

        {{-- Live preview --}}
        <div class="menu-preview">
          <div class="mp-img" id="prevImgWrap">
            @if($menu->image)
              🍽<img id="prevImg" src="{{ Storage::url($menu->image) }}" alt="" style="display:block">
            @else
              🍽<img id="prevImg" src="" alt="">
            @endif
          </div>
          <div class="mp-body">
            <div class="mp-category" id="prevCategory">
              {{ $menu->category->name ?? 'Kategori' }}
            </div>
            <div class="mp-name {{ $menu->name ? '' : 'placeholder' }}" id="prevName">
              {{ $menu->name ?: 'Nama menu akan muncul di sini' }}
            </div>
            <div class="mp-price {{ $menu->price ? '' : 'placeholder' }}" id="prevPrice">
              {{ $menu->price ? 'Rp '.number_format($menu->price,0,',','.') : 'Belum ada harga' }}
            </div>
            <div class="mp-badges" id="prevBadges">
              <span class="mp-badge mp-badge-green" id="badgeAvail"
                    style="{{ $menu->is_available ? '' : 'display:none' }}">● Tersedia</span>
              <span class="mp-badge mp-badge-star" id="badgeFeat"
                    style="{{ $menu->is_featured ? '' : 'display:none' }}">⭐ Unggulan</span>
              <span class="mp-badge mp-badge-grey" id="badgeUnavail"
                    style="{{ $menu->is_available ? 'display:none' : '' }}">● Tidak tersedia</span>
            </div>
          </div>
          {{-- Meta info --}}
          <div class="meta-strip">
            <span class="meta-item"><i class="bi bi-clock"></i> Dibuat {{ $menu->created_at->diffForHumans() }}</span>
            @if($menu->updated_at != $menu->created_at)
              <span class="meta-sep">·</span>
              <span class="meta-item"><i class="bi bi-pencil"></i> Diedit {{ $menu->updated_at->diffForHumans() }}</span>
            @endif
          </div>
        </div>

        {{-- Foto --}}
        <div class="fo-group" style="margin-bottom:16px">
          <label class="fo-label"><i class="bi bi-image" style="color:var(--text-3)"></i> Foto Menu</label>

          @if($menu->image)
            <div class="current-img-wrap" id="currentImgWrap">
              <img src="{{ Storage::url($menu->image) }}" class="current-img-thumb" alt="Foto saat ini">
              <div class="current-img-info">
                <div class="current-img-label">Foto saat ini</div>
                <div class="current-img-hint">Upload foto baru untuk mengganti,<br>atau hapus foto ini.</div>
                <button type="button" class="current-img-remove" id="removeCurrentBtn">
                  <i class="bi bi-trash"></i> Hapus foto
                </button>
                <input type="hidden" name="remove_image" id="removeImageInput" value="0">
              </div>
            </div>
          @endif

          <div class="img-upload-zone" id="uploadZone" style="{{ $menu->image ? 'display:none' : '' }}">
            <input type="file" name="image" id="inputImage" accept="image/*">
            <div class="img-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
            <div class="img-upload-title">Klik atau seret foto ke sini</div>
            <div class="img-upload-sub">JPG, PNG — maks. 2MB</div>
          </div>
          <div class="img-preview-wrap" id="imgPreviewWrap">
            <img id="imgPreviewEl" src="" alt="Preview">
            <button type="button" class="img-preview-remove" id="imgRemoveBtn">
              <i class="bi bi-x"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-submit">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.menu.index') }}" class="btn-cancel">
          <i class="bi bi-x"></i> Batal
        </a>

        {{-- Danger zone --}}
        <div class="danger-zone" style="margin-top:16px">
          <div class="dz-header">
            <i class="bi bi-exclamation-triangle-fill" style="color:#991B1B;font-size:13px"></i>
            <span class="dz-title">Zona Berbahaya</span>
          </div>
          <div class="dz-body">
            <div class="dz-desc">Menghapus menu akan menghapus semua data terkait secara permanen dan tidak dapat dikembalikan.</div>
            <button type="button" class="btn-delete" onclick="confirmDelete(document.getElementById('deleteMenuForm'), '{{ addslashes($menu->name) }}')">
              <i class="bi bi-trash"></i> Hapus Menu Ini
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>{{-- /kolom kanan --}}

</div>
</form>

{{-- Form DELETE harus di LUAR form utama — nested form tidak valid di HTML --}}
<form id="deleteMenuForm"
      method="POST"
      action="{{ route('admin.menu.destroy', $menu) }}"
      style="display:none">
  @csrf
  @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
(function(){
  var inputName    = document.getElementById('inputName');
  var inputPrice   = document.getElementById('inputPrice');
  var selCategory  = document.getElementById('selCategory');
  var swAvailable  = document.getElementById('swAvailable');
  var swFeatured   = document.getElementById('swFeatured');
  var prevName     = document.getElementById('prevName');
  var prevPrice    = document.getElementById('prevPrice');
  var prevCategory = document.getElementById('prevCategory');
  var priceDisplay = document.getElementById('priceDisplay');
  var badgeAvail   = document.getElementById('badgeAvail');
  var badgeFeat    = document.getElementById('badgeFeat');
  var badgeUnavail = document.getElementById('badgeUnavail');

  function updatePreview(){
    var name = inputName.value.trim();
    prevName.textContent = name || 'Nama menu akan muncul di sini';
    prevName.className   = 'mp-name' + (name ? '' : ' placeholder');

    var price = parseFloat(inputPrice.value);
    if(inputPrice.value && !isNaN(price)){
      var fmt = 'Rp ' + price.toLocaleString('id-ID');
      prevPrice.textContent = fmt;
      prevPrice.className   = 'mp-price';
      priceDisplay.textContent = fmt;
      priceDisplay.className   = 'price-display has-value';
    } else {
      prevPrice.textContent = 'Belum ada harga';
      prevPrice.className   = 'mp-price placeholder';
      priceDisplay.textContent = 'Masukkan harga menu';
      priceDisplay.className   = 'price-display';
    }

    var opt = selCategory.options[selCategory.selectedIndex];
    prevCategory.textContent = (opt && opt.value) ? opt.text : 'Kategori';

    var avail = swAvailable.checked;
    badgeAvail.style.display   = avail ? '' : 'none';
    badgeUnavail.style.display = avail ? 'none' : '';
    badgeFeat.style.display    = swFeatured.checked ? '' : 'none';
  }

  inputName.addEventListener('input', updatePreview);
  inputPrice.addEventListener('input', updatePreview);
  selCategory.addEventListener('change', updatePreview);
  swAvailable.addEventListener('change', updatePreview);
  swFeatured.addEventListener('change', updatePreview);

  /* ── Image upload & preview ── */
  var inputImage     = document.getElementById('inputImage');
  var uploadZone     = document.getElementById('uploadZone');
  var imgPreviewWrap = document.getElementById('imgPreviewWrap');
  var imgPreviewEl   = document.getElementById('imgPreviewEl');
  var prevImg        = document.getElementById('prevImg');
  var prevImgWrap    = document.getElementById('prevImgWrap');
  var imgRemoveBtn   = document.getElementById('imgRemoveBtn');

  function showNewPreview(file){
    if(!file || !file.type.startsWith('image/')) return;
    var reader = new FileReader();
    reader.onload = function(e){
      imgPreviewEl.src = e.target.result;
      imgPreviewWrap.style.display = 'block';
      if(uploadZone) uploadZone.style.display = 'none';
      prevImg.src = e.target.result;
      prevImg.style.display = 'block';
      prevImgWrap.style.fontSize = '0';
    };
    reader.readAsDataURL(file);
  }

  if(inputImage){
    inputImage.addEventListener('change', function(){
      if(this.files && this.files[0]) showNewPreview(this.files[0]);
    });
  }

  if(uploadZone){
    uploadZone.addEventListener('dragover', function(e){ e.preventDefault(); this.classList.add('dragover'); });
    uploadZone.addEventListener('dragleave', function(){ this.classList.remove('dragover'); });
    uploadZone.addEventListener('drop', function(e){
      e.preventDefault(); this.classList.remove('dragover');
      var file = e.dataTransfer.files[0];
      if(file){
        var dt = new DataTransfer(); dt.items.add(file);
        inputImage.files = dt.files;
        showNewPreview(file);
      }
    });
  }

  if(imgRemoveBtn){
    imgRemoveBtn.addEventListener('click', function(){
      if(inputImage) inputImage.value = '';
      imgPreviewWrap.style.display = 'none';
      if(uploadZone) uploadZone.style.display = 'block';
    });
  }

  /* ── Remove current image ── */
  var removeCurrentBtn  = document.getElementById('removeCurrentBtn');
  var currentImgWrap    = document.getElementById('currentImgWrap');
  var removeImageInput  = document.getElementById('removeImageInput');

  if(removeCurrentBtn){
    removeCurrentBtn.addEventListener('click', function(){
      currentImgWrap.style.display = 'none';
      if(uploadZone) uploadZone.style.display = 'block';
      removeImageInput.value = '1';
      prevImg.src = ''; prevImg.style.display = 'none';
      prevImgWrap.style.fontSize = '';
    });
  }

})();
</script>
@endpush