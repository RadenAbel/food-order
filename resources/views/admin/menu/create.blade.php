@extends('admin.layout')
@section('title', 'Tambah Menu')
@section('breadcrumb')
  <a href="{{ route('admin.menu.index') }}">Menu</a>
  <span class="sep">›</span>
  <span>Tambah</span>
@endsection

@push('styles')
<style>
/* ── Page shell ── */
.create-wrap {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 20px;
}
@media(max-width:1000px){ .create-wrap{ grid-template-columns:1fr 320px; } }
@media(max-width:800px){ .create-wrap{ grid-template-columns:1fr; } }

/* ── Section cards ── */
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
  font-size: 14px;
  flex-shrink: 0;
}
.fs-icon-orange { background: var(--brand-light); color: var(--brand); }
.fs-icon-purple { background: var(--purple-light); color: var(--purple); }
.fs-icon-blue   { background: var(--blue-light);   color: var(--blue); }
.fs-icon-green  { background: var(--green-light);  color: var(--green); }

.fs-title { font-size: 13px; font-weight: 700; color: var(--text-1); }
.fs-body  { padding: 20px; }

/* ── Form controls (richer) ── */
.fo-group { margin-bottom: 18px; }
.fo-group:last-child { margin-bottom: 0; }

.fo-label {
  display: flex;
  align-items: center;
  gap: 5px;
  font-size: 12px;
  font-weight: 600;
  color: var(--text-2);
  margin-bottom: 6px;
  letter-spacing: .1px;
}
.fo-label .req { color: var(--brand); }

.fo-control {
  width: 100%;
  padding: 9px 13px;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  font-size: 13px;
  font-family: 'Inter', sans-serif;
  outline: none;
  background: var(--surface);
  color: var(--text-1);
  transition: border-color .15s, box-shadow .15s;
  -webkit-appearance: none;
}
.fo-control:focus {
  border-color: var(--brand);
  box-shadow: 0 0 0 3px rgba(255,107,53,.1);
}
.fo-control::placeholder { color: var(--text-3); }
.fo-control.is-error { border-color: var(--red); box-shadow: 0 0 0 3px rgba(239,68,68,.08); }
textarea.fo-control { resize: vertical; min-height: 80px; line-height: 1.5; }
select.fo-control {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236B7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 36px;
  cursor: pointer;
}

/* Input with prefix */
.fo-input-group { display: flex; }
.fo-prefix {
  display: flex; align-items: center;
  padding: 9px 12px;
  background: var(--surface-3);
  border: 1.5px solid var(--border);
  border-right: none;
  border-radius: var(--radius-sm) 0 0 var(--radius-sm);
  font-size: 12px; font-weight: 600; color: var(--text-3);
  flex-shrink: 0;
  white-space: nowrap;
}
.fo-input-group .fo-control { border-radius: 0 var(--radius-sm) var(--radius-sm) 0; }

.fo-hint  { font-size: 11px; color: var(--text-3); margin-top: 5px; }
.fo-error { font-size: 11px; color: #991B1B; margin-top: 5px; display: flex; align-items: center; gap: 4px; }
.fo-error i { font-size: 12px; }

/* ── Image upload zone ── */
.img-upload-zone {
  border: 2px dashed var(--border);
  border-radius: var(--radius);
  padding: 28px 16px;
  text-align: center;
  cursor: pointer;
  transition: border-color .2s, background .2s;
  position: relative;
  background: var(--surface-2);
}
.img-upload-zone:hover,
.img-upload-zone.dragover {
  border-color: var(--brand);
  background: var(--brand-light);
}
.img-upload-zone input[type="file"] {
  position: absolute; inset: 0;
  opacity: 0; cursor: pointer; width: 100%; height: 100%;
}
.img-upload-icon {
  width: 44px; height: 44px;
  background: var(--surface-3);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 10px;
  font-size: 20px; color: var(--text-3);
  transition: background .2s, color .2s;
}
.img-upload-zone:hover .img-upload-icon {
  background: var(--brand-light);
  color: var(--brand);
}
.img-upload-title { font-size: 13px; font-weight: 600; color: var(--text-1); }
.img-upload-sub   { font-size: 11px; color: var(--text-3); margin-top: 3px; }

/* Image preview */
.img-preview-wrap {
  display: none;
  position: relative;
  border-radius: var(--radius);
  overflow: hidden;
  background: var(--surface-3);
}
.img-preview-wrap img {
  width: 100%; height: 180px;
  object-fit: cover; display: block;
}
.img-preview-remove {
  position: absolute; top: 8px; right: 8px;
  width: 28px; height: 28px;
  background: rgba(0,0,0,.55);
  color: #fff; border: none; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; font-size: 13px;
  transition: background .15s;
}
.img-preview-remove:hover { background: var(--red); }

/* ── Toggle switches ── */
.toggle-row {
  display: flex; align-items: center; justify-content: space-between;
  padding: 12px 0;
  border-bottom: 1px solid var(--surface-3);
}
.toggle-row:last-child { border-bottom: none; padding-bottom: 0; }
.toggle-row:first-child { padding-top: 0; }
.toggle-info {}
.toggle-label { font-size: 13px; font-weight: 600; color: var(--text-1); display: flex; align-items: center; gap: 6px; }
.toggle-desc  { font-size: 11px; color: var(--text-3); margin-top: 2px; }

/* Switch */
.switch { position: relative; display: inline-block; width: 40px; height: 22px; flex-shrink: 0; }
.switch input { opacity: 0; width: 0; height: 0; position: absolute; }
.switch-track {
  position: absolute; inset: 0;
  background: var(--border);
  border-radius: 20px;
  cursor: pointer;
  transition: background .2s;
}
.switch-track::after {
  content: '';
  position: absolute;
  width: 16px; height: 16px;
  left: 3px; top: 3px;
  background: #fff;
  border-radius: 50%;
  transition: transform .2s;
  box-shadow: 0 1px 3px rgba(0,0,0,.2);
}
.switch input:checked + .switch-track { background: var(--brand); }
.switch input:checked + .switch-track::after { transform: translateX(18px); }

/* ── Price display ── */
.price-display {
  font-size: 11px; color: var(--text-3); margin-top: 5px;
  transition: color .2s;
  font-weight: 500;
}
.price-display.has-value { color: var(--green); }

/* ── Sticky sidebar action card ── */
.action-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow);
  overflow: hidden;
  position: sticky;
  top: 76px;
}
.action-card-head {
  padding: 14px 18px;
  border-bottom: 1px solid var(--border);
  background: var(--surface-2);
}
.action-card-title { font-size: 13px; font-weight: 700; color: var(--text-1); }
.action-card-body  { padding: 18px; }

/* Menu preview card inside sidebar */
.menu-preview {
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  margin-bottom: 16px;
  background: var(--surface-2);
}
.mp-img {
  height: 160px;
  background: var(--surface-3);
  display: flex; align-items: center; justify-content: center;
  color: var(--text-3); font-size: 40px;
  overflow: hidden;
}
.mp-img img { width: 100%; height: 100%; object-fit: cover; display: none; }
.mp-body { padding: 14px; }
.mp-category { font-size: 10px; font-weight: 600; color: var(--brand); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 4px; }
.mp-name     { font-size: 14px; font-weight: 700; color: var(--text-1); margin-bottom: 5px; min-height: 20px; }
.mp-name.placeholder { color: var(--text-3); font-weight: 400; font-style: italic; }
.mp-price    { font-size: 18px; font-weight: 800; color: var(--brand); }
.mp-price.placeholder { color: var(--text-3); font-size: 12px; font-weight: 400; font-style: italic; }
.mp-badges   { display: flex; gap: 4px; margin-top: 8px; flex-wrap: wrap; }
.mp-badge {
  font-size: 10px; font-weight: 600;
  padding: 2px 8px; border-radius: 20px;
}
.mp-badge-green  { background: var(--green-light); color: #065F46; }
.mp-badge-star   { background: var(--yellow-light); color: #78350F; }
.mp-badge-grey   { background: var(--surface-3); color: var(--text-3); }

/* Submit button */
.btn-submit {
  width: 100%;
  padding: 11px 16px;
  background: var(--brand);
  color: #fff;
  border: none;
  border-radius: var(--radius-sm);
  font-size: 14px; font-weight: 700; font-family: 'Inter', sans-serif;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  transition: background .15s, transform .1s, box-shadow .15s;
  box-shadow: 0 2px 8px rgba(255,107,53,.25);
}
.btn-submit:hover { background: var(--brand-dark); box-shadow: 0 4px 12px rgba(255,107,53,.35); }
.btn-submit:active { transform: scale(.98); }
.btn-submit i { font-size: 16px; }

.btn-cancel {
  width: 100%;
  padding: 9px 16px;
  background: var(--surface);
  color: var(--text-2);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  font-size: 13px; font-weight: 600; font-family: 'Inter', sans-serif;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: 6px;
  text-decoration: none;
  transition: all .15s;
  margin-top: 8px;
}
.btn-cancel:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); text-decoration: none; }

/* ── Back link ── */
.back-link {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 12px; font-weight: 500; color: var(--text-3);
  text-decoration: none; margin-bottom: 16px;
  transition: color .15s;
}
.back-link:hover { color: var(--brand); text-decoration: none; }
.back-link i { font-size: 14px; }
</style>
@endpush

@section('content')
<a href="{{ route('admin.menu.index') }}" class="back-link">
  <i class="bi bi-arrow-left"></i> Kembali ke Menu
</a>

<form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data" id="menuForm">
@csrf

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
            <option value="">Pilih kategori...</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}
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
                 value="{{ old('name') }}"
                 placeholder="Contoh: Nasi Goreng Spesial" required
                 autocomplete="off">
          @error('name')
            <div class="fo-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="fo-group">
          <label class="fo-label">Deskripsi</label>
          <textarea name="description" class="fo-control" rows="3"
                    placeholder="Ceritakan keistimewaan menu ini...">{{ old('description') }}</textarea>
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
                   value="{{ old('price') }}"
                   placeholder="0" min="0" required>
          </div>
          <div class="price-display" id="priceDisplay">Masukkan harga menu</div>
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
                 value="{{ old('stock') }}"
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
          <div class="toggle-info">
            <div class="toggle-label"><i class="bi bi-check-circle" style="color:var(--green)"></i> Tersedia</div>
            <div class="toggle-desc">Menu tampil dan dapat dipesan pelanggan</div>
          </div>
          <label class="switch">
            <input type="checkbox" name="is_available" value="1"
                   id="swAvailable"
                   {{ old('is_available', '1') ? 'checked' : '' }}>
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="toggle-row">
          <div class="toggle-info">
            <div class="toggle-label">⭐ Unggulan</div>
            <div class="toggle-desc">Tampil di bagian rekomendasi / featured</div>
          </div>
          <label class="switch">
            <input type="checkbox" name="is_featured" value="1"
                   id="swFeatured"
                   {{ old('is_featured') ? 'checked' : '' }}>
            <span class="switch-track"></span>
          </label>
        </div>

      </div>
    </div>

  </div>{{-- /kolom kiri --}}

  {{-- ══ KOLOM KANAN (sidebar) ══ --}}
  <div>
    <div class="action-card">
      <div class="action-card-head">
        <div class="action-card-title">Pratinjau & Simpan</div>
      </div>
      <div class="action-card-body">

        {{-- Live preview --}}
        <div class="menu-preview">
          <div class="mp-img" id="prevImgWrap">
            🍽
            <img id="prevImg" src="" alt="">
          </div>
          <div class="mp-body">
            <div class="mp-category" id="prevCategory">Pilih kategori</div>
            <div class="mp-name placeholder" id="prevName">Nama menu akan muncul di sini</div>
            <div class="mp-price placeholder" id="prevPrice">Belum ada harga</div>
            <div class="mp-badges" id="prevBadges">
              <span class="mp-badge mp-badge-green" id="badgeAvail" style="display:none">● Tersedia</span>
              <span class="mp-badge mp-badge-star" id="badgeFeat" style="display:none">⭐ Unggulan</span>
              <span class="mp-badge mp-badge-grey" id="badgeUnavail">● Tidak tersedia</span>
            </div>
          </div>
        </div>

        {{-- Foto Menu --}}
        <div class="fo-group" style="margin-bottom:16px">
          <label class="fo-label"><i class="bi bi-image" style="color:var(--text-3)"></i> Foto Menu</label>
          <div class="img-upload-zone" id="uploadZone">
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
          <i class="bi bi-check-lg"></i> Simpan Menu
        </button>
        <a href="{{ route('admin.menu.index') }}" class="btn-cancel">
          <i class="bi bi-x"></i> Batal
        </a>

      </div>
    </div>
  </div>{{-- /kolom kanan --}}

</div>
</form>
@endsection

@push('scripts')
<script>
(function(){

  /* ── Live preview helpers ── */
  var inputName     = document.getElementById('inputName');
  var inputPrice    = document.getElementById('inputPrice');
  var selCategory   = document.getElementById('selCategory');
  var swAvailable   = document.getElementById('swAvailable');
  var swFeatured    = document.getElementById('swFeatured');
  var prevName      = document.getElementById('prevName');
  var prevPrice     = document.getElementById('prevPrice');
  var prevCategory  = document.getElementById('prevCategory');
  var priceDisplay  = document.getElementById('priceDisplay');
  var badgeAvail    = document.getElementById('badgeAvail');
  var badgeFeat     = document.getElementById('badgeFeat');
  var badgeUnavail  = document.getElementById('badgeUnavail');

  function updatePreview(){
    /* Nama */
    var name = inputName.value.trim();
    if(name){
      prevName.textContent = name;
      prevName.classList.remove('placeholder');
    } else {
      prevName.textContent = 'Nama menu akan muncul di sini';
      prevName.classList.add('placeholder');
    }

    /* Harga */
    var price = parseFloat(inputPrice.value);
    if(inputPrice.value && !isNaN(price)){
      prevPrice.textContent = 'Rp ' + price.toLocaleString('id-ID');
      prevPrice.classList.remove('placeholder');
      priceDisplay.textContent = 'Rp ' + price.toLocaleString('id-ID');
      priceDisplay.classList.add('has-value');
    } else {
      prevPrice.textContent = 'Belum ada harga';
      prevPrice.classList.add('placeholder');
      priceDisplay.textContent = 'Masukkan harga menu';
      priceDisplay.classList.remove('has-value');
    }

    /* Kategori */
    var opt = selCategory.options[selCategory.selectedIndex];
    prevCategory.textContent = opt && opt.value ? opt.text : 'Pilih kategori';

    /* Badge tersedia */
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
  updatePreview();

  /* ── Image upload & preview ── */
  var inputImage    = document.getElementById('inputImage');
  var uploadZone    = document.getElementById('uploadZone');
  var imgPreviewWrap= document.getElementById('imgPreviewWrap');
  var imgPreviewEl  = document.getElementById('imgPreviewEl');
  var prevImg       = document.getElementById('prevImg');
  var prevImgWrap   = document.getElementById('prevImgWrap');
  var imgRemoveBtn  = document.getElementById('imgRemoveBtn');

  function showPreview(file){
    if(!file || !file.type.startsWith('image/')) return;
    var reader = new FileReader();
    reader.onload = function(e){
      imgPreviewEl.src = e.target.result;
      imgPreviewWrap.style.display = 'block';
      uploadZone.style.display = 'none';
      /* update sidebar preview */
      prevImg.src = e.target.result;
      prevImg.style.display = 'block';
      prevImgWrap.style.fontSize = '0';
    };
    reader.readAsDataURL(file);
  }

  inputImage.addEventListener('change', function(){
    if(this.files && this.files[0]) showPreview(this.files[0]);
  });

  /* Drag & drop */
  uploadZone.addEventListener('dragover', function(e){
    e.preventDefault();
    this.classList.add('dragover');
  });
  uploadZone.addEventListener('dragleave', function(){
    this.classList.remove('dragover');
  });
  uploadZone.addEventListener('drop', function(e){
    e.preventDefault();
    this.classList.remove('dragover');
    var file = e.dataTransfer.files[0];
    if(file){
      /* assign to file input for form submission */
      var dt = new DataTransfer();
      dt.items.add(file);
      inputImage.files = dt.files;
      showPreview(file);
    }
  });

  /* Remove image */
  imgRemoveBtn.addEventListener('click', function(){
    inputImage.value = '';
    imgPreviewWrap.style.display = 'none';
    uploadZone.style.display = 'block';
    prevImg.src = '';
    prevImg.style.display = 'none';
    prevImgWrap.style.fontSize = '';
  });

})();
</script>
@endpush