@extends('admin.layout')
@section('title', 'Laporan')

@section('breadcrumb')
  <a href="{{ route('admin.reports.index') }}">Laporan</a>
@endsection

@push('styles')
<style>
/* ═══════════════════════════════════════
   FILTER CARD
═══════════════════════════════════════ */
.rp-filter {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 16px 20px;
  margin-bottom: 18px;
  box-shadow: var(--shadow);
}
.rp-filter-row {
  display: flex;
  gap: 10px;
  align-items: flex-end;
  flex-wrap: wrap;
}
.rp-filter-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
  flex: 1;
  min-width: 150px;
}
.rp-filter-group label {
  font-size: 11px;
  font-weight: 600;
  color: var(--text-2);
  letter-spacing: .2px;
}
.rp-filter-group input[type="date"] {
  font-size: 13px;
  padding: 8px 12px;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  background: var(--surface);
  color: var(--text-1);
  font-family: 'Inter', sans-serif;
  outline: none;
  transition: border-color .15s, box-shadow .15s;
  width: 100%;
}
.rp-filter-group input[type="date"]:focus {
  border-color: var(--brand);
  box-shadow: 0 0 0 3px rgba(255,107,53,.1);
}
.rp-filter-actions {
  display: flex;
  gap: 8px;
  flex-shrink: 0;
}

/* ═══════════════════════════════════════
   STATS GRID
═══════════════════════════════════════ */
.rp-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 12px;
  margin-bottom: 18px;
}
.rp-stat {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: var(--shadow);
  transition: box-shadow .2s, border-color .2s;
}
.rp-stat:hover { box-shadow: var(--shadow-md); border-color: var(--brand); }
.rp-stat-icon {
  width: 40px; height: 40px;
  border-radius: var(--radius);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}
.rp-stat-icon.blue   { background: var(--blue-light);   color: var(--blue); }
.rp-stat-icon.green  { background: var(--green-light);  color: var(--green); }
.rp-stat-icon.orange { background: var(--brand-light);  color: var(--brand); }
.rp-stat-icon.purple { background: var(--purple-light); color: var(--purple); }
.rp-stat-icon.coral  { background: #FFF0ED;             color: #C2410C; }
.rp-stat-body {}
.rp-stat-label { font-size: 11px; color: var(--text-2); font-weight: 500; }
.rp-stat-value { font-size: 16px; font-weight: 800; color: var(--text-1); line-height: 1.2; margin-top: 2px; }
.rp-stat-value.sm { font-size: 13px; }

/* ═══════════════════════════════════════
   MAIN TABLE CARD
═══════════════════════════════════════ */
.rp-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow);
  overflow: hidden;
}
.rp-card-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 14px 20px;
  border-bottom: 1px solid var(--border);
  background: var(--surface-2);
  flex-wrap: wrap; gap: 8px;
}
.rp-card-title {
  font-size: 13px; font-weight: 700; color: var(--text-1);
  display: flex; align-items: center; gap: 8px;
}
.rp-card-meta { font-size: 12px; color: var(--text-3); }

/* Export button */
.btn-export {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 6px 14px;
  background: var(--surface); color: var(--text-2);
  border: 1px solid var(--border); border-radius: var(--radius-sm);
  font-size: 12px; font-weight: 600; font-family: 'Inter', sans-serif;
  cursor: pointer; text-decoration: none; transition: all .15s;
}
.btn-export:hover { border-color: var(--green); color: var(--green); background: var(--green-light); text-decoration: none; }

/* Table */
.rp-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.rp-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.rp-table thead tr { background: var(--surface-2); }
.rp-table th {
  padding: 10px 16px;
  text-align: left;
  font-size: 10px; font-weight: 700;
  text-transform: uppercase; letter-spacing: .7px;
  color: var(--text-3);
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}
.rp-table td {
  padding: 12px 16px;
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
  color: var(--text-1);
}
.rp-table tbody tr:last-child td { border-bottom: none; }
.rp-table tbody tr { transition: background .1s; }
.rp-table tbody tr:hover td { background: var(--surface-2); }

/* Cell types */
.order-num { font-size: 12px; font-weight: 700; font-family: monospace; color: var(--text-2); }
.cell-amount { font-weight: 700; color: var(--text-1); }
.cell-muted  { font-size: 12px; color: var(--text-2); }
.cell-time   { font-size: 11px; color: var(--text-3); white-space: nowrap; }

/* Payment badges */
.pay-badge {
  display: inline-flex; align-items: center; gap: 4px;
  font-size: 11px; font-weight: 600;
  padding: 3px 9px; border-radius: 20px;
  white-space: nowrap;
}
.pay-cash    { background: var(--yellow-light); color: #78350F; border: 1px solid #FDE68A; }
.pay-ewallet { background: var(--purple-light); color: #4C1D95; border: 1px solid #DDD6FE; }
.pay-qris    { background: var(--green-light);  color: #065F46; border: 1px solid #A7F3D0; }

/* Empty state */
.rp-empty {
  text-align: center;
  padding: 48px 24px;
}
.rp-empty i { font-size: 36px; color: var(--text-3); display: block; margin-bottom: 10px; }
.rp-empty-title { font-size: 14px; font-weight: 700; color: var(--text-1); margin-bottom: 5px; }
.rp-empty-desc  { font-size: 13px; color: var(--text-2); }

/* Summary footer */
.rp-footer {
  display: flex; align-items: center; justify-content: space-between;
  padding: 12px 20px;
  border-top: 1px solid var(--border);
  background: var(--surface-2);
  flex-wrap: wrap; gap: 8px;
}
.rp-footer-count { font-size: 12px; color: var(--text-2); }
.rp-footer-total {
  display: flex; align-items: center; gap: 8px;
  font-size: 13px; font-weight: 700; color: var(--text-1);
}
.rp-footer-total span { color: var(--brand); font-size: 15px; }

/* ═══════════════════════════════════════
   MOBILE CARD VIEW (gantikan tabel di hp)
═══════════════════════════════════════ */
.rp-mobile-list { display: none; }
.rp-mobile-item {
  padding: 14px 16px;
  border-bottom: 1px solid var(--border);
}
.rp-mobile-item:last-child { border-bottom: none; }
.rp-mob-top {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 8px;
}
.rp-mob-num   { font-size: 12px; font-weight: 700; font-family: monospace; color: var(--text-2); }
.rp-mob-total { font-size: 14px; font-weight: 800; color: var(--text-1); }
.rp-mob-meta  {
  display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
  font-size: 11px; color: var(--text-2);
}
.rp-mob-sep { color: var(--border); }

/* ═══════════════════════════════════════
   RESPONSIVE BREAKPOINTS
═══════════════════════════════════════ */

/* Tablet */
@media (max-width: 900px) {
  .rp-stats { grid-template-columns: repeat(3, 1fr); }
  .col-hide-md { display: none !important; }
}

@media (max-width: 768px) {
  .rp-stats { grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .rp-filter-actions { width: 100%; }
  .rp-filter-actions .btn { flex: 1; justify-content: center; }
  .col-hide-sm { display: none !important; }
}

/* Mobile — switch to card layout */
@media (max-width: 560px) {
  .rp-filter { padding: 14px; }
  .rp-filter-row { gap: 10px; }
  .rp-filter-group { min-width: 100%; }

  .rp-stats { grid-template-columns: repeat(2, 1fr); gap: 8px; }
  .rp-stat  { padding: 12px; gap: 10px; }
  .rp-stat-icon { width: 34px; height: 34px; font-size: 15px; }
  .rp-stat-value { font-size: 14px; }

  /* Hide desktop table, show mobile cards */
  .rp-table-wrap { display: none; }
  .rp-mobile-list { display: block; }

  .rp-card-header { padding: 12px 14px; }
  .rp-footer { padding: 10px 14px; }
}

@media (max-width: 400px) {
  .rp-stats { grid-template-columns: repeat(2, 1fr); gap: 6px; }
  .rp-stat  { padding: 10px; }
  .rp-stat-value.sm { font-size: 12px; }
}
</style>
@endpush

@section('content')

{{-- ── Filter ── --}}
<div class="rp-filter">
  <form method="GET" class="rp-filter-row">
    <div class="rp-filter-group">
      <label>Dari tanggal</label>
      <input type="date" name="from" value="{{ $from }}">
    </div>
    <div class="rp-filter-group">
      <label>Sampai tanggal</label>
      <input type="date" name="to" value="{{ $to }}">
    </div>
    <div class="rp-filter-actions">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-funnel"></i> Filter
      </button>
      <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </a>
    </div>
  </form>
</div>

{{-- ── Stats ── --}}
<div class="rp-stats">
  <div class="rp-stat">
    <div class="rp-stat-icon blue"><i class="bi bi-receipt"></i></div>
    <div class="rp-stat-body">
      <div class="rp-stat-label">Total Pesanan</div>
      <div class="rp-stat-value">{{ $summary['total_orders'] }}</div>
    </div>
  </div>
  <div class="rp-stat">
    <div class="rp-stat-icon green"><i class="bi bi-cash-coin"></i></div>
    <div class="rp-stat-body">
      <div class="rp-stat-label">Total Pendapatan</div>
      <div class="rp-stat-value sm">Rp {{ number_format($summary['total_revenue'],0,',','.') }}</div>
    </div>
  </div>

  @foreach($summary['by_payment'] as $method => $total)
  @php
    $icons  = ['cash'=>'bi-cash','ewallet'=>'bi-phone','qris'=>'bi-qr-code'];
    $colors = ['cash'=>'orange','ewallet'=>'purple','qris'=>'coral'];
    $labels = ['cash'=>'Tunai','ewallet'=>'E-Wallet','qris'=>'QRIS'];
  @endphp
  <div class="rp-stat">
    <div class="rp-stat-icon {{ $colors[$method] ?? 'blue' }}">
      <i class="bi {{ $icons[$method] ?? 'bi-credit-card' }}"></i>
    </div>
    <div class="rp-stat-body">
      <div class="rp-stat-label">{{ $labels[$method] ?? $method }}</div>
      <div class="rp-stat-value sm">Rp {{ number_format($total,0,',','.') }}</div>
    </div>
  </div>
  @endforeach
</div>

{{-- ── Table card ── --}}
<div class="rp-card">
  <div class="rp-card-header">
    <div class="rp-card-title">
      <i class="bi bi-table" style="color:var(--text-3)"></i>
      Detail Pesanan
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
      <span class="rp-card-meta">{{ $from }} s/d {{ $to }}</span>
      <a href="{{ route('admin.reports.index', array_merge(request()->query(), ['export'=>'csv'])) }}"
         class="btn-export">
        <i class="bi bi-download"></i> Export CSV
      </a>
    </div>
  </div>

  {{-- ── Desktop table ── --}}
  <div class="rp-table-wrap">
    <table class="rp-table">
      <thead>
        <tr>
          <th>No. Order</th>
          <th>Meja</th>
          <th class="col-hide-sm">Item</th>
          <th class="col-hide-sm">Subtotal</th>
          <th class="col-hide-md">PPN</th>
          <th>Total</th>
          <th>Metode</th>
          <th class="col-hide-sm">Waktu</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
        @php
          $payIcon = ['cash'=>'bi-cash','ewallet'=>'bi-phone','qris'=>'bi-qr-code'];
          $payLabel = ['cash'=>'Tunai','ewallet'=>'E-Wallet','qris'=>'QRIS'];
        @endphp
        <tr>
          <td><span class="order-num">#{{ $order->order_number }}</span></td>
          <td class="cell-muted">{{ $order->table->name }}</td>
          <td class="cell-muted col-hide-sm">{{ $order->items->count() }} item</td>
          <td class="cell-muted col-hide-sm">Rp {{ number_format($order->subtotal,0,',','.') }}</td>
          <td class="cell-muted col-hide-md">Rp {{ number_format($order->tax,0,',','.') }}</td>
          <td class="cell-amount">Rp {{ number_format($order->total,0,',','.') }}</td>
          <td>
            <span class="pay-badge pay-{{ $order->payment_method }}">
              <i class="bi {{ $payIcon[$order->payment_method] ?? 'bi-credit-card' }}" style="font-size:10px"></i>
              {{ $payLabel[$order->payment_method] ?? $order->payment_method }}
            </span>
          </td>
          <td class="cell-time col-hide-sm">{{ $order->created_at->format('H:i · d/m/Y') }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="8">
            <div class="rp-empty">
              <i class="bi bi-inbox"></i>
              <div class="rp-empty-title">Tidak ada data</div>
              <div class="rp-empty-desc">Tidak ada pesanan untuk periode {{ $from }} – {{ $to }}</div>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- ── Mobile card list (< 560px) ── --}}
  <div class="rp-mobile-list">
    @forelse($orders as $order)
    @php
      $payIcon  = ['cash'=>'bi-cash','ewallet'=>'bi-phone','qris'=>'bi-qr-code'];
      $payLabel = ['cash'=>'Tunai','ewallet'=>'E-Wallet','qris'=>'QRIS'];
    @endphp
    <div class="rp-mobile-item">
      <div class="rp-mob-top">
        <span class="rp-mob-num">#{{ $order->order_number }}</span>
        <span class="rp-mob-total">Rp {{ number_format($order->total,0,',','.') }}</span>
      </div>
      <div class="rp-mob-meta">
        <span>{{ $order->table->name }}</span>
        <span class="rp-mob-sep">·</span>
        <span>{{ $order->items->count() }} item</span>
        <span class="rp-mob-sep">·</span>
        <span class="pay-badge pay-{{ $order->payment_method }}" style="padding:2px 7px">
          <i class="bi {{ $payIcon[$order->payment_method] ?? 'bi-credit-card' }}" style="font-size:10px"></i>
          {{ $payLabel[$order->payment_method] ?? $order->payment_method }}
        </span>
        <span class="rp-mob-sep">·</span>
        <span style="color:var(--text-3)">{{ $order->created_at->format('H:i, d/m') }}</span>
      </div>
    </div>
    @empty
    <div class="rp-empty">
      <i class="bi bi-inbox"></i>
      <div class="rp-empty-title">Tidak ada data</div>
      <div class="rp-empty-desc">Tidak ada pesanan untuk periode ini</div>
    </div>
    @endforelse
  </div>

  {{-- ── Footer summary ── --}}
  @if($orders->count() > 0)
  <div class="rp-footer">
    <span class="rp-footer-count">{{ $orders->count() }} pesanan ditemukan</span>
    <div class="rp-footer-total">
      Total: <span>Rp {{ number_format($summary['total_revenue'],0,',','.') }}</span>
    </div>
  </div>
  @endif

</div>
@endsection