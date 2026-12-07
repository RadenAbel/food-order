<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Menu — {{ $table->name }}</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --brand:#FF6B35;--brand-dark:#E85A24;
  --brand-light:rgba(255,107,53,.08);--brand-mid:rgba(255,107,53,.15);
  --t1:#0f0f0f;--t2:#5a5a6a;--t3:#a0a0b0;
  --bg:#ffffff;--bg2:#f8f8fb;--bg3:#f0f0f5;
  --border:rgba(0,0,0,.07);--border-md:rgba(0,0,0,.11);
  --radius:16px;--radius-sm:10px;
  --shadow-sm:0 1px 3px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
  --shadow-md:0 4px 16px rgba(0,0,0,.08),0 2px 6px rgba(0,0,0,.04);
  --shadow-brand:0 4px 16px rgba(255,107,53,.24);
  --tr:.18s cubic-bezier(.4,0,.2,1);
  --sidebar-w:240px;
}
html{height:100%;background:#f0f0f5;font-family:'Inter',sans-serif;color:var(--t1)}
body{min-height:100%;background:#f0f0f5}
img{display:block}
button{font-family:inherit;cursor:pointer}

/* ════════════════════════════════
   DESKTOP SHELL  (≥ 1200px)
   Left sidebar  |  Main content
════════════════════════════════ */
.page-shell{
  min-height:100vh;
  display:flex;flex-direction:column;
}

/* ── TOPBAR (full-width on desktop) ── */
.topbar{
  display:flex;align-items:center;justify-content:space-between;
  padding:0 24px;height:64px;
  background:var(--bg);
  position:sticky;top:0;z-index:60;
  border-bottom:1px solid var(--border);
  width:100%;
}
.tb-left{display:flex;align-items:center;gap:12px}
.tb-logo{
  width:36px;height:36px;border-radius:10px;
  background:var(--brand);display:flex;align-items:center;justify-content:center;
  color:#fff;font-size:19px;font-weight:800;letter-spacing:-.5px;flex-shrink:0;
}
.tb-brand{font-size:16px;font-weight:800;color:var(--t1);letter-spacing:-.3px;line-height:1.1}
.tb-table{font-size:11px;font-weight:600;color:var(--t3);line-height:1.2;display:flex;align-items:center;gap:3px}
.tb-right{display:flex;align-items:center;gap:8px}
.icon-btn{
  width:40px;height:40px;border-radius:12px;
  background:var(--bg2);border:1px solid var(--border);
  display:flex;align-items:center;justify-content:center;
  font-size:18px;color:var(--t2);
  transition:all var(--tr);position:relative;
}
.icon-btn:hover{background:var(--bg3);border-color:var(--border-md)}
.icon-btn .badge{
  position:absolute;top:-3px;right:-3px;
  min-width:18px;height:18px;border-radius:9px;padding:0 4px;
  background:var(--brand);color:#fff;
  font-size:10px;font-weight:700;
  display:flex;align-items:center;justify-content:center;
  border:2px solid var(--bg);
}

/* ── BODY AREA ── */
.body-area{
  display:flex;
  flex:1;
  max-width:1400px;
  margin:0 auto;
  width:100%;
}

/* ── SIDEBAR (desktop only) ── */
.sidebar{
  display:none;
}

/* ── MAIN PANEL ── */
.main-panel{
  flex:1;
  min-width:0;
  display:flex;
  flex-direction:column;
  background:var(--bg);
  /* mobile: full width, no extra styling */
}

/* ── SEARCH BAR ── */
.search-wrap{
  padding:14px 20px 12px;background:var(--bg);
  position:sticky;top:64px;z-index:50;
}
.search-row{display:flex;gap:8px;align-items:center}
.search-box{
  flex:1;display:flex;align-items:center;gap:8px;
  background:var(--bg2);border-radius:var(--radius-sm);
  padding:10px 14px;height:44px;
  border:1.5px solid transparent;transition:all var(--tr);
}
.search-box:focus-within{border-color:var(--brand);background:#fff;box-shadow:0 0 0 3px rgba(255,107,53,.1)}
.search-box input{border:none;background:transparent;outline:none;font-size:14px;font-family:inherit;color:var(--t1);width:100%}
.search-box input::placeholder{color:var(--t3)}
.search-icon{font-size:17px;color:var(--t3);flex-shrink:0;line-height:1}
.search-clear{background:none;border:none;padding:0;font-size:16px;color:var(--t3);line-height:1;transition:color var(--tr)}
.search-clear:hover{color:var(--t1)}
.filter-btn{
  width:44px;height:44px;border-radius:var(--radius-sm);flex-shrink:0;
  background:var(--bg2);border:1.5px solid transparent;
  display:flex;align-items:center;justify-content:center;
  font-size:19px;color:var(--t2);transition:all var(--tr);
}
.filter-btn:hover{background:var(--bg3)}
.filter-btn.has-filter{background:var(--brand-light);border-color:rgba(255,107,53,.25);color:var(--brand)}

/* Active filter chip */
.filter-chip{
  margin-top:10px;display:inline-flex;align-items:center;gap:6px;
  background:var(--brand-light);padding:4px 10px 4px 12px;
  border-radius:20px;border:1px solid rgba(255,107,53,.2);
}
.filter-chip-label{font-size:12px;font-weight:600;color:var(--brand)}
.filter-chip-rm{background:none;border:none;padding:0;font-size:13px;color:var(--brand);opacity:.7;line-height:1}
.filter-chip-rm:hover{opacity:1}

/* ── CATEGORY TAB PILLS ── */
/* ── FILTER BUTTON ── */
.filter-btn{
  width:44px;height:44px;border-radius:var(--radius-sm);flex-shrink:0;
  background:rgba(255,255,255,.7);
  border:1.5px solid rgba(0,0,0,.08);
  backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
  display:flex;align-items:center;justify-content:center;
  font-size:19px;color:var(--t2);transition:all var(--tr);
}
.filter-btn:hover{background:rgba(255,255,255,.95);border-color:rgba(255,107,53,.3);color:var(--brand)}
.filter-btn.has-filter{
  background:var(--brand);border-color:var(--brand);color:#fff;
  box-shadow:0 2px 10px rgba(255,107,53,.3);
}

/* ── ACTIVE FILTER CHIP ── */
.filter-chip{
  margin-top:10px;display:inline-flex;align-items:center;gap:6px;
  background:rgba(255,107,53,.1);padding:5px 12px 5px 10px;
  border-radius:999px;border:1.5px solid rgba(255,107,53,.25);
  backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);
}
.filter-chip-label{font-size:12px;font-weight:600;color:var(--brand)}
.filter-chip-rm{background:none;border:none;padding:0;font-size:13px;color:var(--brand);opacity:.7;line-height:1;cursor:pointer}
.filter-chip-rm:hover{opacity:1}

/* ── CATEGORY DROPDOWN (glass style) ── */
.cat-dropdown{
  position:absolute;
  top:calc(100% + 6px);
  left:12px;right:12px;
  background:rgba(255,255,255,.82);
  backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
  border:1px solid rgba(255,255,255,.6);
  border-radius:16px;
  overflow:hidden;
  box-shadow:0 8px 32px rgba(0,0,0,.1),0 2px 8px rgba(0,0,0,.06);
  z-index:100;
}
.cat-dd-item{
  padding:13px 18px;
  font-size:14px;font-weight:500;color:var(--t1);
  cursor:pointer;
  border-bottom:1px solid rgba(0,0,0,.05);
  transition:background var(--tr);
  display:flex;align-items:center;gap:10px;
}
.cat-dd-item:last-child{border-bottom:none}
.cat-dd-item:hover{background:rgba(255,107,53,.06)}
.cat-dd-item.active{color:var(--brand);font-weight:700;background:rgba(255,107,53,.05)}
.cat-dd-item.active .cat-dd-check{opacity:1}
.cat-dd-check{margin-left:auto;opacity:0;color:var(--brand);font-size:16px;transition:opacity var(--tr)}

/* ── MENU CONTENT ── */
.menu-content{
  flex:1;
  padding-bottom:88px;
}

/* ── SECTION HEADER ── */
.sec{padding:22px 20px 10px}
.sec-title{font-size:17px;font-weight:800;color:var(--t1);letter-spacing:-.2px}

/* ── MENU GRID (mobile = 1 col) ── */
.menu-grid{
  display:grid;
  grid-template-columns:1fr;
}

/* ── MENU ITEM CARD ── */
.mi-row{
  display:flex;align-items:center;gap:14px;
  padding:14px 20px;
  border-bottom:1px solid var(--border);
  cursor:pointer;transition:background var(--tr);
  position:relative;
}
.mi-row:hover{background:var(--bg2)}
.mi-row:active{background:var(--bg3)}
.mi-row.sold{opacity:.4;pointer-events:none}

.mi-thumb{
  width:72px;height:72px;border-radius:12px;
  object-fit:cover;flex-shrink:0;
  background:var(--bg2);
  display:flex;align-items:center;justify-content:center;
  font-size:26px;overflow:hidden;border:1px solid var(--border);
}
img.mi-thumb{border:none}
.mi-body{flex:1;min-width:0}
.mi-pop{
  display:inline-flex;align-items:center;gap:3px;
  font-size:10px;font-weight:700;
  background:#FEF3C7;color:#92400E;
  padding:2px 8px;border-radius:5px;margin-bottom:5px;
}
.mi-name{font-size:14px;font-weight:600;color:var(--t1);line-height:1.35;margin-bottom:3px}
.mi-desc{font-size:12px;color:var(--t3);line-height:1.4;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.mi-sold-tag{font-size:11px;font-weight:700;color:#E53E3E;margin-top:4px;display:flex;align-items:center;gap:3px}
.mi-right{display:flex;flex-direction:column;align-items:flex-end;justify-content:space-between;flex-shrink:0;height:72px}
.mi-price{font-size:14px;font-weight:800;color:var(--t1)}
.mi-add-btn{
  width:30px;height:30px;border-radius:50%;
  background:var(--brand);color:#fff;border:none;
  font-size:20px;display:flex;align-items:center;justify-content:center;
  box-shadow:var(--shadow-brand);transition:all var(--tr);
}
.mi-add-btn:hover{background:var(--brand-dark);transform:scale(1.07)}
.mi-add-btn:active{transform:scale(.92)}
.mi-qty-wrap{display:flex;align-items:center;gap:5px}
.mi-qb{
  width:28px;height:28px;border-radius:50%;border:none;
  font-size:17px;display:flex;align-items:center;justify-content:center;
  transition:all var(--tr);font-weight:700;
}
.mi-qb:active{transform:scale(.88)}
.mi-qm{background:var(--bg3);color:var(--t2)}
.mi-qm:hover{background:#e4e4ea}
.mi-qp{background:var(--brand);color:#fff;box-shadow:0 2px 6px rgba(255,107,53,.2)}
.mi-qp:hover{background:var(--brand-dark)}
.mi-qn{font-size:13px;font-weight:800;min-width:18px;text-align:center}

/* ── CART BAR ── */
.cart-bar{
  position:sticky;bottom:0;
  background:rgba(255,255,255,.92);backdrop-filter:blur(14px);
  border-top:1px solid var(--border);
  padding:12px 20px;padding-bottom:max(12px,env(safe-area-inset-bottom));
}
.cart-bar-btn{
  width:100%;background:var(--t1);color:#fff;border:none;
  padding:15px 18px;border-radius:14px;
  font-size:14px;font-weight:700;letter-spacing:.3px;
  display:flex;align-items:center;justify-content:space-between;
  transition:all var(--tr);
}
.cart-bar-btn:hover{background:#222}
.cart-bar-btn:active{transform:scale(.99)}
.cbb-l{display:flex;align-items:center;gap:10px}
.cbb-badge{
  background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.25);
  min-width:24px;height:24px;border-radius:7px;padding:0 6px;
  font-size:12px;font-weight:800;
  display:flex;align-items:center;justify-content:center;
}
.cbb-label{font-size:14px;font-weight:700;letter-spacing:.5px}
.cbb-price{font-size:14px;font-weight:800}

/* ── OVERLAY + DRAWER ── */
.overlay{
  position:fixed;inset:0;background:rgba(0,0,0,.4);
  backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);
  z-index:200;display:flex;align-items:flex-end;justify-content:center;
}
.drawer{
  background:var(--bg);width:100%;max-width:520px;
  border-radius:20px 20px 0 0;
  max-height:93vh;overflow-y:auto;padding-bottom:max(28px,env(safe-area-inset-bottom));
  box-shadow:0 -8px 40px rgba(0,0,0,.12);
}
.dh{width:36px;height:4px;border-radius:2px;background:var(--bg3);margin:12px auto 0}
.dhead{
  padding:16px 20px 14px;font-size:16px;font-weight:800;color:var(--t1);
  border-bottom:1px solid var(--border);
  position:sticky;top:0;background:var(--bg);z-index:1;
  display:flex;align-items:center;justify-content:space-between;
}
.dclose{
  width:30px;height:30px;border-radius:50%;
  background:var(--bg2);border:1px solid var(--border);
  font-size:16px;display:flex;align-items:center;justify-content:center;color:var(--t2);
  transition:all var(--tr);
}
.dclose:hover{background:var(--bg3);color:var(--t1)}

/* ── ITEM DETAIL ── */
.det-img{width:100%;height:220px;object-fit:cover}
.det-img-ph{
  width:100%;height:180px;
  background:linear-gradient(160deg,#FFF4EF 0%,#FFE8DC 100%);
  display:flex;align-items:center;justify-content:center;
}
.det-body{padding:18px 20px 4px}
.det-name{font-size:21px;font-weight:800;margin-bottom:4px;letter-spacing:-.3px;color:var(--t1)}
.det-price{font-size:22px;font-weight:800;color:var(--brand);margin-bottom:10px}
.det-desc{font-size:14px;color:var(--t2);line-height:1.6;margin-bottom:4px}
.det-sep{height:1px;background:var(--border);margin:14px 0 0}
.det-note-wrap{padding:14px 20px}
.det-note-label{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:var(--t2);margin-bottom:8px}
.det-note{
  width:100%;padding:11px 14px;
  border:1.5px solid var(--border-md);border-radius:var(--radius-sm);
  font-size:14px;font-family:inherit;outline:none;background:var(--bg2);
  transition:all var(--tr);color:var(--t1);
}
.det-note:focus{border-color:var(--brand);background:#fff;box-shadow:0 0 0 3px rgba(255,107,53,.1)}
.det-foot{
  position:sticky;bottom:0;background:var(--bg);
  padding:12px 20px;border-top:1px solid var(--border);
  display:flex;align-items:center;gap:14px;
}
.det-qw{display:flex;align-items:center;gap:10px;flex-shrink:0}
.det-qb{
  width:36px;height:36px;border-radius:50%;border:none;
  font-size:20px;display:flex;align-items:center;justify-content:center;
  transition:all var(--tr);font-weight:700;
}
.det-qb:active{transform:scale(.88)}
.det-qm{background:var(--bg2);border:1.5px solid var(--border-md);color:var(--t2)}
.det-qp{background:var(--brand);color:#fff;box-shadow:var(--shadow-brand)}
.det-qn{font-size:18px;font-weight:800;min-width:26px;text-align:center}
.det-add-btn{
  flex:1;background:var(--t1);color:#fff;border:none;
  padding:15px;border-radius:12px;
  font-size:14px;font-weight:700;letter-spacing:.4px;
  transition:all var(--tr);
}
.det-add-btn:hover{background:#222}
.det-add-btn:disabled{background:var(--bg3);color:var(--t3);cursor:not-allowed}

/* ── CART ITEMS ── */
.ci{display:flex;align-items:flex-start;gap:12px;padding:14px 20px;border-bottom:1px solid var(--border)}
.ci-th{
  width:52px;height:52px;border-radius:10px;flex-shrink:0;
  background:var(--bg2);display:flex;align-items:center;justify-content:center;
  font-size:22px;overflow:hidden;border:1px solid var(--border);
}
.ci-th img{width:52px;height:52px;object-fit:cover}
.ci-info{flex:1;min-width:0}
.ci-name{font-size:14px;font-weight:600;margin-bottom:2px;color:var(--t1)}
.ci-price{font-size:13px;color:var(--brand);font-weight:700}
.ci-note{
  width:100%;margin-top:7px;font-size:12px;font-family:inherit;
  border:1.5px solid var(--border-md);border-radius:7px;
  padding:6px 10px;outline:none;background:var(--bg2);
  transition:all var(--tr);color:var(--t2);
}
.ci-note:focus{border-color:var(--brand);background:#fff}
.ci-qw{display:flex;align-items:center;gap:6px;flex-shrink:0;margin-top:2px}
.ci-qb{width:26px;height:26px;border-radius:50%;border:none;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;transition:all var(--tr)}
.ci-qb:active{transform:scale(.88)}
.ci-qm{background:var(--bg3);color:var(--t2)}
.ci-qm:hover{background:#e4e4ea}
.ci-qp{background:var(--brand);color:#fff}
.ci-qp:hover{background:var(--brand-dark)}
.ci-qn{font-size:13px;font-weight:800;min-width:18px;text-align:center}

/* Form */
.fsec{padding:14px 20px 0}
.flbl{font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:.7px;display:block;margin-bottom:7px}
.finp{
  width:100%;padding:11px 14px;
  border:1.5px solid var(--border-md);border-radius:var(--radius-sm);
  font-size:14px;font-family:inherit;outline:none;background:var(--bg2);
  transition:all var(--tr);color:var(--t1);
}
.finp:focus{border-color:var(--brand);background:#fff;box-shadow:0 0 0 3px rgba(255,107,53,.1)}

/* Payment */
.pay-list{display:flex;flex-direction:column;gap:8px;padding:10px 20px 0}
.popt{
  display:flex;align-items:center;gap:12px;
  padding:13px 14px;border-radius:var(--radius-sm);
  border:1.5px solid var(--border-md);background:var(--bg2);
  cursor:pointer;transition:all var(--tr);
}
.popt:hover{background:var(--bg3)}
.popt.sel{border-color:var(--brand);background:var(--brand-light)}
.pico{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0}
.ico-c{background:#FEF9EC}.ico-e{background:#EEE9FE}.ico-q{background:#ECFDF5}
.pt{font-size:14px;font-weight:700;color:var(--t1)}
.pd{font-size:12px;color:var(--t3);margin-top:1px}
.prd{width:20px;height:20px;border-radius:50%;border:2px solid var(--border-md);margin-left:auto;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all var(--tr)}
.prd-dot{width:8px;height:8px;border-radius:50%;background:#fff}

/* Total */
.tbox{margin:14px 20px;padding:15px 16px;background:var(--bg2);border-radius:var(--radius-sm);border:1px solid var(--border)}
.trow{display:flex;justify-content:space-between;font-size:13px;color:var(--t2);margin-bottom:8px;align-items:center}
.tg{display:flex;justify-content:space-between;font-size:16px;font-weight:800;color:var(--t1);padding-top:11px;border-top:1px solid var(--border-md)}
.obtn{
  margin:0 20px;width:calc(100% - 40px);
  background:var(--t1);color:#fff;border:none;
  padding:15px;border-radius:14px;
  font-size:14px;font-weight:700;letter-spacing:.5px;
  transition:all var(--tr);
}
.obtn:hover:not(:disabled){background:#222}
.obtn:disabled{background:var(--bg3);color:var(--t3);cursor:not-allowed}

/* Tracking */
.trk-empty{text-align:center;padding:52px 24px}
.trk-t{font-size:16px;font-weight:700;color:var(--t2);margin-bottom:5px}
.trk-s{font-size:13px;color:var(--t3);line-height:1.5}
.trk-card{margin:10px 16px;border-radius:var(--radius);background:var(--bg);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-sm)}
.trk-ch{padding:14px 16px;border-bottom:1px solid var(--border)}
.trk-num{font-size:11px;font-weight:700;color:var(--t3);margin-bottom:3px;letter-spacing:.5px;text-transform:uppercase}
.trk-sum{font-size:14px;font-weight:700;color:var(--t1)}
.trk-meta{font-size:12px;color:var(--t2);margin-top:3px}
.trk-cb{padding:14px 16px}
.spill{display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;flex-shrink:0}
.s-pending{background:#FEF3C7;color:#92400E}
.s-confirmed{background:#DBEAFE;color:#1E40AF}
.s-processing{background:#FEF9C3;color:#854D0E}
.s-ready{background:#DCFCE7;color:#065F46;border:1px solid #86EFAC;animation:gp 2s infinite}
.s-served{background:#F0FDF4;color:#064E3B}
.s-completed{background:#F3F4F6;color:#374151}
@keyframes gp{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.3)}50%{box-shadow:0 0 0 5px transparent}}
.prog{display:flex;align-items:flex-start;margin-top:12px}
.ps{flex:1;display:flex;flex-direction:column;align-items:center;position:relative}
.ps:not(:last-child)::after{content:'';position:absolute;top:9px;left:calc(50% + 10px);right:calc(-50% + 10px);height:2px;background:var(--bg3);z-index:0}
.ps.done:not(:last-child)::after{background:#22C55E}
.pd-dot{width:18px;height:18px;border-radius:50%;border:2px solid var(--bg3);background:var(--bg);position:relative;z-index:1;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.ps.done .pd-dot{background:#22C55E;border-color:#22C55E}
.ps.active .pd-dot{background:var(--brand);border-color:var(--brand);box-shadow:0 0 0 3px rgba(255,107,53,.18)}
.pd-in{width:7px;height:7px;border-radius:50%;background:var(--bg3)}
.ps.done .pd-in,.ps.active .pd-in{display:none}
.pl{font-size:9px;font-weight:600;color:var(--t3);margin-top:5px;text-align:center;white-space:nowrap}
.ps.done .pl{color:#22C55E}
.ps.active .pl{color:var(--brand);font-weight:700}

/* Toast */
.toast{
  position:fixed;bottom:100px;left:50%;transform:translateX(-50%);
  background:rgba(15,15,15,.92);backdrop-filter:blur(10px);
  color:#fff;padding:10px 22px;border-radius:100px;
  font-size:13px;font-weight:600;z-index:999;pointer-events:none;
  transition:opacity .28s,transform .28s;white-space:nowrap;
  box-shadow:0 4px 20px rgba(0,0,0,.2);
}
.toast.hidden{opacity:0;transform:translateX(-50%) translateY(10px)}

/* Empty state */
.empty-search{text-align:center;padding:52px 20px;color:var(--t3);font-size:14px;line-height:1.6}

/* Spin */
@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}

/* ════════════════════════════════
   TABLET  768px – 1199px
   2-col grid, no sidebar, filter stays dropdown
════════════════════════════════ */
@media(min-width:768px){
  .body-area{
    max-width:900px;
    margin:24px auto;
    border-radius:20px;
    overflow:hidden;
    box-shadow:var(--shadow-md);
  }
  .topbar{
    border-radius:20px 20px 0 0;
    padding:0 28px;
    height:68px;
    top:0;
  }
  .search-wrap{
    top:68px;
    padding:16px 24px 14px;
  }
  .sec{padding:24px 24px 12px}
  .sec-title{font-size:18px}

  /* 2-column menu grid on tablet */
  .menu-grid{
    grid-template-columns:1fr 1fr;
  }
  .mi-row{
    padding:16px 20px;
    border-bottom:1px solid var(--border);
    border-right:1px solid var(--border);
  }
  /* Remove right border on even cols */
  .mi-row:nth-child(2n){border-right:none}
  .mi-thumb{width:76px;height:76px}
  .mi-right{height:76px}
  .mi-name{font-size:15px}

  .cart-bar{padding:14px 24px;padding-bottom:max(14px,env(safe-area-inset-bottom))}
  .drawer{max-width:600px}

  /* Drawer becomes a modal on tablet */
  .overlay{align-items:center}
  .drawer{border-radius:20px;max-height:88vh}
  .dh{display:none}
}

/* ════════════════════════════════
   DESKTOP  ≥ 1200px
   Persistent sidebar + 2-col grid
════════════════════════════════ */
@media(min-width:1200px){
  .body-area{
    max-width:1280px;
    margin:32px auto;
    align-items:flex-start;
    gap:0;
    border-radius:20px;
    overflow:visible;
    box-shadow:none;
    background:transparent;
  }

  /* Sidebar */
  .sidebar{
    display:flex;
    flex-direction:column;
    width:var(--sidebar-w);
    flex-shrink:0;
    background:var(--bg);
    border-radius:20px;
    border:1px solid var(--border);
    box-shadow:var(--shadow-sm);
    position:sticky;
    top:calc(64px + 20px);
    max-height:calc(100vh - 64px - 40px);
    overflow-y:auto;
    margin-right:20px;
  }
  .sidebar-head{
    padding:18px 20px 12px;
    font-size:11px;font-weight:700;color:var(--t3);
    text-transform:uppercase;letter-spacing:.7px;
    border-bottom:1px solid var(--border);
  }
  .sidebar-item{
    display:flex;align-items:center;gap:10px;
    padding:12px 20px;font-size:14px;font-weight:500;color:var(--t2);
    cursor:pointer;border-radius:0;transition:all var(--tr);
    border-left:3px solid transparent;
  }
  .sidebar-item:hover{background:var(--bg2);color:var(--t1)}
  .sidebar-item.active{
    color:var(--brand);font-weight:700;
    background:var(--brand-light);
    border-left-color:var(--brand);
  }
  .sidebar-item-icon{font-size:18px;width:22px;text-align:center;flex-shrink:0}
  .sidebar-item-count{
    margin-left:auto;font-size:11px;font-weight:700;
    background:var(--bg3);color:var(--t3);
    padding:2px 7px;border-radius:10px;
  }
  .sidebar-item.active .sidebar-item-count{background:var(--brand-mid);color:var(--brand)}

  /* Hide dropdown filter on desktop (sidebar replaces it) */
  /* Main panel */
  .main-panel{
    flex:1;
    border-radius:20px;
    border:1px solid var(--border);
    box-shadow:var(--shadow-sm);
    overflow:hidden;
  }

  /* Search bar sticky offset */
  .topbar{
    border-radius:0;
    padding:0 40px;
    max-width:1400px;
    margin:0 auto;
    left:0;right:0;
    box-shadow:var(--shadow-sm);
    border-bottom:1px solid var(--border);
  }
  .search-wrap{
    top:64px;
    padding:18px 28px 16px;
    border-radius:0;
  }
  .sec{padding:28px 28px 12px}
  .sec-title{font-size:19px}

  /* 2-col grid stays on desktop */
  .menu-grid{
    grid-template-columns:1fr 1fr;
  }
  .mi-row{padding:18px 24px}
  .mi-thumb{width:80px;height:80px;border-radius:14px}
  .mi-right{height:80px}
  .mi-name{font-size:15px}
  .mi-desc{-webkit-line-clamp:2}

  .cart-bar{
    border-radius:0 0 20px 20px;
    padding:14px 28px;
    padding-bottom:14px;
  }
  .cart-bar-btn{max-width:420px;margin:0 auto;display:flex}

  /* Desktop: drawers as centered modal */
  .overlay{align-items:center}
  .drawer{border-radius:20px;max-height:88vh;max-width:640px}
  .dh{display:none}
}
</style>
</head>

<body x-data="app()" x-init="init()">
<div class="toast" :class="{hidden:!tv}" x-text="tm"></div>

<!-- ── TOPBAR ── -->
<header class="topbar">
  <div class="tb-left">
    <div class="tb-logo">F</div>
    <div>
      <div class="tb-brand">FoodOrder</div>
      <div class="tb-table">
        <i class="ti ti-armchair" style="font-size:11px" aria-hidden="true"></i>
        {{ $table->name }}
      </div>
    </div>
  </div>
  <div class="tb-right">
    <button class="icon-btn" @click="trackOpen=true" aria-label="Pesanan Saya">
      <i class="ti ti-receipt" aria-hidden="true"></i>
      <span class="badge" x-show="activeOrders.length>0" x-text="activeOrders.length"></span>
    </button>
  </div>
</header>

<!-- ── PAGE SHELL ── -->
<div class="page-shell">
  <div class="body-area">

    <!-- ── SIDEBAR (desktop only) ── -->
    <aside class="sidebar" role="navigation" aria-label="Kategori menu">
      <div class="sidebar-head">Kategori</div>
      <div class="sidebar-item" :class="{active:activeTab==='all'}" @click="setTab('all')">
        <span class="sidebar-item-icon"><i class="ti ti-layout-grid" aria-hidden="true"></i></span>
        Semua Menu
        <span class="sidebar-item-count" x-text="allItems.length"></span>
      </div>
      @foreach($categories as $cat)
      <div class="sidebar-item" :class="{active:activeTab==='{{ $cat->slug }}'}" @click="setTab('{{ $cat->slug }}')">
        @if($cat->icon)
        <i class="ti ti-{{ $cat->icon }}" style="font-size:16px;color:var(--brand);width:20px;text-align:center;flex-shrink:0"></i>
        @endif
        {{ $cat->name }}
        <span class="sidebar-item-count">{{ $cat->activeMenuItems->count() }}</span>
      </div>
      @endforeach
    </aside>

    <!-- ── MAIN PANEL ── -->
    <main class="main-panel">

      <!-- Search + Filter -->
      <div class="search-wrap" style="position:sticky;z-index:50">
        <div class="search-row">
          <div class="search-box">
            <i class="ti ti-search search-icon" aria-hidden="true"></i>
            <input type="text" placeholder="Cari menu..." x-model="q" @input="filterItems()" aria-label="Cari menu">
            <button x-show="q" @click="q='';filterItems()" class="search-clear" aria-label="Hapus">
              <i class="ti ti-x" aria-hidden="true"></i>
            </button>
          </div>
          <button class="filter-btn" :class="{'has-filter':activeTab!=='all'}" @click.stop="ddOpen=!ddOpen" aria-label="Filter Kategori">
            <i class="ti ti-adjustments-horizontal" aria-hidden="true"></i>
          </button>
        </div>

        <!-- Active filter chip -->
        <div x-show="activeTab!=='all'" style="margin-top:10px">
          <div class="filter-chip">
            <template x-if="catIcons[activeTab]">
              <i class="ti" :class="'ti-'+catIcons[activeTab]" style="font-size:13px;color:var(--brand)" aria-hidden="true"></i>
            </template>
            <template x-if="!catIcons[activeTab]">
              <i class="ti ti-tag" style="font-size:13px;color:var(--brand)" aria-hidden="true"></i>
            </template>
            <span class="filter-chip-label" x-text="activeTabName"></span>
            <button @click="setTab('all')" class="filter-chip-rm" aria-label="Hapus filter">
              <i class="ti ti-x" aria-hidden="true"></i>
            </button>
          </div>
        </div>

        <!-- Category dropdown (glass) -->
        <div class="cat-dropdown" x-show="ddOpen" @click.outside="ddOpen=false"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
          <div class="cat-dd-item" :class="{active:activeTab==='all'}" @click="setTab('all');ddOpen=false">
            <i class="ti ti-layout-grid" style="font-size:16px;color:var(--brand)" aria-hidden="true"></i>
            Semua Menu
            <i class="ti ti-check cat-dd-check" aria-hidden="true"></i>
          </div>
          @foreach($categories as $cat)
          <div class="cat-dd-item" :class="{active:activeTab==='{{ $cat->slug }}'}" @click="setTab('{{ $cat->slug }}');ddOpen=false">
            @if($cat->icon)
            <i class="ti ti-{{ $cat->icon }}" style="font-size:18px;color:var(--brand);flex-shrink:0" aria-hidden="true"></i>
            @endif
            {{ $cat->name }}
            <i class="ti ti-check cat-dd-check" aria-hidden="true"></i>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Menu list -->
      <div class="menu-content" role="main">
        <div x-show="filteredItems.length===0&&q" class="empty-search">
          <i class="ti ti-search-off" style="font-size:40px;color:var(--t3);display:block;margin:0 auto 12px" aria-hidden="true"></i>
          Tidak ditemukan menu untuk<br>
          <strong style="color:var(--t1)" x-text="'«'+q+'»'"></strong>
        </div>

        @foreach($categories as $category)
        <div x-show="(activeTab==='all'||activeTab==='{{ $category->slug }}') && getCatItems('{{ $category->slug }}').length > 0">
          <div class="sec">
            <div class="sec-title" style="display:flex;align-items:center;gap:8px">
              @if($category->icon)
                <i class="ti ti-{{ $category->icon }}" style="font-size:20px;color:var(--brand)"></i>
              @endif
              {{ $category->name }}
            </div>
          </div>
          <div class="menu-grid">
            @foreach($category->activeMenuItems as $item)
            <div class="mi-row {{ !$item->is_available ? 'sold' : '' }}"
                 x-show="isVisible({{ $item->id }})"
                 @click="openDetail({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, '{{ $item->image ? Storage::url($item->image) : '' }}', '{{ addslashes($item->description ?? '') }}', {{ $item->is_featured ? 'true' : 'false' }})">

              @if($item->image)
                <img class="mi-thumb" src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" loading="lazy">
              @else
                <div class="mi-thumb">
                  @if($category->icon)
                    <i class="ti ti-{{ $category->icon }}" style="font-size:28px;color:var(--brand,#FF6B35);opacity:.5"></i>
                  @else
                    <i class="ti ti-tools-kitchen-2" style="font-size:28px;color:var(--brand,#FF6B35);opacity:.5"></i>
                  @endif
                </div>
              @endif

              <div class="mi-body">
                @if($item->is_featured)
                <div class="mi-pop">
                  <i class="ti ti-star-filled" style="font-size:9px" aria-hidden="true"></i> Populer
                </div>
                @endif
                <div class="mi-name">{{ $item->name }}</div>
                @if($item->description)<div class="mi-desc">{{ $item->description }}</div>@endif
                @if(!$item->is_available)
                <div class="mi-sold-tag">
                  <i class="ti ti-ban" style="font-size:11px" aria-hidden="true"></i> Tidak tersedia
                </div>
                @endif
              </div>

              <div class="mi-right">
                <span class="mi-price">Rp {{ number_format($item->price,0,',','.') }}</span>
                <div x-show="getQty({{ $item->id }})>0" class="mi-qty-wrap" @click.stop>
                  <button class="mi-qb mi-qm" @click="dec({{ $item->id }})" aria-label="Kurang">
                    <i class="ti ti-minus" style="font-size:13px" aria-hidden="true"></i>
                  </button>
                  <span class="mi-qn" x-text="getQty({{ $item->id }})"></span>
                  <button class="mi-qb mi-qp" @click="incQ({{ $item->id }})" aria-label="Tambah">
                    <i class="ti ti-plus" style="font-size:13px" aria-hidden="true"></i>
                  </button>
                </div>
                <button x-show="getQty({{ $item->id }})===0" class="mi-add-btn" @click.stop
                        @click="openDetail({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, '{{ $item->image ? Storage::url($item->image) : '' }}', '{{ addslashes($item->description ?? '') }}', {{ $item->is_featured ? 'true' : 'false' }})"
                        aria-label="Tambah {{ $item->name }}">
                  <i class="ti ti-plus" style="font-size:16px" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            @endforeach
          </div>
        </div>
        @endforeach
      </div>

      <!-- Cart Bar -->
      <div class="cart-bar" x-show="cartCount>0" x-transition>
        <button class="cart-bar-btn" @click="cartOpen=true" aria-label="Lihat keranjang">
          <div class="cbb-l">
            <span class="cbb-badge" x-text="cartCount"></span>
            <span class="cbb-label">KERANJANG</span>
          </div>
          <span class="cbb-price">Rp <span x-text="fmt(cartTotal)"></span></span>
        </button>
      </div>

    </main>
  </div><!-- /.body-area -->
</div><!-- /.page-shell -->


<!-- ── ITEM DETAIL SHEET ── -->
<div class="overlay" x-show="detOpen" x-transition @click.self="detOpen=false" role="dialog" aria-modal="true">
  <div class="drawer" style="max-height:88vh">
    <div class="dh"></div>
    <button @click="detOpen=false" aria-label="Tutup"
      style="position:absolute;top:14px;right:16px;z-index:10;width:32px;height:32px;border-radius:50%;background:rgba(0,0,0,.06);border:none;display:flex;align-items:center;justify-content:center;color:var(--t1);font-size:16px;transition:all var(--tr)">
      <i class="ti ti-x" aria-hidden="true"></i>
    </button>

    <template x-if="det">
      <div>
        <template x-if="det.img">
          <img :src="det.img" class="det-img" :alt="det.name" style="border-radius:0">
        </template>
        <template x-if="!det.img">
          <div class="det-img-ph">
            <i class="ti ti-tools-kitchen-2" style="font-size:56px;color:rgba(255,107,53,.25)" aria-hidden="true"></i>
          </div>
        </template>

        <div class="det-body">
          <div x-show="det.pop" style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;background:#FEF3C7;color:#92400E;padding:3px 10px;border-radius:6px;margin-bottom:10px">
            <i class="ti ti-star-filled" style="font-size:10px" aria-hidden="true"></i> Populer
          </div>
          <div class="det-name" x-text="det.name"></div>
          <div class="det-price" x-text="'Rp '+fmt(det.price)"></div>
          <div class="det-desc" x-show="det.desc" x-text="det.desc"></div>
        </div>

        <div class="det-sep"></div>
        <div class="det-note-wrap">
          <div class="det-note-label">
            <i class="ti ti-pencil" style="font-size:16px;color:var(--brand)" aria-hidden="true"></i>
            Catatan (opsional)
          </div>
          <input class="det-note" type="text" placeholder="Contoh: Es sedikit, tidak pedas" x-model="det.note" maxlength="200" aria-label="Catatan">
        </div>

        <div class="det-foot">
          <div class="det-qw">
            <button class="det-qb det-qm" @click="if(det.qty>1)det.qty--;else detOpen=false" aria-label="Kurang">
              <i class="ti ti-minus" style="font-size:15px" aria-hidden="true"></i>
            </button>
            <span class="det-qn" x-text="det.qty"></span>
            <button class="det-qb det-qp" @click="det.qty++" aria-label="Tambah">
              <i class="ti ti-plus" style="font-size:15px" aria-hidden="true"></i>
            </button>
          </div>
          <button class="det-add-btn" @click="addFromDetail()">
            Tambahkan &nbsp;·&nbsp; Rp <span x-text="fmt(det.price*det.qty)"></span>
          </button>
        </div>
      </div>
    </template>
  </div>
</div>

<!-- ── CART DRAWER ── -->
<div class="overlay" x-show="cartOpen" x-transition @click.self="cartOpen=false" role="dialog" aria-modal="true" aria-label="Keranjang">
  <div class="drawer">
    <div class="dh"></div>
    <div class="dhead">
      <span>Keranjang</span>
      <button class="dclose" @click="cartOpen=false" aria-label="Tutup">
        <i class="ti ti-x" aria-hidden="true"></i>
      </button>
    </div>

    <template x-for="item in cart" :key="item.id">
      <div class="ci">
        <div class="ci-th">
          <template x-if="item.image"><img :src="item.image" alt=""></template>
          <template x-if="!item.image"><i class="ti ti-tools-kitchen-2" style="font-size:22px;color:var(--t3)" aria-hidden="true"></i></template>
        </div>
        <div class="ci-info">
          <div class="ci-name" x-text="item.name"></div>
          <div class="ci-price" x-text="'Rp '+fmt(item.price*item.qty)"></div>
          <input class="ci-note" type="text" placeholder="Tambah catatan..." x-model="item.note" aria-label="Catatan">
        </div>
        <div class="ci-qw">
          <button class="ci-qb ci-qm" @click="dec(item.id)" aria-label="Kurang">
            <i class="ti ti-minus" style="font-size:12px" aria-hidden="true"></i>
          </button>
          <span class="ci-qn" x-text="item.qty"></span>
          <button class="ci-qb ci-qp" @click="incCart(item.id)" aria-label="Tambah">
            <i class="ti ti-plus" style="font-size:12px" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </template>

    <div class="fsec">
      <label class="flbl" for="inp-name">Nama Pemesan <span style="font-size:10px;font-weight:400;text-transform:none;color:var(--t3)">(opsional)</span></label>
      <input class="finp" id="inp-name" type="text" placeholder="Nama kamu" x-model="name" maxlength="100">
    </div>
    <div class="fsec" style="margin-top:12px">
      <label class="flbl" for="inp-note">Catatan Umum</label>
      <input class="finp" id="inp-note" type="text" placeholder="Misal: tidak ada bawang" x-model="note" maxlength="300">
    </div>
    <div class="fsec" style="margin-top:16px">
      <label class="flbl">Metode Pembayaran</label>
    </div>
    <div class="pay-list">
      <template x-for="opt in payOpts" :key="opt.v">
        <label class="popt" :class="{sel:pay===opt.v}">
          <input type="radio" name="pay" :value="opt.v" x-model="pay" style="display:none" :aria-label="opt.label">
          <div class="pico" :class="opt.cls" x-html="opt.ico"></div>
          <div>
            <div class="pt" x-text="opt.label"></div>
            <div class="pd" x-text="opt.desc"></div>
          </div>
          <div class="prd" :style="pay===opt.v?'border-color:var(--brand);background:var(--brand)':''">
            <div class="prd-dot" x-show="pay===opt.v"></div>
          </div>
        </label>
      </template>
    </div>

    <div class="tbox">
      <div class="trow">
        <span style="display:flex;align-items:center;gap:5px">
          <i class="ti ti-receipt" style="font-size:14px" aria-hidden="true"></i> Subtotal
        </span>
        <span x-text="'Rp '+fmt(cartTotal)"></span>
      </div>
      <template x-if="pay==='ewallet'||pay==='qris'">
        <div class="trow">
          <span style="display:flex;align-items:center;gap:5px">
            <i class="ti ti-percentage" style="font-size:14px" aria-hidden="true"></i> Biaya Layanan (10%)
          </span>
          <span x-text="'Rp '+fmt(cartTotal*.1)"></span>
        </div>
      </template>
      <div class="tg">
        <span>Total</span>
        <span x-text="'Rp '+fmt(pay==='cash'?cartTotal:cartTotal*1.1)"></span>
      </div>
    </div>

    <button class="obtn" @click="submit()" :disabled="busy||cart.length===0||!pay">
      <span x-show="!busy" style="display:flex;align-items:center;justify-content:center;gap:8px">
        <i class="ti ti-send" style="font-size:16px" aria-hidden="true"></i> PESAN SEKARANG
      </span>
      <span x-show="busy" style="display:flex;align-items:center;justify-content:center;gap:8px">
        <i class="ti ti-loader-2" style="font-size:16px;animation:spin .8s linear infinite" aria-hidden="true"></i> MEMPROSES...
      </span>
    </button>
    <div style="height:10px"></div>
  </div>
</div>

<!-- ── TRACKING DRAWER ── -->
<div class="overlay" x-show="trackOpen" x-transition @click.self="trackOpen=false" role="dialog" aria-modal="true" aria-label="Status Pesanan">
  <div class="drawer">
    <div class="dh"></div>
    <div class="dhead">
      <span>Pesanan Saya</span>
      <button class="dclose" @click="trackOpen=false" aria-label="Tutup">
        <i class="ti ti-x" aria-hidden="true"></i>
      </button>
    </div>

    <div x-show="loadTrk" style="text-align:center;padding:52px;color:var(--t3)">
      <i class="ti ti-loader-2" style="font-size:32px;animation:spin .8s linear infinite" aria-hidden="true"></i>
      <div style="font-size:14px;margin-top:10px">Memuat...</div>
    </div>

    <template x-if="!loadTrk&&activeOrders.length===0">
      <div class="trk-empty">
        <i class="ti ti-receipt-off" style="font-size:48px;color:var(--t3);display:block;margin:0 auto 14px" aria-hidden="true"></i>
        <div class="trk-t">Belum ada pesanan aktif</div>
        <div class="trk-s">Pesanan yang sedang diproses<br>akan muncul di sini</div>
      </div>
    </template>

    <template x-for="o in activeOrders" :key="o.id">
      <div class="trk-card">
        <div class="trk-ch">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
            <div>
              <div class="trk-num" x-text="o.order_number"></div>
              <div class="trk-sum" x-text="o.items_summary"></div>
              <div class="trk-meta">Rp <span x-text="fmt(o.total)"></span> &middot; <span x-text="o.time"></span></div>
            </div>
            <span class="spill" :class="'s-'+o.status" x-text="sLabel(o.status)"></span>
          </div>
        </div>
        <div class="trk-cb">
          <div class="prog">
            <template x-for="step in ['pending','confirmed','processing','ready','served']" :key="step">
              <div class="ps" :class="sClass(o.status,step)">
                <div class="pd-dot">
                  <template x-if="sClass(o.status,step)==='done'">
                    <i class="ti ti-check" style="font-size:9px;color:#fff" aria-hidden="true"></i>
                  </template>
                  <template x-if="sClass(o.status,step)!=='done'">
                    <div class="pd-in"></div>
                  </template>
                </div>
                <span class="pl" x-text="sStep(step)"></span>
              </div>
            </template>
          </div>
        </div>
      </div>
    </template>

    <div x-show="activeOrders.length>0" style="text-align:center;padding:16px 0 6px">
      <button @click="loadTracks()"
        style="font-size:13px;color:var(--brand);font-weight:600;background:none;border:none;cursor:pointer;font-family:inherit;padding:8px 20px;border-radius:8px;display:inline-flex;align-items:center;gap:6px;transition:background var(--tr)"
        onmouseover="this.style.background='var(--brand-light)'" onmouseout="this.style.background='none'">
        <i class="ti ti-refresh" style="font-size:14px" aria-hidden="true"></i> Perbarui Status
      </button>
    </div>
  </div>
</div>

<script>
  const allItems = @json($allItemsJs);
  const catNames = @json($catNamesJs);
  const catIcons = @json($catIconsJs);
 
  function app(){
    return{
      tableId:{{ $table->id }},
      cart:[],cartOpen:false,
      detOpen:false,det:null,
      trackOpen:false,activeOrders:[],loadTrk:false,
      activeTab:'all',activeTabName:'Semua',
      catIcons:catIcons,
      ddOpen:false,
      q:'',filteredItems:[],
      name:'',note:'',pay:'cash',
      busy:false,tv:false,tm:'',
      payOpts:[
        {v:'cash',label:'Bayar ke Kasir',desc:'Bayar langsung di kasir',ico:'<i class="ti ti-cash" style="font-size:20px;color:#92400E"></i>',cls:'ico-c'},
        {v:'ewallet',label:'E-Wallet',desc:'GoPay, OVO, Dana, ShopeePay',ico:'<i class="ti ti-device-mobile" style="font-size:20px;color:#6D28D9"></i>',cls:'ico-e'},
        {v:'qris',label:'QRIS',desc:'Scan QR code untuk bayar',ico:'<i class="ti ti-qrcode" style="font-size:20px;color:#065F46"></i>',cls:'ico-q'},
      ],

      init(){
        try{this.cart=JSON.parse(sessionStorage.getItem('c{{ $table->id }}')||'[]')}catch(e){}
        this.filteredItems=allItems.map(i=>i.id);
        this.$watch('trackOpen',v=>{if(v)this.loadTracks()});
      },
      save(){sessionStorage.setItem('c{{ $table->id }}',JSON.stringify(this.cart))},
      get cartCount(){return this.cart.reduce((s,i)=>s+i.qty,0)},
      get cartTotal(){return this.cart.reduce((s,i)=>s+i.price*i.qty,0)},
      getQty(id){return this.cart.find(i=>i.id===id)?.qty??0},

      setTab(slug){
        this.activeTab=slug;
        this.activeTabName=catNames[slug]??slug;
        this.filterItems();
      },
      filterItems(){
        const sq=this.q.toLowerCase();
        this.filteredItems=allItems
          .filter(i=>{
            const matchCat=this.activeTab==='all'||i.catSlug===this.activeTab;
            const matchQ=!sq||i.name.toLowerCase().includes(sq);
            return matchCat&&matchQ;
          })
          .map(i=>i.id);
      },
      isVisible(id){
        if(!this.q&&this.activeTab==='all')return true;
        return this.filteredItems.includes(id);
      },
      getCatItems(catSlug){
        if(this.activeTab!=='all'&&this.activeTab!==catSlug)return[];
        return allItems.filter(i=>i.catSlug===catSlug&&this.filteredItems.includes(i.id));
      },

      openDetail(id,name,price,img,desc,pop){
        this.det={id,name,price,img,desc,pop,qty:Math.max(1,this.getQty(id)),note:''};
        this.detOpen=true;
      },
      addFromDetail(){
        if(!this.det)return;
        const e=this.cart.find(i=>i.id===this.det.id);
        if(e){e.qty=this.det.qty;if(this.det.note)e.note=this.det.note;}
        else this.cart.push({id:this.det.id,name:this.det.name,price:this.det.price,image:this.det.img,qty:this.det.qty,note:this.det.note});
        this.save();
        this.toast(this.det.name+' ditambahkan ke keranjang');
        this.detOpen=false;
      },

      incQ(id){const e=this.cart.find(i=>i.id===id);if(e){e.qty++;this.save();}},
      incCart(id){const e=this.cart.find(i=>i.id===id);if(e){e.qty++;this.save();}},
      dec(id){
        const x=this.cart.findIndex(i=>i.id===id);if(x<0)return;
        if(this.cart[x].qty>1)this.cart[x].qty--;else this.cart.splice(x,1);
        this.save();
      },

      fmt(n){return Math.round(n).toLocaleString('id-ID')},
      toast(msg){this.tm=msg;this.tv=true;setTimeout(()=>this.tv=false,2400)},

      async loadTracks(){
        this.loadTrk=true;
        try{
          const pfx='o{{ $table->id }}_';
          const nums=[];
          for(let i=0;i<sessionStorage.length;i++){
            const k=sessionStorage.key(i);
            if(k&&k.startsWith(pfx)){
              const v=sessionStorage.getItem(k);
              if(v)nums.push(v);
            }
          }
          
          if(!nums.length){this.activeOrders=[];this.loadTrk=false;return;}

          const results=await Promise.all(
            nums.map(n=>{
              const url='/api/orders/'+n+'/status';
              return fetch(url).then(r=>r.ok?r.json():null).catch(()=>null);
            })
          );

          this.activeOrders=results
            .filter(Boolean)
            .filter(o=>!['completed','cancelled'].includes(o.status))
            .map(o=>({
              ...o,
              time:new Date(o.created_at??Date.now()).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}),
              items_summary:o.items_summary??(o.items_count?o.items_count+' item':'Pesanan'),
            }));

        }catch(e){console.error('loadTracks error:',e);}
        this.loadTrk=false;
      },
      sLabel(s){return{pending:'Menunggu',confirmed:'Dikonfirmasi',processing:'Dimasak',ready:'Siap Disajikan!',served:'Disajikan',completed:'Selesai'}[s]??s},
      sStep(s){return{pending:'Tunggu',confirmed:'Konfirm',processing:'Masak',ready:'Siap',served:'Saji'}[s]??s},
      sClass(cur,step){const o=['pending','confirmed','processing','ready','served','completed'];const ci=o.indexOf(cur),ti=o.indexOf(step);return ci>ti?'done':ci===ti?'active':'';},

      async submit(){
        if(!this.pay){this.toast('Pilih metode pembayaran dulu');return;}
        this.busy=true;
        const payload={
          table_id:this.tableId,customer_name:this.name||null,notes:this.note||null,payment_method:this.pay,
          items:this.cart.map(i=>({menu_item_id:i.id,quantity:i.qty,notes:i.note||null})),
          _token:document.querySelector('meta[name=csrf-token]').content,
        };
        try{
          const res=await fetch('/order',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(payload)});

          // Jaga-jaga: kalau server entah kenapa balas HTML (bukan JSON) —
          // misal error 502 dari web server, maintenance page, dll —
          // res.json() akan throw "Unexpected token '<'...". Cek dulu
          // content-type supaya bisa kasih pesan yang ramah, bukan
          // pesan teknis parser JSON ke user.
          const contentType = res.headers.get('content-type') || '';
          if (!contentType.includes('application/json')) {
            throw new Error('Server sedang bermasalah, coba beberapa saat lagi.');
          }

          const data=await res.json();
          if(!res.ok)throw new Error(data.message||'Terjadi kesalahan');

          // Stok habis terdeteksi saat checkout (race condition — menu
          // ini kehabisan stok tepat saat diproses). Refresh halaman
          // supaya tampilan menu sinkron dengan stok terbaru, lalu
          // tampilkan pesan yang jelas ke pelanggan.
          if (res.status === 409) {
            this.toast(data.message || 'Menu ini baru saja habis, silakan pilih menu lain.');
            this.busy = false;
            setTimeout(() => window.location.reload(), 1800);
            return;
          }
      
          if(data.snap_token){
            snap.pay(data.snap_token,{
              onSuccess:(r)=>{
                const oNum = data.order_number || r.order_id;
                sessionStorage.setItem('o{{ $table->id }}_'+oNum, oNum);
                sessionStorage.removeItem('c{{ $table->id }}');
                this.cart=[];this.cartOpen=false;
                // Pakai signed URL dari server, BUKAN construct URL manual
                window.location.href = data.redirect;
              },
              onPending:()=>{this.toast('Menunggu pembayaran...');this.busy=false;},
              onError:()=>{this.toast('Pembayaran gagal, coba lagi');this.busy=false;},
              onClose:()=>{this.busy=false;},
            });
          }else{
            sessionStorage.setItem('o{{ $table->id }}_'+data.order_number, data.order_number);
            sessionStorage.removeItem('c{{ $table->id }}');
            this.cart=[];this.cartOpen=false;
            if(data.redirect){
              window.location.href = data.redirect;
            } else {
              this.toast('Pesanan berhasil! Silakan bayar ke kasir.');
            }
          }
        }catch(err){this.toast(err.message);this.busy=false;}
      },
    };
  }
</script>
</body>
</html>