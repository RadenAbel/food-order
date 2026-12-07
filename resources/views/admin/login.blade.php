<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — FoodOrder</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --brand:#FF6B35;--bd:#E85A24;--bl:rgba(255,107,53,.15);
  --glow:rgba(255,107,53,.3);
}
html,body{height:100%;font-family:'Inter',sans-serif}

/* ─── FULL SCREEN ─── */
body{
  min-height:100vh;
  display:grid;
  grid-template-columns:1fr 480px;
  background:#09090B;
  overflow:hidden;
}

/* ─── LEFT: VISUAL PANEL ─── */
.vp{
  position:relative;overflow:hidden;
  display:flex;flex-direction:column;justify-content:space-between;
  padding:44px 48px;
}

/* layered background */
.vp-bg{
  position:absolute;inset:0;
  background:
    radial-gradient(ellipse 80% 60% at 20% 30%, rgba(255,107,53,.18) 0%, transparent 60%),
    radial-gradient(ellipse 60% 80% at 80% 70%, rgba(99,102,241,.14) 0%, transparent 60%),
    radial-gradient(ellipse 50% 50% at 50% 100%, rgba(16,185,129,.1) 0%, transparent 60%),
    linear-gradient(135deg,#0d1117 0%,#111827 50%,#0a0a0f 100%);
}
/* noise texture */
.vp-bg::after{
  content:'';position:absolute;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
  opacity:.4;
}
/* grid */
.vp::before{
  content:'';position:absolute;inset:0;z-index:1;
  background-image:
    linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);
  background-size:40px 40px;
}

/* floating orbs */
.orb{position:absolute;border-radius:50%;filter:blur(80px);animation:orb-float 12s ease-in-out infinite;pointer-events:none}
.o1{width:480px;height:480px;background:rgba(255,107,53,.12);top:-120px;left:-80px;animation-delay:0s}
.o2{width:380px;height:380px;background:rgba(99,102,241,.1);bottom:-60px;right:40px;animation-delay:-5s}
.o3{width:240px;height:240px;background:rgba(16,185,129,.08);top:40%;left:30%;animation-delay:-9s}
@keyframes orb-float{
  0%,100%{transform:translate(0,0) scale(1)}
  33%{transform:translate(20px,-30px) scale(1.04)}
  66%{transform:translate(-15px,20px) scale(.97)}
}

/* vp content */
.vp-content{position:relative;z-index:2;display:flex;flex-direction:column;height:100%}
.vp-logo{display:flex;align-items:center;gap:12px}
.vp-logo-box{
  width:42px;height:42px;border-radius:11px;
  background:linear-gradient(135deg,var(--brand),#FF9A6C);
  display:flex;align-items:center;justify-content:center;
  font-size:20px;
  box-shadow:0 4px 20px var(--glow);
}
.vp-logo-name{font-size:19px;font-weight:800;color:#fff;letter-spacing:-.3px}

.vp-main{flex:1;display:flex;flex-direction:column;justify-content:center;padding:20px 0}
.vp-eyebrow{
  display:inline-flex;align-items:center;gap:6px;
  font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;
  color:var(--brand);background:rgba(255,107,53,.12);
  border:1px solid rgba(255,107,53,.2);
  padding:5px 12px;border-radius:20px;
  margin-bottom:20px;
}
.vp-headline{
  font-size:44px;font-weight:900;color:#fff;
  line-height:1.1;letter-spacing:-1.5px;
  margin-bottom:18px;
}
.vp-headline .grad{
  background:linear-gradient(90deg,#FF6B35 0%,#FF9A6C 50%,#FFB347 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.vp-sub{font-size:14px;color:rgba(255,255,255,.45);line-height:1.8;max-width:380px;margin-bottom:36px}

/* stats row */
.vp-stats{display:flex;gap:24px;margin-bottom:36px}
.vstat{
  background:rgba(255,255,255,.04);
  border:1px solid rgba(255,255,255,.07);
  border-radius:12px;padding:14px 18px;
  text-align:center;flex:1;
}
.vstat-num{font-size:22px;font-weight:800;color:#fff;margin-bottom:2px}
.vstat-lbl{font-size:10px;font-weight:600;color:rgba(255,255,255,.35);letter-spacing:.5px;text-transform:uppercase}

/* feature list */
.vp-features{display:flex;flex-direction:column;gap:8px}
.vf{
  display:flex;align-items:center;gap:12px;
  padding:11px 14px;border-radius:10px;
  background:rgba(255,255,255,.035);
  border:1px solid rgba(255,255,255,.06);
  backdrop-filter:blur(6px);
  animation:slide-up .5s ease both;
}
.vf:nth-child(1){animation-delay:.1s}
.vf:nth-child(2){animation-delay:.2s}
.vf:nth-child(3){animation-delay:.3s}
@keyframes slide-up{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
.vf-dot{width:8px;height:8px;border-radius:50%;background:var(--brand);flex-shrink:0;box-shadow:0 0 8px var(--glow)}
.vf-txt{font-size:13px;font-weight:500;color:rgba(255,255,255,.7)}

.vp-footer{position:relative;z-index:2;font-size:11px;color:rgba(255,255,255,.18)}

/* ─── RIGHT: FORM PANEL ─── */
.fp{
  background:#fff;
  display:flex;align-items:center;justify-content:center;
  padding:40px 40px;
  position:relative;overflow:hidden;
}
/* subtle pattern */
.fp::before{
  content:'';position:absolute;inset:0;
  background-image:radial-gradient(rgba(0,0,0,.03) 1px,transparent 1px);
  background-size:20px 20px;pointer-events:none;
}
/* top accent line */
.fp::after{
  content:'';position:absolute;top:0;left:0;right:0;height:3px;
  background:linear-gradient(90deg,var(--brand),#FF9A6C,#FFB347);
}

.form-box{
  width:100%;max-width:360px;position:relative;z-index:1;
  animation:form-in .5s ease .05s both;
}
@keyframes form-in{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}

/* greeting */
.fgreet{margin-bottom:28px}
.fgreet-hello{font-size:12px;font-weight:600;color:#94A3B8;letter-spacing:.3px;margin-bottom:6px;display:flex;align-items:center;gap:6px}
.fgreet-wave{display:inline-block;animation:wave 2s ease-in-out infinite}
@keyframes wave{0%,100%{transform:rotate(0)}25%{transform:rotate(15deg)}75%{transform:rotate(-5deg)}}
.fgreet-title{font-size:24px;font-weight:800;color:#0F172A;letter-spacing:-.5px;margin-bottom:4px}
.fgreet-sub{font-size:13px;color:#64748B}

/* error */
.aerr{
  display:flex;align-items:center;gap:10px;
  background:#FEF2F2;border:1px solid #FECACA;
  border-radius:10px;padding:11px 13px;margin-bottom:20px;
  animation:err-shake .4s ease;
}
@keyframes err-shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-5px)}40%{transform:translateX(5px)}60%{transform:translateX(-3px)}80%{transform:translateX(3px)}}
.aerr i{color:#EF4444;font-size:15px;flex-shrink:0}
.aerr span{font-size:13px;color:#991B1B;line-height:1.4}

/* field group */
.fg{margin-bottom:16px}
.fg-label{
  display:flex;align-items:center;justify-content:space-between;
  font-size:12px;font-weight:600;color:#374151;
  margin-bottom:6px;letter-spacing:.1px;
}

/* floating label input */
.fl-wrap{
  position:relative;
}
.fl-input{
  width:100%;padding:14px 14px 6px 42px;
  border:1.5px solid #E5E7EB;border-radius:10px;
  font-size:14px;font-family:'Inter',sans-serif;
  color:#0F172A;background:#FAFAFA;outline:none;
  transition:all .18s;height:52px;
  appearance:none;
}
.fl-input:hover{border-color:#CBD5E1;background:#fff}
.fl-input:focus{border-color:var(--brand);background:#fff;box-shadow:0 0 0 3px rgba(255,107,53,.08)}
.fl-input.has-val,
.fl-input:focus{padding-top:18px;padding-bottom:2px}
.fl-label{
  position:absolute;left:42px;top:50%;transform:translateY(-50%);
  font-size:14px;font-weight:500;color:#94A3B8;
  pointer-events:none;transition:all .18s;white-space:nowrap;
}
.fl-input:focus ~ .fl-label,
.fl-input.has-val ~ .fl-label{
  top:10px;transform:translateY(0);
  font-size:10px;font-weight:700;color:var(--brand);letter-spacing:.3px;text-transform:uppercase;
}
.fl-icon{
  position:absolute;left:13px;top:50%;transform:translateY(-50%);
  font-size:16px;color:#CBD5E1;transition:color .18s;pointer-events:none;
}
.fl-wrap:focus-within .fl-icon{color:var(--brand)}
.fl-pw-btn{
  position:absolute;right:12px;top:50%;transform:translateY(-50%);
  background:none;border:none;color:#CBD5E1;font-size:16px;
  cursor:pointer;padding:4px;line-height:1;transition:color .15s;
}
.fl-pw-btn:hover{color:#64748B}

/* valid/invalid indicator */
.fl-input:not(:placeholder-shown):valid{border-color:#22C55E}
.fl-input:not(:placeholder-shown):invalid{border-color:#F87171}

/* field error msg */
.ferr{font-size:11px;color:#EF4444;margin-top:5px;display:flex;align-items:center;gap:4px}

/* password strength */
.pw-strength{margin-top:8px}
.pw-bars{display:flex;gap:4px;margin-bottom:4px}
.pw-bar{flex:1;height:3px;border-radius:2px;background:#E5E7EB;transition:background .3s}
.pw-bar.w{background:#EF4444}
.pw-bar.m{background:#F59E0B}
.pw-bar.s{background:#22C55E}
.pw-hint{font-size:10px;color:#94A3B8}

/* remember row */
.rem-row{display:flex;align-items:center;justify-content:space-between;margin:18px 0 22px}
.rem-left{display:flex;align-items:center;gap:8px}
.cbox{
  width:17px;height:17px;border-radius:4px;
  border:1.5px solid #D1D5DB;background:#fff;
  appearance:none;-webkit-appearance:none;cursor:pointer;
  position:relative;transition:all .15s;flex-shrink:0;
}
.cbox:checked{background:var(--brand);border-color:var(--brand)}
.cbox:checked::after{content:'';position:absolute;top:1px;left:4px;width:4px;height:8px;border:2px solid #fff;border-top:none;border-left:none;transform:rotate(45deg)}
.rem-lbl{font-size:13px;color:#475569;cursor:pointer}

/* submit btn */
.btn-sub{
  width:100%;padding:14px;border:none;border-radius:10px;
  background:linear-gradient(135deg,var(--brand),#FF8C5A);
  color:#fff;font-size:14px;font-weight:700;font-family:'Inter',sans-serif;
  cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;
  box-shadow:0 4px 16px var(--glow);
  transition:all .18s;position:relative;overflow:hidden;
}
.btn-sub::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);
  transform:translateX(-100%);transition:transform .6s ease;
}
.btn-sub:hover{transform:translateY(-2px);box-shadow:0 8px 24px var(--glow)}
.btn-sub:hover::before{transform:translateX(100%)}
.btn-sub:active{transform:scale(.99) translateY(0)}
.btn-sub:disabled{opacity:.5;cursor:not-allowed;transform:none}
.btn-sub.ld{pointer-events:none}
.spin{display:none;width:16px;height:16px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .6s linear infinite}
.btn-sub.ld .spin{display:block}
.btn-sub.ld .btn-txt{opacity:0;position:absolute}
.btn-sub.ld .btn-ico{opacity:0;position:absolute}
@keyframes spin{to{transform:rotate(360deg)}}

/* progress bar on submit */
.submit-progress{
  position:absolute;bottom:0;left:0;height:2px;
  background:rgba(255,255,255,.5);border-radius:2px;
  width:0;transition:width 2s linear;
}
.btn-sub.ld .submit-progress{width:90%}

/* footer */
.form-foot{text-align:center;font-size:12px;color:#94A3B8;margin-top:22px}
.form-foot a{color:var(--brand);font-weight:600;text-decoration:none}
.form-foot a:hover{text-decoration:underline}

/* ─── RESPONSIVE ─── */
@media(max-width:900px){
  body{grid-template-columns:1fr;overflow:auto}
  .vp{
    min-height:260px;padding:32px 28px;
    overflow:visible;
  }
  .vp-main{padding:16px 0 0}
  .vp-headline{font-size:30px}
  .vp-stats{display:none}
  .vp-features{display:none}
  .fp{min-height:auto;padding:36px 28px 48px}
  .fp::after{display:none}
  .vp::before{display:none}
}
@media(max-width:480px){
  .vp{padding:24px 20px;min-height:200px}
  .fp{padding:28px 20px 40px}
  .vp-headline{font-size:26px}
  .vp-eyebrow{display:none}
}
</style>
</head>
<body>

<!-- ─── LEFT VISUAL PANEL ─── -->
<div class="vp">
  <div class="vp-bg"></div>
  <div class="orb o1"></div>
  <div class="orb o2"></div>
  <div class="orb o3"></div>

  <div class="vp-content">
    <!-- Logo -->
    <div class="vp-logo">
      <div class="vp-logo-box">🍽</div>
      <div class="vp-logo-name">FoodOrder</div>
    </div>

    <!-- Main text -->
    <div class="vp-main">
      <div class="vp-eyebrow">
        <i class="bi bi-stars"></i>
        Admin Dashboard
      </div>
      <div class="vp-headline">
        Kelola restoran<br>
        <span class="grad">lebih cerdas</span><br>
        & efisien.
      </div>
      <div class="vp-sub">
        Satu platform untuk mengelola pesanan, menu, meja, dan laporan penjualan — semuanya secara real-time.
      </div>

      <!-- Stats -->
      <div class="vp-stats">
        <div class="vstat">
          <div class="vstat-num">∞</div>
          <div class="vstat-lbl">Meja</div>
        </div>
        <div class="vstat">
          <div class="vstat-num">3</div>
          <div class="vstat-lbl">Metode Bayar</div>
        </div>
        <div class="vstat">
          <div class="vstat-num">⚡</div>
          <div class="vstat-lbl">Realtime</div>
        </div>
      </div>

      <!-- Features -->
      <div class="vp-features">
        <div class="vf"><span class="vf-dot"></span><span class="vf-txt">Notifikasi pesanan masuk secara real-time</span></div>
        <div class="vf"><span class="vf-dot"></span><span class="vf-txt">QR Code unik untuk setiap meja</span></div>
        <div class="vf"><span class="vf-dot"></span><span class="vf-txt">Laporan penjualan harian & bulanan</span></div>
      </div>
    </div>

    <div class="vp-footer">© 2025 FoodOrder · Admin Panel v2.0</div>
  </div>
</div>

<!-- ─── RIGHT FORM PANEL ─── -->
<div class="fp">
  <div class="form-box">

    <div class="fgreet">
      <div class="fgreet-hello">
        Halo Admin <span class="fgreet-wave">👋</span>
      </div>
      <div class="fgreet-title">Selamat Datang Kembali</div>
      <div class="fgreet-sub">Masuk ke panel admin FoodOrder</div>
    </div>

    @if(session('error') || $errors->has('email'))
      <div class="aerr">
        <i class="bi bi-shield-exclamation"></i>
        <span>{{ session('error') ?? $errors->first('email') }}</span>
      </div>
    @endif

    <form method="POST" action="/admin/login" id="loginForm" novalidate>
      @csrf

      <!-- Email -->
      <div class="fg">
        <div class="fl-wrap">
          <i class="bi bi-envelope fl-icon"></i>
          <input type="email" id="email" name="email"
                 class="fl-input" placeholder=" "
                 value="{{ old('email') }}"
                 autocomplete="email" required>
          <label class="fl-label" for="email">Alamat Email</label>
        </div>
        @error('email')
          <div class="ferr"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
        @enderror
      </div>

      <!-- Password -->
      <div class="fg">
        <div class="fl-wrap">
          <i class="bi bi-lock fl-icon"></i>
          <input type="password" id="password" name="password"
                 class="fl-input" placeholder=" "
                 autocomplete="current-password" required>
          <label class="fl-label" for="password">Password</label>
          <button type="button" class="fl-pw-btn" id="pwToggle">
            <i class="bi bi-eye" id="pwIcon"></i>
          </button>
        </div>
        @error('password')
          <div class="ferr"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>
        @enderror
      </div>

      <!-- Remember -->
      <div class="rem-row">
        <div class="rem-left">
          <input type="checkbox" class="cbox" id="remember" name="remember">
          <label class="rem-lbl" for="remember">Ingat saya</label>
        </div>
      </div>

      <!-- Submit -->
      <button type="submit" class="btn-sub" id="submitBtn">
        <div class="submit-progress"></div>
        <div class="spin"></div>
        <span class="btn-txt">Masuk ke Dashboard</span>
        <i class="bi bi-arrow-right btn-ico"></i>
      </button>
    </form>

    <div class="form-foot">
      Butuh bantuan?
      <a href="mailto:support@foodorder.com">Hubungi support</a>
    </div>

  </div>
</div>

<script>
// Password toggle
document.getElementById('pwToggle').addEventListener('click', function(){
  var inp = document.getElementById('password');
  var ico = document.getElementById('pwIcon');
  if(inp.type === 'password'){
    inp.type = 'text';
    ico.className = 'bi bi-eye-slash';
  } else {
    inp.type = 'password';
    ico.className = 'bi bi-eye';
  }
});

// Floating label — add class when has value
document.querySelectorAll('.fl-input').forEach(function(inp){
  function check(){
    if(inp.value) inp.classList.add('has-val');
    else inp.classList.remove('has-val');
  }
  inp.addEventListener('input', check);
  inp.addEventListener('change', check);
  check(); // init for old() values
});

// Submit loading
document.getElementById('loginForm').addEventListener('submit', function(e){
  var btn = document.getElementById('submitBtn');
  // Basic validation
  var email = document.getElementById('email').value;
  var pass  = document.getElementById('password').value;
  if(!email || !pass) return;
  btn.classList.add('ld');
});

// Input ripple effect on focus
document.querySelectorAll('.fl-input').forEach(function(inp){
  inp.addEventListener('focus', function(){
    this.closest('.fl-wrap').style.transform = 'scale(1.005)';
  });
  inp.addEventListener('blur', function(){
    this.closest('.fl-wrap').style.transform = '';
  });
});
</script>
</body>
</html>