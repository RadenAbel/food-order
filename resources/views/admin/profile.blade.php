@extends('admin.layout')
@section('title', 'Edit Profil')

@section('breadcrumb')
  <a href="{{ route('admin.profile.edit') }}">Edit Profile</a>
@endsection

@push('styles')
<style>
/* ─── LAYOUT ─── */
.profile-page { max-width: 100%; }
.profile-grid {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 20px;
  align-items: start;
}

/* ─── HERO CARD ─── */
.profile-hero {
  background: linear-gradient(135deg, #111827 0%, #1F2937 50%, #111827 100%);
  border-radius: var(--radius-xl, 18px);
  padding: 28px 32px;
  margin-bottom: 20px;
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(255,255,255,.06);
}
.profile-hero::before {
  content: '';
  position: absolute; inset: 0;
  background: radial-gradient(ellipse 60% 80% at 80% 50%, rgba(255,107,53,.14) 0%, transparent 60%);
  pointer-events: none;
}
.profile-hero::after {
  content: '';
  position: absolute; inset: 0;
  background-image: radial-gradient(rgba(255,255,255,.04) 1px, transparent 1px);
  background-size: 24px 24px;
  pointer-events: none;
}
.profile-hero-inner {
  position: relative; z-index: 1;
  display: flex; align-items: center; gap: 20px;
  flex-wrap: wrap;
}
.profile-avatar {
  width: 72px; height: 72px; border-radius: 50%;
  background: linear-gradient(135deg, var(--brand, #FF6B35), #FF9A6C);
  display: flex; align-items: center; justify-content: center;
  font-size: 28px; font-weight: 800; color: #fff; flex-shrink: 0;
  box-shadow: 0 0 0 4px rgba(255,107,53,.2), 0 8px 20px rgba(255,107,53,.3);
  position: relative;
}
.avatar-online {
  position: absolute; bottom: 3px; right: 3px;
  width: 13px; height: 13px; border-radius: 50%;
  background: #22C55E; border: 2px solid #111827;
}
.profile-hero-info { flex: 1; min-width: 0; }
.profile-hero-name { font-size: 20px; font-weight: 800; color: #fff; margin-bottom: 3px; letter-spacing: -.3px; }
.profile-hero-email { font-size: 13px; color: rgba(255,255,255,.45); margin-bottom: 10px; }
.profile-hero-badges { display: flex; gap: 7px; flex-wrap: wrap; }
.hbadge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 11px; border-radius: 20px;
  font-size: 11px; font-weight: 700;
}
.hbadge-admin { background: rgba(255,107,53,.15); color: #FF9A6C; border: 1px solid rgba(255,107,53,.25); }
.hbadge-active { background: rgba(34,197,94,.12); color: #4ADE80; border: 1px solid rgba(34,197,94,.2); }

/* ─── TABS ─── */
.profile-tabs {
  display: flex; gap: 4px;
  background: var(--surface-2, #F7F7F8);
  border-radius: 12px; padding: 4px;
  margin-bottom: 20px;
}
.ptab {
  flex: 1; padding: 9px 16px;
  border-radius: 9px; border: none;
  font-size: 13px; font-weight: 600;
  font-family: 'Inter', sans-serif;
  cursor: pointer; transition: all .18s;
  color: var(--text-2, #555);
  background: transparent;
  display: flex; align-items: center; justify-content: center; gap: 6px;
}
.ptab:hover { color: var(--text-1, #111); }
.ptab.active {
  background: #fff;
  color: var(--brand, #FF6B35);
  box-shadow: 0 1px 6px rgba(0,0,0,.08);
}

/* ─── PANELS ─── */
.tab-panel { display: none; }
.tab-panel.active { display: block; animation: panel-in .2s ease; }
@keyframes panel-in { from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:translateY(0)} }

/* ─── CARD ─── */
.pcard {
  background: var(--surface, #fff);
  border-radius: var(--radius-lg, 14px);
  border: 1px solid var(--border, rgba(0,0,0,.07));
  overflow: hidden;
  margin-bottom: 16px;
}
.pcard:last-child { margin-bottom: 0; }
.pcard-head {
  padding: 14px 18px;
  border-bottom: 1px solid var(--border, rgba(0,0,0,.07));
  display: flex; align-items: center; justify-content: space-between;
}
.pcard-title { font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 8px; }
.pcard-title i { font-size: 15px; color: var(--brand, #FF6B35); }
.pcard-badge { font-size: 11px; font-weight: 600; padding: 2px 9px; border-radius: 20px; }
.pcard-body { padding: 18px; }

/* ─── SECTION TITLE ─── */
.fsec-title {
  font-size: 10px; font-weight: 700; text-transform: uppercase;
  letter-spacing: .8px; color: var(--text-3, #999);
  margin-bottom: 14px; padding-bottom: 8px;
  border-bottom: 1px solid var(--border, rgba(0,0,0,.06));
  display: flex; align-items: center; gap: 6px;
}

/* ─── INPUT GROUPS ─── */
.ig { margin-bottom: 16px; }
.ig:last-child { margin-bottom: 0; }
.ig-label {
  font-size: 12px; font-weight: 600; color: var(--text-2, #555);
  margin-bottom: 6px; display: flex; align-items: center; gap: 5px;
}
.ig-label .req { color: var(--brand, #FF6B35); }
.ig-wrap { position: relative; }
.ig-icon {
  position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
  font-size: 14px; color: var(--text-3, #999);
  pointer-events: none; transition: color .15s;
}
.ig-input {
  width: 100%; padding: 11px 14px 11px 36px;
  border: 1.5px solid var(--border, rgba(0,0,0,.08));
  border-radius: 10px;
  font-size: 14px; font-family: 'Inter', sans-serif;
  color: var(--text-1, #111); background: var(--surface-2, #F7F7F8);
  outline: none; transition: all .15s;
}
.ig-input:hover { border-color: #D1D5DB; background: #fff; }
.ig-input:focus { border-color: var(--brand, #FF6B35); background: #fff; box-shadow: 0 0 0 3px rgba(255,107,53,.08); }
.ig-wrap:focus-within .ig-icon { color: var(--brand, #FF6B35); }
.ig-suffix {
  position: absolute; right: 11px; top: 50%; transform: translateY(-50%);
  background: none; border: none; color: var(--text-3, #999);
  font-size: 15px; cursor: pointer; padding: 4px; line-height: 1; transition: color .14s;
}
.ig-suffix:hover { color: var(--text-1, #111); }
.ig-hint { font-size: 11px; color: var(--text-3, #999); margin-top: 5px; display: flex; align-items: center; gap: 4px; }
.ig-err { font-size: 11px; color: #EF4444; margin-top: 5px; display: flex; align-items: center; gap: 4px; }

/* ─── PASSWORD STRENGTH ─── */
.pw-strength { margin-top: 9px; }
.pw-bars { display: flex; gap: 4px; margin-bottom: 4px; }
.pw-bar { flex: 1; height: 3px; border-radius: 2px; background: var(--border, rgba(0,0,0,.08)); transition: background .25s; }
.pw-bar.weak { background: #EF4444; }
.pw-bar.fair { background: #F59E0B; }
.pw-bar.good { background: #3B82F6; }
.pw-bar.strong { background: #22C55E; }
.pw-lbl { font-size: 11px; font-weight: 600; color: var(--text-3, #999); }
.pw-lbl.weak { color: #EF4444; }
.pw-lbl.fair { color: #F59E0B; }
.pw-lbl.good { color: #3B82F6; }
.pw-lbl.strong { color: #22C55E; }

/* ─── MATCH INDICATOR ─── */
.pw-match { font-size: 11px; margin-top: 5px; display: flex; align-items: center; gap: 4px; }
.pw-match.ok { color: #22C55E; }
.pw-match.no { color: #EF4444; }

/* ─── SECURITY LIST ─── */
.sec-list { display: flex; flex-direction: column; gap: 8px; }
.sec-item {
  display: flex; align-items: center; gap: 11px;
  padding: 11px 13px; border-radius: 10px;
  background: var(--surface-2, #F7F7F8);
  border: 1px solid var(--border, rgba(0,0,0,.05));
}
.sec-ico {
  width: 32px; height: 32px; border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; flex-shrink: 0;
}
.sec-ico.ok { background: rgba(34,197,94,.1); color: #22C55E; }
.sec-ico.warn { background: rgba(245,158,11,.1); color: #F59E0B; }
.sec-title-sm { font-size: 13px; font-weight: 600; }
.sec-desc { font-size: 11px; color: var(--text-3, #999); margin-top: 1px; }

/* ─── BUTTONS ─── */
.action-row { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.btn-save {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 11px 22px; border-radius: 10px; border: none;
  background: var(--brand, #FF6B35); color: #fff;
  font-size: 14px; font-weight: 700; font-family: 'Inter', sans-serif;
  cursor: pointer; transition: all .15s;
  box-shadow: 0 4px 14px rgba(255,107,53,.3);
}
.btn-save:hover { background: #E85A24; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(255,107,53,.38); }
.btn-save:active { transform: scale(.99); }
.btn-save.loading { opacity: .8; pointer-events: none; }
.btn-cancel {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 11px 18px; border-radius: 10px;
  background: var(--surface-2, #F7F7F8);
  border: 1.5px solid var(--border, rgba(0,0,0,.08));
  color: var(--text-2, #555);
  font-size: 14px; font-weight: 600; font-family: 'Inter', sans-serif;
  cursor: pointer; transition: all .15s; text-decoration: none;
}
.btn-cancel:hover { border-color: var(--brand, #FF6B35); color: var(--brand, #FF6B35); text-decoration: none; }

/* ─── SUCCESS BANNER ─── */
.success-banner {
  display: flex; align-items: center; gap: 10px;
  background: rgba(34,197,94,.08); border: 1px solid rgba(34,197,94,.2);
  border-radius: 10px; padding: 11px 13px; margin-bottom: 16px;
  animation: banner-in .3s ease;
}
@keyframes banner-in { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
.success-banner i { color: #22C55E; font-size: 16px; flex-shrink: 0; }
.success-banner span { font-size: 13px; font-weight: 600; color: #065F46; }

/* ─── SIDEBAR CARDS ─── */
.side-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 11px 16px; border-bottom: 1px solid var(--border, rgba(0,0,0,.06));
  gap: 8px;
}
.side-row:last-child { border-bottom: none; }
.side-label { font-size: 12px; color: var(--text-3, #999); flex-shrink: 0; }
.side-val { font-size: 13px; font-weight: 600; text-align: right; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 180px; }

.tip-item { display: flex; gap: 10px; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid var(--border, rgba(0,0,0,.05)); }
.tip-item:last-child { border-bottom: none; padding-bottom: 0; }
.tip-ico {
  width: 28px; height: 28px; border-radius: 7px;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; flex-shrink: 0;
}
.tip-t { font-size: 12px; font-weight: 700; margin-bottom: 2px; }
.tip-s { font-size: 11px; color: var(--text-3, #999); line-height: 1.45; }

/* ─── DANGER ZONE ─── */
.danger-card { border-color: #FECACA !important; }
.danger-card .pcard-head { background: #FEF2F2; }
.danger-card .pcard-title { color: #991B1B !important; }
.danger-card .pcard-title i { color: #EF4444 !important; }
.btn-logout {
  width: 100%; padding: 9px; border: 1.5px solid #FECACA;
  border-radius: 8px; background: #fff; color: #EF4444;
  font-size: 13px; font-weight: 700; font-family: 'Inter', sans-serif;
  cursor: pointer; display: flex; align-items: center;
  justify-content: center; gap: 6px; transition: all .15s;
}
.btn-logout:hover { background: #EF4444; color: #fff; border-color: #EF4444; }

/* ─── SPIN ─── */
@keyframes spin { to { transform: rotate(360deg); } }
.spin-ico { display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }

/* ─── RESPONSIVE ─── */
@media (max-width: 960px) {
  .profile-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .profile-hero { padding: 18px 20px; }
  .profile-avatar { width: 58px; height: 58px; font-size: 22px; }
  .profile-hero-name { font-size: 17px; }
  .ptab span { display: none; }
  .action-row { flex-direction: column; align-items: stretch; }
  .btn-save, .btn-cancel { justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="profile-page">

  {{-- ── HERO ── --}}
  <div class="profile-hero">
    <div class="profile-hero-inner">
      <div class="profile-avatar" id="avatarCircle">
        {{ strtoupper(substr($user->name, 0, 1)) }}
        <span class="avatar-online"></span>
      </div>
      <div class="profile-hero-info">
        <div class="profile-hero-name" id="heroName">{{ $user->name }}</div>
        <div class="profile-hero-email" id="heroEmail">{{ $user->email }}</div>
        <div class="profile-hero-badges">
          <span class="hbadge hbadge-admin"><i class="bi bi-shield-fill"></i> Administrator</span>
          <span class="hbadge hbadge-active"><i class="bi bi-circle-fill" style="font-size:7px"></i> Aktif</span>
        </div>
      </div>
    </div>
  </div>

  <div class="profile-grid">

    {{-- ── KIRI: TABS + FORM ── --}}
    <div>
      {{-- Tabs --}}
      <div class="profile-tabs">
        <button class="ptab active" id="tab-btn-info" onclick="switchTab('info',this)">
          <i class="bi bi-person"></i> <span>Informasi Akun</span>
        </button>
        <button class="ptab" id="tab-btn-security" onclick="switchTab('security',this)">
          <i class="bi bi-lock"></i> <span>Keamanan</span>
        </button>
      </div>

      {{-- Success --}}
      @if(session('success'))
        <div class="success-banner">
          <i class="bi bi-check-circle-fill"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      {{-- ═══ TAB: INFO ═══ --}}
      <div class="tab-panel active" id="tab-info">
        <form method="POST" action="{{ route('admin.profile.update') }}" id="infoForm">
          @csrf @method('PATCH')
          <input type="hidden" name="tab" value="info">

          <div class="pcard">
            <div class="pcard-head">
              <div class="pcard-title"><i class="bi bi-person-circle"></i> Data Pribadi</div>
              <span class="pcard-badge" style="background:rgba(255,107,53,.1);color:var(--brand)">Dapat diubah</span>
            </div>
            <div class="pcard-body">
              <div class="fsec-title"><i class="bi bi-pencil-square"></i> Edit Informasi</div>

              <div class="ig">
                <div class="ig-label">Nama Lengkap <span class="req">*</span></div>
                <div class="ig-wrap">
                  <i class="bi bi-person ig-icon"></i>
                  <input type="text" name="name" id="nameInput" class="ig-input"
                         placeholder="Nama lengkap Anda"
                         value="{{ old('name', $user->name) }}" required
                         oninput="previewName(this.value)">
                </div>
                @error('name')
                  <div class="ig-err"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
                <div class="ig-hint"><i class="bi bi-info-circle"></i> Nama ditampilkan di sidebar admin</div>
              </div>

              <div class="ig">
                <div class="ig-label">Alamat Email <span class="req">*</span></div>
                <div class="ig-wrap">
                  <i class="bi bi-envelope ig-icon"></i>
                  <input type="email" name="email" id="emailInput" class="ig-input"
                         placeholder="email@domain.com"
                         value="{{ old('email', $user->email) }}" required
                         oninput="previewEmail(this.value)">
                </div>
                @error('email')
                  <div class="ig-err"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
                <div class="ig-hint"><i class="bi bi-info-circle"></i> Digunakan untuk login ke dashboard</div>
              </div>
            </div>
          </div>

          <div class="action-row">
            <button type="submit" class="btn-save" id="infoSaveBtn">
              <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn-cancel">
              <i class="bi bi-x"></i> Batal
            </a>
          </div>
        </form>
      </div>

      {{-- ═══ TAB: SECURITY ═══ --}}
      <div class="tab-panel" id="tab-security">
        <form method="POST" action="{{ route('admin.profile.update') }}" id="secForm">
          @csrf @method('PATCH')
          <input type="hidden" name="tab" value="security">

          {{-- Status keamanan --}}
          <div class="pcard">
            <div class="pcard-head">
              <div class="pcard-title"><i class="bi bi-shield-check"></i> Status Keamanan</div>
            </div>
            <div class="pcard-body">
              <div class="sec-list">
                <div class="sec-item">
                  <div class="sec-ico ok"><i class="bi bi-check-lg"></i></div>
                  <div>
                    <div class="sec-title-sm">Autentikasi aktif</div>
                    <div class="sec-desc">Akun dilindungi dengan password</div>
                  </div>
                </div>
                <div class="sec-item">
                  <div class="sec-ico ok"><i class="bi bi-person-check"></i></div>
                  <div>
                    <div class="sec-title-sm">Sesi login aktif</div>
                    <div class="sec-desc">Login sebagai {{ $user->name }}</div>
                  </div>
                </div>
                <div class="sec-item">
                  <div class="sec-ico warn"><i class="bi bi-key"></i></div>
                  <div>
                    <div class="sec-title-sm">Ganti password berkala</div>
                    <div class="sec-desc">Direkomendasikan setiap 3 bulan sekali</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- Ubah password --}}
          <div class="pcard">
            <div class="pcard-head">
              <div class="pcard-title"><i class="bi bi-lock-fill"></i> Ubah Password</div>
              <span class="pcard-badge" style="background:rgba(245,158,11,.1);color:#F59E0B">Opsional</span>
            </div>
            <div class="pcard-body">
              <div class="fsec-title"><i class="bi bi-shield-lock"></i> Password Baru</div>

              <div class="ig">
                <div class="ig-label">Password Lama</div>
                <div class="ig-wrap">
                  <i class="bi bi-lock ig-icon"></i>
                  <input type="password" name="current_password" id="pwCurrent"
                         class="ig-input" placeholder="Masukkan password lama">
                  <button type="button" class="ig-suffix" onclick="togglePw('pwCurrent',this)">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
                @error('current_password')
                  <div class="ig-err"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
              </div>

              <div class="ig">
                <div class="ig-label">Password Baru</div>
                <div class="ig-wrap">
                  <i class="bi bi-lock-fill ig-icon"></i>
                  <input type="password" name="password" id="pwNew"
                         class="ig-input" placeholder="Minimal 8 karakter"
                         oninput="checkStrength(this.value); checkMatch()">
                  <button type="button" class="ig-suffix" onclick="togglePw('pwNew',this)">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
                @error('password')
                  <div class="ig-err"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
                <div class="pw-strength" id="strWrap" style="display:none">
                  <div class="pw-bars">
                    <div class="pw-bar" id="b1"></div>
                    <div class="pw-bar" id="b2"></div>
                    <div class="pw-bar" id="b3"></div>
                    <div class="pw-bar" id="b4"></div>
                  </div>
                  <div class="pw-lbl" id="strLbl"></div>
                </div>
              </div>

              <div class="ig">
                <div class="ig-label">Konfirmasi Password Baru</div>
                <div class="ig-wrap">
                  <i class="bi bi-lock-fill ig-icon"></i>
                  <input type="password" name="password_confirmation" id="pwConfirm"
                         class="ig-input" placeholder="Ulangi password baru"
                         oninput="checkMatch()">
                  <button type="button" class="ig-suffix" onclick="togglePw('pwConfirm',this)">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
                <div class="pw-match" id="matchMsg" style="display:none"></div>
              </div>
            </div>
          </div>

          <div class="action-row">
            <button type="submit" class="btn-save" id="secSaveBtn">
              <i class="bi bi-shield-check"></i> Simpan Keamanan
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn-cancel">
              <i class="bi bi-x"></i> Batal
            </a>
          </div>
        </form>
      </div>
    </div>

    {{-- ── KANAN: SIDEBAR ── --}}
    <div style="display:flex;flex-direction:column;gap:16px">

      {{-- Ringkasan akun --}}
      <div class="pcard">
        <div class="pcard-head">
          <div class="pcard-title"><i class="bi bi-person-badge"></i> Ringkasan Akun</div>
        </div>
        <div class="pcard-body" style="padding:0">
          <div class="side-row">
            <span class="side-label">Nama</span>
            <span class="side-val" id="sidebarName">{{ $user->name }}</span>
          </div>
          <div class="side-row">
            <span class="side-label">Email</span>
            <span class="side-val" id="sidebarEmail">{{ $user->email }}</span>
          </div>
          <div class="side-row">
            <span class="side-label">Role</span>
            <span style="font-size:11px;font-weight:700;background:rgba(255,107,53,.1);color:var(--brand);padding:3px 9px;border-radius:20px">Administrator</span>
          </div>
          <div class="side-row">
            <span class="side-label">Status</span>
            <span style="font-size:11px;font-weight:700;background:rgba(34,197,94,.1);color:#22C55E;padding:3px 9px;border-radius:20px;display:flex;align-items:center;gap:4px">
              <span style="width:5px;height:5px;border-radius:50%;background:#22C55E;display:inline-block"></span> Aktif
            </span>
          </div>
          <div class="side-row" style="border-bottom:none">
            <span class="side-label">Bergabung</span>
            <span class="side-val">{{ $user->created_at->format('d M Y') }}</span>
          </div>
        </div>
      </div>

      {{-- Tips keamanan --}}
      <div class="pcard">
        <div class="pcard-head">
          <div class="pcard-title"><i class="bi bi-lightbulb"></i> Tips Keamanan</div>
        </div>
        <div class="pcard-body" style="padding:14px 16px">
          <div class="tip-item">
            <div class="tip-ico" style="background:rgba(59,130,246,.1)"><i class="bi bi-key-fill" style="color:#3B82F6"></i></div>
            <div>
              <div class="tip-t">Password kuat</div>
              <div class="tip-s">Kombinasi huruf besar, angka & simbol</div>
            </div>
          </div>
          <div class="tip-item">
            <div class="tip-ico" style="background:rgba(34,197,94,.1)"><i class="bi bi-arrow-repeat" style="color:#22C55E"></i></div>
            <div>
              <div class="tip-t">Ganti berkala</div>
              <div class="tip-s">Ubah password setiap 3 bulan sekali</div>
            </div>
          </div>
          <div class="tip-item">
            <div class="tip-ico" style="background:rgba(245,158,11,.1)"><i class="bi bi-box-arrow-right" style="color:#F59E0B"></i></div>
            <div>
              <div class="tip-t">Selalu logout</div>
              <div class="tip-s">Logout setelah pakai perangkat bersama</div>
            </div>
          </div>
        </div>
      </div>

      {{-- Aktivitas cepat --}}
      <div class="pcard">
        <div class="pcard-head">
          <div class="pcard-title"><i class="bi bi-lightning"></i> Aksi Cepat</div>
        </div>
        <div class="pcard-body" style="padding:10px 12px;display:flex;flex-direction:column;gap:6px">
          <a href="{{ route('admin.dashboard') }}"
             style="display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:9px;background:var(--surface-2);text-decoration:none;color:var(--text-1);font-size:13px;font-weight:600;transition:background .14s"
             onmouseover="this.style.background='var(--brand-light,rgba(255,107,53,.08))'"
             onmouseout="this.style.background='var(--surface-2)'">
            <i class="bi bi-grid" style="color:var(--brand);font-size:14px"></i> Ke Dashboard
          </a>
          <a href="{{ route('admin.orders.index') }}"
             style="display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:9px;background:var(--surface-2);text-decoration:none;color:var(--text-1);font-size:13px;font-weight:600;transition:background .14s"
             onmouseover="this.style.background='var(--brand-light,rgba(255,107,53,.08))'"
             onmouseout="this.style.background='var(--surface-2)'">
            <i class="bi bi-receipt" style="color:var(--brand);font-size:14px"></i> Lihat Pesanan
          </a>
          <a href="{{ route('admin.menu.index') }}"
             style="display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:9px;background:var(--surface-2);text-decoration:none;color:var(--text-1);font-size:13px;font-weight:600;transition:background .14s"
             onmouseover="this.style.background='var(--brand-light,rgba(255,107,53,.08))'"
             onmouseout="this.style.background='var(--surface-2)'">
            <i class="bi bi-journal-text" style="color:var(--brand);font-size:14px"></i> Kelola Menu
          </a>
        </div>
      </div>

      {{-- Danger zone --}}
      <div class="pcard danger-card">
        <div class="pcard-head">
          <div class="pcard-title" style="color:#991B1B"><i class="bi bi-exclamation-triangle" style="color:#EF4444"></i> Zona Berbahaya</div>
        </div>
        <div class="pcard-body">
          <p style="font-size:12px;color:var(--text-2);margin-bottom:12px;line-height:1.5">
            Logout dari semua sesi jika akun Anda diakses orang lain.
          </p>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
              <i class="bi bi-box-arrow-right"></i> Logout Sekarang
            </button>
          </form>
        </div>
      </div>

    </div>
    {{-- ── END KANAN ── --}}

  </div>
</div>
@endsection

@push('scripts')
<script>
/* ── TABS ── */
function switchTab(tab, btn) {
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.ptab').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + tab).classList.add('active');
  btn.classList.add('active');
}

/* ── LIVE PREVIEW ── */
function previewName(val) {
  var v = val || '{{ $user->name }}';
  document.getElementById('heroName').textContent = v;
  var a = document.getElementById('avatarCircle');
  a.childNodes[0].textContent = v.charAt(0).toUpperCase();
  document.getElementById('sidebarName').textContent = v;
}
function previewEmail(val) {
  var v = val || '{{ $user->email }}';
  document.getElementById('heroEmail').textContent = v;
  document.getElementById('sidebarEmail').textContent = v;
}

/* ── PASSWORD TOGGLE ── */
function togglePw(id, btn) {
  var inp = document.getElementById(id);
  var ico = btn.querySelector('i');
  if (inp.type === 'password') {
    inp.type = 'text'; ico.className = 'bi bi-eye-slash';
  } else {
    inp.type = 'password'; ico.className = 'bi bi-eye';
  }
}

/* ── PASSWORD STRENGTH ── */
function checkStrength(val) {
  var wrap = document.getElementById('strWrap');
  var lbl  = document.getElementById('strLbl');
  if (!val) { wrap.style.display = 'none'; return; }
  wrap.style.display = 'block';
  var score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  var cls = ['weak','fair','good','strong'][score-1] || 'weak';
  var lab = ['Lemah','Cukup','Baik','Kuat'];
  ['b1','b2','b3','b4'].forEach(function(id, i) {
    document.getElementById(id).className = 'pw-bar' + (i < score ? ' ' + cls : '');
  });
  lbl.className = 'pw-lbl ' + cls;
  lbl.textContent = 'Kekuatan: ' + (lab[score-1] || 'Sangat Lemah');
}

/* ── PASSWORD MATCH ── */
function checkMatch() {
  var pw1 = document.getElementById('pwNew').value;
  var pw2 = document.getElementById('pwConfirm').value;
  var msg = document.getElementById('matchMsg');
  if (!pw2) { msg.style.display = 'none'; return; }
  msg.style.display = 'flex';
  if (pw1 === pw2) {
    msg.className = 'pw-match ok';
    msg.innerHTML = '<i class="bi bi-check-circle-fill"></i> Password cocok';
  } else {
    msg.className = 'pw-match no';
    msg.innerHTML = '<i class="bi bi-x-circle-fill"></i> Password tidak cocok';
  }
}

/* ── LOADING ON SUBMIT ── */
document.getElementById('infoForm').addEventListener('submit', function() {
  var btn = document.getElementById('infoSaveBtn');
  btn.classList.add('loading');
  btn.innerHTML = '<span class="spin-ico"></span> Menyimpan...';
});
document.getElementById('secForm').addEventListener('submit', function(e) {
  var pw1 = document.getElementById('pwNew').value;
  var pw2 = document.getElementById('pwConfirm').value;
  if (pw1 && pw1 !== pw2) {
    e.preventDefault();
    var msg = document.getElementById('matchMsg');
    msg.style.display = 'flex';
    msg.className = 'pw-match no';
    msg.innerHTML = '<i class="bi bi-x-circle-fill"></i> Password tidak cocok, periksa kembali';
    document.getElementById('pwConfirm').focus();
    return;
  }
  var btn = document.getElementById('secSaveBtn');
  btn.classList.add('loading');
  btn.innerHTML = '<span class="spin-ico"></span> Menyimpan...';
});

/* ── AUTO SWITCH TAB ON ERROR ── */
@if($errors->has('current_password') || $errors->has('password'))
  switchTab('security', document.getElementById('tab-btn-security'));
@endif
</script>
@endpush