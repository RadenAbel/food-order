<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') — FoodOrder</title>
@vite(['resources/js/app.js'])
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root {
    --brand: #FF6B35;
    --brand-light: #FFF4F0;
    --brand-dark: #E85A24;
    --brand-gradient: linear-gradient(135deg, #FF6B35, #FF8C5A);
    --sidebar-bg: #111827;
    --sidebar-border: #1F2937;
    --sidebar-text: #9CA3AF;
    --sidebar-hover: #1F2937;
    --surface: #FFFFFF;
    --surface-2: #F9FAFB;
    --surface-3: #F3F4F6;
    --border: #E5E7EB;
    --text-1: #111827;
    --text-2: #6B7280;
    --text-3: #9CA3AF;
    --green: #10B981;
    --green-light: #ECFDF5;
    --blue: #3B82F6;
    --blue-light: #EFF6FF;
    --yellow: #F59E0B;
    --yellow-light: #FFFBEB;
    --red: #EF4444;
    --red-light: #FEF2F2;
    --purple: #8B5CF6;
    --purple-light: #F5F3FF;
    --shadow-sm: 0 1px 2px rgba(0,0,0,.05);
    --shadow: 0 1px 3px rgba(0,0,0,.1), 0 1px 2px rgba(0,0,0,.06);
    --shadow-md: 0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.06);
    --shadow-lg: 0 10px 15px rgba(0,0,0,.1), 0 4px 6px rgba(0,0,0,.05);
    --radius-sm: 6px;
    --radius: 10px;
    --radius-lg: 14px;
    --radius-xl: 18px;

    --sb-full: 260px;
    --sb-mini: 56px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Inter', sans-serif;
    background: var(--surface-2);
    color: var(--text-1);
    min-height: 100vh;
  }

  /* ══ SIDEBAR ══════════════════════════════ */
  .sidebar {
    width: var(--sb-full);
    background: var(--sidebar-bg);
    position: fixed;
    top: 0; left: 0; bottom: 0;
    display: flex;
    flex-direction: column;
    z-index: 100;
    transition: width .25s cubic-bezier(.4,0,.2,1), transform .25s cubic-bezier(.4,0,.2,1);
    overflow: hidden;
  }
  .sidebar.is-collapsed { width: var(--sb-mini); }

  .sidebar-brand {
    padding: 0px 16px;
    border-bottom: 1px solid var(--sidebar-border);
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    height: 64px;
  }
  .sidebar-brand-icon {
    width: 36px; height: 36px;
    background: var(--brand-gradient);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .sidebar-brand-text {
    overflow: hidden;
    transition: opacity .2s, width .2s;
    white-space: nowrap;
  }
  .sidebar.is-collapsed .sidebar-brand-text { opacity: 0; width: 0; pointer-events: none; }
  .sidebar-brand-text .name { font-size: 16px; font-weight: 800; color: #fff; }
  .sidebar-brand-text .role { font-size: 11px; color: var(--sidebar-text); margin-top: 1px; }

  .sidebar-nav {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: none;
    padding-bottom: 8px;
  }
  .sidebar-nav::-webkit-scrollbar { display: none; }

  .nav-section {
    padding: 16px 18px 4px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #4B5563;
    white-space: nowrap;
    overflow: hidden;
    transition: opacity .15s, height .25s, padding .25s;
    display: block;
  }
  .sidebar.is-collapsed .nav-section { opacity: 0; height: 0; padding-top: 0; padding-bottom: 0; }

  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 20px;
    color: var(--sidebar-text);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    border-left: 3px solid transparent;
    transition: all .15s;
    margin: 1px 0;
    position: relative;
    white-space: nowrap;
    overflow: hidden;
  }
  .nav-item:hover { background: var(--sidebar-hover); color: #E5E7EB; text-decoration: none; }
  .nav-item.active { background: rgba(255,107,53,.12); color: #FF8C5A; border-left-color: var(--brand); font-weight: 600; }
  .nav-item i { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }

  .nav-label { transition: opacity .15s; white-space: nowrap; }
  .sidebar.is-collapsed .nav-label { opacity: 0; pointer-events: none; }

  .nav-badge {
    margin-left: auto;
    background: var(--brand);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 20px;
    min-width: 20px;
    text-align: center;
    flex-shrink: 0;
    transition: opacity .15s;
  }
  .sidebar.is-collapsed .nav-badge { opacity: 0; }

  .nav-tooltip {
    display: none;
    position: absolute;
    left: calc(var(--sb-mini) + 6px);
    top: 50%;
    transform: translateY(-50%);
    background: #1F2937;
    color: #F9FAFB;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 7px;
    white-space: nowrap;
    z-index: 9999;
    pointer-events: none;
    box-shadow: var(--shadow-md);
  }
  .nav-tooltip::before {
    content: '';
    position: absolute;
    left: -5px; top: 50%;
    transform: translateY(-50%);
    border: 5px solid transparent;
    border-right-color: #1F2937;
    border-left: none;
  }
  .sidebar.is-collapsed .nav-item:hover .nav-tooltip { display: block; }

  .sidebar-user {
    padding: 12px 14px;
    border-top: 1px solid var(--sidebar-border);
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    overflow: hidden;
  }
  .sidebar-avatar {
    width: 34px; height: 34px;
    background: var(--brand-gradient);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    flex-shrink: 0;
  }
  .sidebar-user-info {
    flex: 1; min-width: 0;
    overflow: hidden;
    transition: opacity .15s, width .15s;
    white-space: nowrap;
  }
  .sidebar.is-collapsed .sidebar-user-info { opacity: 0; width: 0; pointer-events: none; }
  .sidebar-user-name { font-size: 13px; font-weight: 600; color: #E5E7EB; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .sidebar-user-role { font-size: 11px; color: var(--sidebar-text); }
  .sidebar-logout {
    background: none;
    border: none;
    color: var(--sidebar-text);
    cursor: pointer;
    padding: 4px;
    border-radius: 6px;
    transition: all .15s;
    font-size: 16px;
    display: flex; align-items: center;
    flex-shrink: 0;
  }
  .sidebar.is-collapsed .sidebar-logout { opacity: 0; pointer-events: none; }
  .sidebar-logout:hover { color: var(--red); background: rgba(239,68,68,.1); }

  /* ══ WRAPPER ══════════════════════════════ */
  .wrapper {
    margin-left: var(--sb-full);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    transition: margin-left .25s cubic-bezier(.4,0,.2,1);
  }
  body.sb-collapsed .wrapper { margin-left: var(--sb-mini); }

  /* ══ TOPBAR ═══════════════════════════════ */
  .topbar {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    position: sticky;
    top: 0;
    z-index: 50;
    box-shadow: var(--shadow-sm);
    gap: 12px;
  }
  .topbar-left { display: flex; align-items: center; gap: 10px; min-width: 0; }
  .topbar-title { font-size: 17px; font-weight: 700; color: var(--text-1); line-height: 1.2; }
  .topbar-breadcrumb {
    display: flex !important;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    color: var(--text-3);
    /* Reset semua style Bootstrap .breadcrumb */
    background: none !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 0 !important;
    list-style: none !important;
    flex-wrap: nowrap;
  }
  .topbar-breadcrumb .sep { font-size: 10px; color: var(--border); }
  .topbar-breadcrumb .breadcrumb-item + .breadcrumb-item::before { display: none !important; }
  .topbar-breadcrumb span,
  .topbar-breadcrumb a {
    color: var(--text-3) !important;
    text-decoration: none !important;
    font-size: 11px !important;
  }
  .topbar-breadcrumb a:hover { color: var(--brand) !important; }
  .topbar-right { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }

  /* Collapse button */
  .sb-toggle-btn {
    width: 34px; height: 34px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    background: var(--surface);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-2);
    cursor: pointer;
    font-size: 18px;
    flex-shrink: 0;
    transition: all .15s;
  }
  .sb-toggle-btn:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }

  /* Live pill */
  .live-pill {
    display: flex; align-items: center; gap: 5px;
    padding: 4px 11px;
    border-radius: 20px;
    font-size: 11px; font-weight: 600;
    color: #065F46;
    background: var(--green-light);
    border: 1px solid #A7F3D0;
    user-select: none;
  }
  .live-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--green);
    position: relative; flex-shrink: 0;
  }
  .live-dot::after {
    content: '';
    position: absolute; inset: -3px;
    border-radius: 50%;
    background: rgba(16,185,129,.3);
    animation: livepulse 1.8s ease-out infinite;
  }
  @keyframes livepulse {
    0%   { transform: scale(1); opacity: 1; }
    100% { transform: scale(2.8); opacity: 0; }
  }

  /* Date chip */
  .topbar-date {
    display: flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; color: var(--text-2);
    background: var(--surface-3);
    padding: 4px 12px;
    border-radius: 20px;
    border: 1px solid var(--border);
    white-space: nowrap;
  }
  .topbar-date i { font-size: 12px; }

  /* Icon btn */
  .tb-icon-btn {
    width: 34px; height: 34px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    background: var(--surface);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-2);
    cursor: pointer;
    font-size: 16px;
    flex-shrink: 0;
    position: relative;
    transition: all .15s;
  }
  .tb-icon-btn:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }
  .tb-notif-dot {
    position: absolute; top: 6px; right: 6px;
    width: 7px; height: 7px;
    background: var(--red);
    border-radius: 50%;
    border: 1.5px solid var(--surface);
  }

  /* Dropdown wrapper */
  .tb-dropdown { position: relative; }
  .tb-dropdown-panel {
    position: absolute;
    right: 0; top: calc(100% + 8px);
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    z-index: 9999;
    overflow: hidden;
    display: none;
    min-width: 290px;
  }
  .tb-dropdown-panel.open {
    display: block;
    animation: dropDown .18s ease;
  }
  @keyframes dropDown {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Notif panel */
  .notif-head {
    padding: 13px 16px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
  }
  .notif-head-title { font-size: 13px; font-weight: 700; color: var(--text-1); }
  .notif-count-badge { background: var(--brand); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; }
  .notif-item {
    display: flex; align-items: flex-start; gap: 11px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--surface-3);
    cursor: pointer;
    transition: background .12s;
  }
  .notif-item:last-of-type { border-bottom: none; }
  .notif-item:hover { background: var(--brand-light); }
  .notif-item-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; flex-shrink: 0;
  }
  .notif-icon-orange { background: var(--brand-light); color: var(--brand); }
  .notif-icon-green  { background: var(--green-light); color: var(--green); }
  .notif-icon-blue   { background: var(--blue-light);  color: var(--blue); }
  .notif-item-text { font-size: 12px; font-weight: 500; color: var(--text-1); line-height: 1.4; }
  .notif-item-time { font-size: 11px; color: var(--text-3); margin-top: 2px; }
  .notif-footer {
    padding: 10px 16px;
    text-align: center;
    font-size: 12px; font-weight: 600; color: var(--brand);
    cursor: pointer;
    background: var(--surface-2);
    border-top: 1px solid var(--border);
    transition: background .12s;
  }
  .notif-footer:hover { background: var(--brand-light); }

  /* Profile btn & panel */
  .profile-btn {
    width: 34px; height: 34px;
    border-radius: 50%;
    background: var(--brand-gradient);
    color: #fff;
    font-size: 13px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    border: 2px solid transparent;
    transition: box-shadow .15s, border-color .15s;
    flex-shrink: 0;
    user-select: none;
  }
  .profile-btn:hover { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(255,107,53,.15); }
  .profile-panel { min-width: 210px !important; }
  .profile-panel-head { display:flex;align-items:center;gap:10px;padding:14px 16px }  
  .profile-panel-name  { font-size: 13px; font-weight: 700; color: var(--text-1); }
  .profile-panel-email { font-size: 11px; color: var(--text-3); margin-top: 2px; }
  .profile-panel-item {
    display:flex;align-items:center;gap:9px;
    width:100%;padding:10px 16px;
    font-size:13px;font-weight:500;color:var(--text-1);
    background:none;border:none;cursor:pointer;
    font-family:'Inter',sans-serif;text-decoration:none;
    transition:background .14s;
  }
  .profile-panel-item:hover { background:var(--surface-2);color:var(--text-1); }
  .profile-panel-item i { font-size: 15px; color: var(--text-3); }
  .profile-panel-item.danger { color:var(--red) }
  .profile-panel-item.danger:hover { background:#FEF2F2 }
  .profile-panel-divider { height: 1px; background: var(--border); margin: 3px 0; }

  /* Mobile toggle */
  .mobile-toggle {
    display: none;
    background: none; border: none;
    font-size: 21px; color: var(--text-2);
    cursor: pointer; padding: 4px;
  }

  /* ══ CONTENT ══════════════════════════════ */
  .content { padding: 28px; flex: 1; }

  .page-header { margin-bottom: 24px; }
  .page-header-title { font-size: 20px; font-weight: 800; color: var(--text-1); }
  .page-header-subtitle { font-size: 13px; color: var(--text-2); margin-top: 3px; }

  .card {
    background: var(--surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
  }
  .card-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    background: transparent;
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
  }
  .card-title { font-size: 14px; font-weight: 700; color: var(--text-1); }
  .card-body { padding: 20px; }

  .btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px;
    border-radius: var(--radius-sm);
    font-size: 13px; font-weight: 600; font-family: 'Inter', sans-serif;
    border: none; cursor: pointer; text-decoration: none;
    transition: all .15s; white-space: nowrap;
  }
  .btn:hover { text-decoration: none; }
  .btn-primary   { background: var(--brand) !important; color: #fff !important; border-color: var(--brand) !important; }
  .btn-primary:hover { background: var(--brand-dark) !important; }
  .btn-secondary { background: var(--surface) !important; color: var(--text-2) !important; border: 1px solid var(--border) !important; }
  .btn-secondary:hover { border-color: var(--brand) !important; color: var(--brand) !important; }
  .btn-danger    { background: var(--red-light) !important; color: #991B1B !important; border: 1px solid #FECACA !important; }
  .btn-danger:hover { background: var(--red) !important; color: #fff !important; }
  .btn-success   { background: var(--green-light) !important; color: #065F46 !important; border: 1px solid #A7F3D0 !important; }
  .btn-success:hover { background: var(--green) !important; color: #fff !important; }
  .btn-sm { padding: 5px 10px !important; font-size: 12px !important; }
  .btn-lg { padding: 11px 24px !important; font-size: 14px !important; }

  .table-wrap { overflow-x: auto; border-radius: 0 0 var(--radius-lg) var(--radius-lg); }
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  thead tr { background: var(--surface-2); }
  th { padding: 11px 16px; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--text-3); border-bottom: 1px solid var(--border); white-space: nowrap; }
  td { padding: 13px 16px; border-bottom: 1px solid var(--border); color: var(--text-1); vertical-align: middle; }
  tbody tr:last-child td { border-bottom: none; }
  tbody tr:hover td { background: var(--surface-2); }

  .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; white-space: nowrap; }
  .badge-pending    { background: var(--yellow-light); color: #92400E; }
  .badge-confirmed  { background: var(--blue-light);   color: #1E40AF; }
  .badge-processing { background: #FEF9C3;             color: #854D0E; }
  .badge-ready      { background: var(--green-light);  color: #065F46; }
  .badge-served     { background: #ECFDF5;             color: #064E3B; }
  .badge-completed  { background: var(--surface-3);    color: #374151; }
  .badge-cancelled  { background: var(--red-light);    color: #991B1B; }
  .badge-paid       { background: var(--green-light);  color: #065F46; }
  .badge-unpaid     { background: var(--red-light);    color: #991B1B; }
  .badge-cash       { background: var(--yellow-light); color: #78350F; }
  .badge-ewallet    { background: var(--purple-light); color: #4C1D95; }
  .badge-qris       { background: var(--green-light);  color: #064E3B; }

  .form-group { margin-bottom: 18px; }
  .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-2); margin-bottom: 6px; }
  .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-size: 14px; font-family: 'Inter', sans-serif; outline: none; background: var(--surface); color: var(--text-1); transition: border-color .15s, box-shadow .15s; }
  .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(255,107,53,.1); }
  select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236B7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px; }

  .alert { padding: 12px 16px; border-radius: var(--radius-sm); font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; border: none; }
  .alert-success { background: var(--green-light); color: #065F46; }
  .alert-error   { background: var(--red-light);   color: #991B1B; }

  .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
  .stat-card { background: var(--surface); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow); border: 1px solid var(--border); display: flex; align-items: center; gap: 16px; transition: box-shadow .2s; }
  .stat-card:hover { box-shadow: var(--shadow-md); }
  .stat-icon { width: 48px; height: 48px; border-radius: var(--radius); display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
  .stat-value { font-size: 24px; font-weight: 800; line-height: 1; color: var(--text-1); }
  .stat-label { font-size: 12px; color: var(--text-2); margin-top: 4px; font-weight: 500; }

  .pagination { display: flex; gap: 4px; margin-top: 20px; list-style: none !important; padding: 0; flex-wrap: wrap; align-items: center; }
  .pagination li { list-style: none !important; }
  .pagination li::marker, .pagination li::before { display: none !important; content: none !important; }
  .page-link { padding: 7px 13px; border-radius: var(--radius-sm) !important; font-size: 13px; font-family: 'Inter', sans-serif; font-weight: 500; text-decoration: none; border: 1.5px solid var(--border) !important; color: var(--text-2) !important; background: var(--surface) !important; display: flex; align-items: center; transition: all .15s; line-height: 1; }
  .page-link:hover { border-color: var(--brand) !important; color: var(--brand) !important; background: var(--brand-light) !important; }
  .page-item.active .page-link { background: var(--brand) !important; color: #fff !important; border-color: var(--brand) !important; font-weight: 700; }
  .page-item.disabled .page-link { opacity: 0.4; pointer-events: none; }
  .page-item:first-child .page-link span, .page-item:last-child .page-link span { display: none; }
  .page-item:first-child .page-link::before { content: '‹'; font-size: 16px; line-height: 1; }
  .page-item:last-child  .page-link::after  { content: '›'; font-size: 16px; line-height: 1; }

  /* ══ SIDEBAR OVERLAY (mobile) ═════════════ */
  .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 99; backdrop-filter: blur(1px); }

  /* ── DELETE CONFIRM MODAL ── */
  .del-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.5);
    z-index: 9998;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(2px);
    padding: 16px;
  }
  .del-modal-overlay.open {
    display: flex;
    animation: delModalFadeIn .15s ease;
  }
  @keyframes delModalFadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }
  .del-modal-box {
    background: var(--surface);
    border-radius: var(--radius-lg);
    width: 380px;
    max-width: 100%;
    padding: 24px;
    box-shadow: var(--shadow-lg);
    animation: delModalPop .22s cubic-bezier(.34,1.56,.64,1);
  }
  @keyframes delModalPop {
    from { transform: scale(.9) translateY(12px); opacity: 0; }
    to   { transform: scale(1) translateY(0); opacity: 1; }
  }
  .del-modal-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 14px;
  }
  .del-modal-icon-wrap {
    animation: delModalShake .5s ease 1;
  }
  .del-modal-icon {
    width: 48px; height: 48px;
    border-radius: 50%;
    background: var(--red-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    color: var(--red);
    animation: delModalRing 1.6s ease-out infinite;
  }
  @keyframes delModalShake {
    0%, 100% { transform: rotate(0); }
    20% { transform: rotate(-8deg); }
    40% { transform: rotate(8deg); }
    60% { transform: rotate(-5deg); }
    80% { transform: rotate(5deg); }
  }
  @keyframes delModalRing {
    0%   { box-shadow: 0 0 0 0 rgba(239,68,68,.35); }
    100% { box-shadow: 0 0 0 10px rgba(239,68,68,0); }
  }
  .del-modal-close {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-3);
    padding: 4px;
    border-radius: 6px;
    font-size: 18px;
    line-height: 1;
    transition: all .15s;
  }
  .del-modal-close:hover { background: var(--surface-3); color: var(--text-1); }
  .del-modal-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text-1);
    margin: 0 0 6px;
  }
  .del-modal-desc {
    font-size: 13px;
    color: var(--text-2);
    margin: 0 0 20px;
    line-height: 1.5;
  }
  .del-modal-desc strong { color: var(--text-1); font-weight: 600; }
  .del-modal-actions {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
  }
  .del-modal-btn-cancel {
    padding: 9px 18px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    border-radius: var(--radius-sm);
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-2);
    cursor: pointer;
    transition: all .15s;
  }
  .del-modal-btn-cancel:hover { border-color: var(--text-3); color: var(--text-1); background: var(--surface-2); }
  .del-modal-btn-cancel:active { transform: scale(.97); }
  .del-modal-btn-confirm {
    padding: 9px 18px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'Inter', sans-serif;
    border-radius: var(--radius-sm);
    border: none;
    background: var(--red);
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all .15s;
  }
  .del-modal-btn-confirm:hover { background: #DC2626; box-shadow: 0 2px 8px rgba(239,68,68,.35); }
  .del-modal-btn-confirm:active { transform: scale(.97); }

  @media (max-width: 420px) {
    .del-modal-box { width: 100%; padding: 20px; }
    .del-modal-actions { flex-direction: column-reverse; }
    .del-modal-actions button { width: 100%; justify-content: center; }
  }
  /* ══ RESPONSIVE ═══════════════════════════ */
  @media (max-width: 1024px) {
    .sidebar { transform: translateX(-100%); width: var(--sb-full) !important; }
    .sidebar.mobile-open { transform: translateX(0); box-shadow: var(--shadow-lg); }
    .sidebar-overlay.open { display: block; }
    .wrapper { margin-left: 0 !important; }
    .mobile-toggle { display: flex; align-items: center; }
    .sb-toggle-btn { display: none; }
    .live-pill { display: none; }
  }
  @media (max-width: 768px) {
    .content { padding: 16px; }
    .topbar  { padding: 0 16px; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .stat-value { font-size: 20px; }
    .topbar-date { display: none; }
  }
  @media (max-width: 480px) {
    .stats-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    .stat-card  { padding: 14px; gap: 10px; }
    .stat-icon  { width: 38px; height: 38px; font-size: 18px; }
  }
</style>
@stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

{{-- ════ SIDEBAR ════ --}}
<nav class="sidebar" id="sidebar">

  <div class="sidebar-brand">
    <div class="sidebar-brand-icon">
      <i class="ti ti-tools-kitchen-2" style="color:#fff;font-size:18px"></i>
    </div>
    <div class="sidebar-brand-text">
      <div class="name">FoodOrder</div>
      <div class="role">Admin Panel</div>
    </div>
  </div>

  <div class="sidebar-nav">

    <span class="nav-section">Menu Utama</span>
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bi bi-grid-1x2"></i>
      <span class="nav-label">Dashboard</span>
      <span class="nav-tooltip">Dashboard</span>
    </a>
    <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
      <i class="bi bi-receipt"></i>
      <span class="nav-label">Pesanan</span>
      @php $pending = \App\Models\Order::where('status','pending')->count() @endphp
      @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
      <span class="nav-tooltip">Pesanan{{ $pending > 0 ? ' ('.$pending.')' : '' }}</span>
    </a>

    <span class="nav-section">Manajemen</span>
    <a href="{{ route('admin.menu.index') }}" class="nav-item {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
      <i class="bi bi-journal-text"></i>
      <span class="nav-label">Menu</span>
      <span class="nav-tooltip">Menu</span>
    </a>
    <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
      <i class="bi bi-tags"></i>
      <span class="nav-label">Kategori</span>
      <span class="nav-tooltip">Kategori</span>
    </a>
    <a href="{{ route('admin.tables.index') }}" class="nav-item {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
      <i class="bi bi-grid"></i>
      <span class="nav-label">Meja</span>
      <span class="nav-tooltip">Meja</span>
    </a>

    <span class="nav-section">Analitik</span>
    <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
      <i class="bi bi-bar-chart"></i>
      <span class="nav-label">Laporan</span>
      <span class="nav-tooltip">Laporan</span>
    </a>

  </div>

  <div class="sidebar-user">
    <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
    <div class="sidebar-user-info">
      <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
      <div class="sidebar-user-role">Administrator</div>
    </div>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="sidebar-logout" title="Logout"><i class="bi bi-box-arrow-right"></i></button>
    </form>
  </div>

</nav>

{{-- ════ GLOBAL NOTIF POPUP ════ --}}
<div id="globalNotifWrap" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;max-width:340px;width:100%;pointer-events:none"></div>

{{-- ════ DELETE CONFIRM MODAL ════ --}}
<div id="deleteModalOverlay" class="del-modal-overlay">
  <div class="del-modal-box">
    <div class="del-modal-top">
      <div class="del-modal-icon-wrap">
        <div class="del-modal-icon">
          <i class="bi bi-trash"></i>
        </div>
      </div>
      <button type="button" class="del-modal-close" onclick="closeDeleteModal()" aria-label="Tutup">
        <i class="bi bi-x"></i>
      </button>
    </div>
    <p class="del-modal-title">Hapus item ini?</p>
    <p class="del-modal-desc">
      Kamu akan menghapus <strong id="delModalItemName">item ini</strong> secara permanen.
      Tindakan ini tidak dapat dibatalkan.
    </p>
    <div class="del-modal-actions">
      <button type="button" class="del-modal-btn-cancel" onclick="closeDeleteModal()">Batal</button>
      <button type="button" class="del-modal-btn-confirm" id="delModalConfirmBtn">
        <i class="bi bi-trash"></i> Ya, Hapus
      </button>
    </div>
  </div>
</div>

{{-- ════ WRAPPER ════ --}}
<div class="wrapper" id="mainWrapper">

  {{-- TOPBAR --}}
  <div class="topbar">
    <div class="topbar-left">
      {{-- Desktop: collapse sidebar --}}
      <button class="sb-toggle-btn" onclick="toggleCollapse()" title="Toggle sidebar">
        <i class="bi bi-layout-sidebar" id="sbCollapseIcon"></i>
      </button>
      {{-- Mobile: open sidebar --}}
      <button class="mobile-toggle" onclick="openMobileSidebar()">
        <i class="bi bi-list"></i>
      </button>
      <div>
        <div class="topbar-title">@yield('title', 'Dashboard')</div>
        <div class="topbar-breadcrumb">
          <span>FoodOrder</span>
          <span class="sep">›</span>
          @yield('breadcrumb')
        </div>
      </div>
    </div>

    <div class="topbar-right">
      {{-- Live --}}
      <div class="live-pill">
        <span class="live-dot"></span>
        Live
      </div>
      {{-- Date --}}
      <div class="topbar-date">
        <i class="bi bi-calendar3"></i>
        {{ now()->translatedFormat('d M Y') }}
      </div>

      {{-- Notifikasi --}}
      <div class="tb-dropdown">
        <button class="tb-icon-btn" onclick="togglePanel('notifPanel')" title="Notifikasi">
          <i class="bi bi-bell"></i>
          @if($pending > 0)<span class="tb-notif-dot"></span>@endif
        </button>
        <div class="tb-dropdown-panel" id="notifPanel">
          <div class="notif-head">
            <span class="notif-head-title">Notifikasi</span>
            @if($pending > 0)<span class="notif-count-badge">{{ $pending }} baru</span>@endif
          </div>
          @if($pending > 0)
            <div class="notif-item" onclick="window.location='{{ route('admin.orders.index') }}'">
              <div class="notif-item-icon notif-icon-orange"><i class="bi bi-receipt"></i></div>
              <div>
                <div class="notif-item-text">{{ $pending }} pesanan menunggu konfirmasi</div>
                <div class="notif-item-time">Baru saja</div>
              </div>
            </div>
          @else
            <div style="padding:24px 16px;text-align:center;color:var(--text-3);font-size:13px;">
              <i class="bi bi-bell-slash" style="font-size:24px;display:block;margin-bottom:8px;"></i>
              Tidak ada notifikasi baru
            </div>
          @endif
          <div class="notif-footer" onclick="window.location='{{ route('admin.orders.index') }}'">Lihat semua pesanan →</div>
        </div>
      </div>

      {{-- Profile --}}
      <div class="tb-dropdown">
        <div class="profile-btn" onclick="togglePanel('profilePanel')" title="{{ auth()->user()->name }}">
          {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="tb-dropdown-panel profile-panel" id="profilePanel">
          <div class="profile-panel-head">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--brand-gradient);display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:800;color:#fff;flex-shrink:0">
              {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
              <div class="profile-panel-name">{{ auth()->user()->name }}</div>
              <div class="profile-panel-email">{{ auth()->user()->email }}</div>
            </div>
          </div>
          <div class="profile-panel-divider"></div>
          <a href="{{ route('admin.profile.edit') }}" class="profile-panel-item">
            <i class="bi bi-person-gear"></i> Edit Profil
          </a>
          <div class="profile-panel-divider"></div>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="profile-panel-item danger">
              <i class="bi bi-box-arrow-right"></i> Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- CONTENT --}}
  <div class="content">
    @if(session('success'))
      <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>

</div>

@stack('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<style>
/* ── GLOBAL NOTIFICATION POPUP ── */
.gnotif {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 8px 32px rgba(0,0,0,.16), 0 2px 8px rgba(0,0,0,.08);
  padding: 14px 16px;
  border-left: 4px solid var(--brand, #FF6B35);
  pointer-events: all;
  animation: gnotif-in .3s cubic-bezier(.34,1.56,.64,1);
  position: relative;
  max-width: 340px;
  width: 100%;
}
.gnotif.payment { border-left-color: var(--green, #10B981); }
@keyframes gnotif-in {
  from { transform: translateX(360px); opacity: 0; }
  to   { transform: translateX(0);     opacity: 1; }
}
.gnotif-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; margin-bottom: 4px; }
.gnotif-title  { font-size: 14px; font-weight: 700; color: #111827; }
.gnotif-body   { font-size: 13px; color: #6B7280; line-height: 1.4; }
.gnotif-close  {
  background: none; border: none; cursor: pointer;
  color: #9CA3AF; font-size: 16px; line-height: 1;
  padding: 0; flex-shrink: 0; margin-top: -1px;
  transition: color .14s;
}
.gnotif-close:hover { color: #374151; }
.gnotif-actions { display: flex; gap: 8px; margin-top: 10px; }
.gnotif-btn {
  flex: 1; padding: 7px 0; border-radius: 8px;
  font-size: 12px; font-weight: 600; font-family: 'Inter', sans-serif;
  border: none; cursor: pointer; transition: all .14s;
}
.gnotif-btn-primary  { background: var(--brand, #FF6B35); color: #fff; }
.gnotif-btn-primary:hover { background: #E85A24; }
.gnotif-btn-secondary { background: #F3F4F6; color: #374151; }
.gnotif-btn-secondary:hover { background: #E5E7EB; }
</style>
<script>
  /* ══ DELETE CONFIRM MODAL (ganti confirm() browser) ══════════════════════════ */
  var _delModalForm = null;

  function confirmDelete(form, name) {
    _delModalForm = form;
    document.getElementById('delModalItemName').textContent = '"' + name + '"';
    document.getElementById('deleteModalOverlay').classList.add('open');
  }

  function closeDeleteModal() {
    document.getElementById('deleteModalOverlay').classList.remove('open');
    _delModalForm = null;
  }

  document.getElementById('delModalConfirmBtn').addEventListener('click', function() {
    if (_delModalForm) {
      var btn = this;
      btn.disabled = true;
      btn.innerHTML = '<i class="bi bi-arrow-repeat" style="animation:spin .6s linear infinite"></i> Menghapus...';
      _delModalForm.submit();
    }
  });

  document.getElementById('deleteModalOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteModal();
  });

  var spinStyle = document.createElement('style');
  spinStyle.textContent = '@keyframes spin { from { transform: rotate(0); } to { transform: rotate(360deg); } }';
  document.head.appendChild(spinStyle);

  /* ══ SIDEBAR & UI ══════════════════════════════════════ */
  (function(){
    if(localStorage.getItem('sb_collapsed')==='1'){
      document.getElementById('sidebar').classList.add('is-collapsed');
      document.body.classList.add('sb-collapsed');
      var icon=document.getElementById('sbCollapseIcon');
      if(icon) icon.className='bi bi-layout-sidebar-reverse';
    }
  })();

  function toggleCollapse(){
    var sb=document.getElementById('sidebar');
    var icon=document.getElementById('sbCollapseIcon');
    var collapsed=sb.classList.toggle('is-collapsed');
    document.body.classList.toggle('sb-collapsed',collapsed);
    localStorage.setItem('sb_collapsed',collapsed?'1':'0');
    icon.className=collapsed?'bi bi-layout-sidebar-reverse':'bi bi-layout-sidebar';
  }
  function openMobileSidebar(){
    document.getElementById('sidebar').classList.add('mobile-open');
    document.getElementById('sidebarOverlay').classList.add('open');
  }
  function closeMobileSidebar(){
    document.getElementById('sidebar').classList.remove('mobile-open');
    document.getElementById('sidebarOverlay').classList.remove('open');
  }
  function togglePanel(id){
    var panel=document.getElementById(id);
    var isOpen=panel.classList.contains('open');
    document.querySelectorAll('.tb-dropdown-panel').forEach(function(p){p.classList.remove('open');});
    if(!isOpen) panel.classList.add('open');
  }
  document.addEventListener('click',function(e){
    if(!e.target.closest('.tb-dropdown'))
      document.querySelectorAll('.tb-dropdown-panel').forEach(function(p){p.classList.remove('open');});
  });
  window.addEventListener('resize',function(){
    if(window.innerWidth>1024) closeMobileSidebar();
  });

  /* ══ GLOBAL REVERB NOTIFICATION SYSTEM ══════════════════ */
  (function() {
    var wrap = document.getElementById('globalNotifWrap');
    var notifCount = 0;

    /* ── Show popup ── */
    function showNotif(title, body, type, orderId) {
      var id = 'gn-' + Date.now() + '-' + (notifCount++);
      var isPay = type === 'payment';

      var el = document.createElement('div');
      el.id = id;
      el.className = 'gnotif' + (isPay ? ' payment' : '');
      el.innerHTML =
        '<div class="gnotif-header">' +
          '<div class="gnotif-title">' +
            (isPay
              ? '<i class="bi bi-check-circle-fill" style="color:#10B981;margin-right:6px"></i>'
              : '<i class="bi bi-bell-fill" style="color:#FF6B35;margin-right:6px"></i>') +
            escHtml(title) +
          '</div>' +
          '<button class="gnotif-close" onclick="dismissNotif(\'' + id + '\')">✕</button>' +
        '</div>' +
        '<div class="gnotif-body">' + escHtml(body) + '</div>' +
        '<div class="gnotif-actions">' +
          '<button class="gnotif-btn gnotif-btn-primary" onclick="window.open(\'/admin/orders/' + orderId + '/print\',\'_blank\');dismissNotif(\'' + id + '\')">Cetak Struk</button>' +
          '<button class="gnotif-btn gnotif-btn-secondary" onclick="dismissNotif(\'' + id + '\')">Tutup</button>' +
        '</div>';

      wrap.prepend(el);

      /* auto dismiss after 10s */
      setTimeout(function() { dismissNotif(id); }, 10000);

      /* update notif bell counter in topbar */
      updateNotifBell(1);
    }

    window.dismissNotif = function(id) {
      var el = document.getElementById(id);
      if (!el) return;
      el.style.transition = 'transform .25s ease, opacity .25s ease';
      el.style.transform  = 'translateX(360px)';
      el.style.opacity    = '0';
      setTimeout(function() { if (el.parentNode) el.parentNode.removeChild(el); }, 280);
    };

    function escHtml(str) {
      return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    /* ── Update bell dot in topbar ── */
    function updateNotifBell(delta) {
      var dot = document.querySelector('.tb-notif-dot');
      if (!dot) {
        var btn = document.querySelector('.tb-icon-btn');
        if (btn) {
          var d = document.createElement('span');
          d.className = 'tb-notif-dot';
          btn.appendChild(d);
        }
      }
    }

    /* ── Play sound ── */
    function playSound() {
      try {
        var ctx  = new AudioContext();
        var osc  = ctx.createOscillator();
        var gain = ctx.createGain();
        osc.connect(gain); gain.connect(ctx.destination);
        osc.frequency.value = 880;
        gain.gain.setValueAtTime(0.3, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
        osc.start(); osc.stop(ctx.currentTime + 0.4);
      } catch(e) {}
    }

    /* ── Init Reverb (wait for Echo to be ready) ── */
    function initGlobalReverb() {
      if (!window.Echo) { return; }
      if (window._globalReverbInit) { return; }
      window._globalReverbInit = true;

      window.Echo.private('admin-orders')
        .listen('.new-order', function(data) {
          showNotif(
            'Pesanan Baru!',
            (data.table || '-') + ' · ' + (data.items_count || 0) + ' item · Rp ' + Math.round(data.total).toLocaleString('id-ID'),
            'order',
            data.id
          );
          playSound();
          /* refresh pending badge in sidebar */
          refreshPendingBadge();
        })
        .listen('.payment-confirmed', function(data) {
          showNotif(
            'Pembayaran Berhasil!',
            (data.table || '-') + ' · Rp ' + Math.round(data.total).toLocaleString('id-ID'),
            'payment',
            data.id
          );
          refreshPendingBadge();
        });

      console.log('Global Reverb listening on PRIVATE channel admin-orders');
    }

    /* ── Refresh pending badge on sidebar without full reload ── */
    function refreshPendingBadge() {
      fetch('/api/admin/orders/pending', { headers: { 'Accept': 'application/json' } })
        .then(function(r) { return r.ok ? r.json() : []; })
        .then(function(data) {
          var pending = data.filter(function(o) { return o.status === 'pending'; }).length;
          /* update sidebar badge */
          var badges = document.querySelectorAll('.nav-badge');
          badges.forEach(function(b) {
            var parent = b.closest('a');
            if (parent && parent.href && parent.href.includes('/admin/orders')) {
              if (pending > 0) { b.textContent = pending; b.style.display = ''; }
              else { b.style.display = 'none'; }
            }
          });
          /* update topbar notif panel */
          var notifHead = document.querySelector('.notif-count-badge');
          if (notifHead) notifHead.textContent = pending + ' baru';
        })
        .catch(function() {});
    }

    /* Try immediately, then retry until Echo is available */
    var attempts = 0;
    var timer = setInterval(function() {
      attempts++;
      if (window.Echo) {
        clearInterval(timer);
        initGlobalReverb();
      }
      if (attempts > 30) clearInterval(timer); // max 15 detik
    }, 500);

  })();
</script>
</body>
</html>