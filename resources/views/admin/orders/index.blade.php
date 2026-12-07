@extends('admin.layout')
@section('title', 'Pesanan')

@section('breadcrumb')
  <a href="{{ route('admin.orders.index') }}">Pesanan</a>
@endsection

@push('styles')
<style>
  .filter-bar {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
  }
  .filter-bar .form-control {
    padding: 7px 12px;
    font-size: 13px;
    height: auto;
  }
  select.form-control {
    min-width: 150px;
  }

  .order-number-cell { font-weight: 700; font-size: 13px; color: var(--text-1); }
  .order-number-cell small { display: block; font-size: 11px; font-weight: 400; color: var(--text-3); margin-top: 2px; }

  .table-actions { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }

  .status-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: var(--radius-sm);
    font-size: 12px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    transition: all .15s;
    white-space: nowrap;
  }
  .status-btn:hover { opacity: .85; transform: translateY(-1px); }
  .btn-konfirmasi { background: var(--brand); color: #fff; }
  .btn-siap       { background: var(--blue-light); color: var(--blue); border: 1px solid #BFDBFE; }
  .btn-sajikan    { background: var(--green-light); color: var(--green); border: 1px solid #A7F3D0; }
  .btn-selesai    { background: var(--surface-3); color: var(--text-2); border: 1px solid var(--border); }
  .btn-lunas      { background: var(--green-light); color: #065F46; border: 1px solid #A7F3D0; }

  .stats-grid { margin-bottom: 20px; }

  tbody tr { transition: background .1s; }

  .empty-row td { text-align: center; padding: 48px; color: var(--text-3); }
  .empty-row .empty-icon { font-size: 32px; margin-bottom: 8px; display: block; }

  /* Auto-refresh indicator */
  .refresh-indicator {
    display: flex; align-items: center; gap: 6px;
    font-size: 12px; color: var(--text-3);
  }
  .refresh-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--green);
    animation: blink 2s infinite;
  }
  @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

  /* ══════════════════════════════════
     RESPONSIVE — hanya CSS tambahan,
     tidak ubah struktur HTML apapun
     ══════════════════════════════════ */

  /* Tablet ≤1024px: sembunyikan kolom tidak kritis */
  @media (max-width: 1024px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
    .card-header { flex-wrap: wrap; gap: 10px; }
    .col-hide-md { display: none !important; }
    .filter-bar form { flex-wrap: wrap; }
  }

  /* Mobile ≤640px: tabel scroll horizontal, font lebih kecil */
  @media (max-width: 640px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 10px; }
    .stat-card  { padding: 12px; gap: 10px; }
    .stat-icon  { width: 36px; height: 36px; font-size: 16px !important; }
    .stat-value { font-size: 18px !important; }
    .stat-label { font-size: 11px; }

    .card-header { flex-direction: column; align-items: flex-start; padding: 12px 14px; }
    .filter-bar { width: 100%; }
    .filter-bar form { width: 100%; }
    .filter-bar select,
    .filter-bar input[type=date] { flex: 1; min-width: 0; }

    /* Tabel bisa scroll ke samping */
    .table-wrap { -webkit-overflow-scrolling: touch; }
    table { font-size: 12px; }
    th, td { padding: 9px 10px !important; }

    .status-btn { padding: 4px 8px; font-size: 11px; }

    .table-actions { gap: 4px; }

    .pagination-wrap {
      flex-direction: column;
      align-items: flex-start !important;
      gap: 10px;
    }
  }

  /* Extra small ≤400px */
  @media (max-width: 400px) {
    .stats-grid { gap: 8px; }
    .stat-card  { padding: 10px; }
    .content    { padding: 12px !important; }
  }
</style>
@endpush

@section('content')

{{-- Stats --}}
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:var(--brand-light)">
      <i class="bi bi-bell" style="color:var(--brand);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value">{{ $stats['pending'] }}</div>
      <div class="stat-label">Menunggu</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:var(--blue-light)">
      <i class="bi bi-lightning" style="color:var(--blue);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value">{{ $stats['processing'] }}</div>
      <div class="stat-label">Diproses</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:var(--green-light)">
      <i class="bi bi-check-circle" style="color:var(--green);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value">{{ $stats['ready'] }}</div>
      <div class="stat-label">Siap Saji</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#FFFBEB">
      <i class="bi bi-cash-stack" style="color:var(--yellow);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value" style="font-size:16px">Rp {{ number_format($stats['today_revenue'],0,',','.') }}</div>
      <div class="stat-label">Pendapatan Hari Ini</div>
    </div>
  </div>
</div>

{{-- Table card --}}
<div class="card">
  <div class="card-header">
    <div style="display:flex;align-items:center;gap:10px">
      <span class="card-title">Daftar Pesanan</span>
    </div>
    <div class="filter-bar">
      <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
        <select name="status" class="form-control" onchange="this.form.submit()">
          <option value="">Semua Status</option>
          <option value="pending"    {{ request('status')=='pending'    ? 'selected':'' }}>Menunggu</option>
          <option value="confirmed"  {{ request('status')=='confirmed'  ? 'selected':'' }}>Dikonfirmasi</option>
          <option value="processing" {{ request('status')=='processing' ? 'selected':'' }}>Diproses</option>
          <option value="ready"      {{ request('status')=='ready'      ? 'selected':'' }}>Siap Saji</option>
          <option value="served"     {{ request('status')=='served'     ? 'selected':'' }}>Disajikan</option>
          <option value="completed"  {{ request('status')=='completed'  ? 'selected':'' }}>Selesai</option>
          <option value="cancelled"  {{ request('status')=='cancelled'  ? 'selected':'' }}>Dibatalkan</option>
        </select>
        <input type="date" name="date" value="{{ request('date') }}" class="form-control" onchange="this.form.submit()">
        @if(request('status') || request('date'))
          <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-x"></i> Reset
          </a>
        @endif
      </form>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>No. Order</th>
          <th>Meja</th>
          <th class="col-hide-md">Pelanggan</th>
          <th>Item</th>
          <th>Total</th>
          <th class="col-hide-md">Pembayaran</th>
          <th>Status</th>
          <th class="col-hide-md">Waktu</th>
          <th style="text-align:center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
        <tr>
          {{-- No Order --}}
          <td>
            <div class="order-number-cell">
              {{ $order->order_number }}
              <small>ID #{{ $order->id }}</small>
            </div>
          </td>

          {{-- Meja --}}
          <td>
            <div style="display:flex;align-items:center;gap:6px">
              <div style="width:28px;height:28px;background:var(--brand-light);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-grid" style="color:var(--brand);font-size:13px"></i>
              </div>
              <span style="font-weight:600;font-size:13px">{{ $order->table->name }}</span>
            </div>
          </td>

          {{-- Pelanggan --}}
          <td class="col-hide-md">
            @if($order->customer_name)
              <div style="display:flex;align-items:center;gap:6px">
                <div style="width:26px;height:26px;background:var(--purple-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#6D28D9;flex-shrink:0">
                  {{ strtoupper(substr($order->customer_name, 0, 1)) }}
                </div>
                <span style="font-size:13px">{{ $order->customer_name }}</span>
              </div>
            @else
              <span style="color:var(--text-3);font-size:12px">Tanpa nama</span>
            @endif
          </td>

          {{-- Item --}}
          <td>
            <span style="font-weight:600;font-size:13px">{{ $order->items->count() }}</span>
            <span style="color:var(--text-3);font-size:12px"> item</span>
          </td>

          {{-- Total --}}
          <td>
            <span style="font-weight:700;font-size:14px">Rp {{ number_format($order->total,0,',','.') }}</span>
          </td>

          {{-- Pembayaran --}}
          <td class="col-hide-md">
            <div style="display:flex;flex-direction:column;gap:4px">
              <span class="badge badge-{{ $order->payment_method }}">
                <i class="bi {{ ['cash'=>'bi-cash','ewallet'=>'bi-phone','qris'=>'bi-qr-code'][$order->payment_method] ?? 'bi-credit-card' }}"></i>
                {{ ['cash'=>'Kasir','ewallet'=>'E-Wallet','qris'=>'QRIS'][$order->payment_method] ?? '-' }}
              </span>
              <span class="badge badge-{{ $order->payment_status }}">
                @if($order->payment_status === 'paid')
                  <i class="bi bi-check-circle-fill"></i> Lunas
                @else
                  <i class="bi bi-clock"></i> Belum Bayar
                @endif
              </span>
            </div>
          </td>

          {{-- Status --}}
          <td>
            <span class="badge badge-{{ $order->status }}">
              {{ $order->status_label }}
            </span>
          </td>

          {{-- Waktu --}}
          <td class="col-hide-md">
            <div style="font-size:13px;font-weight:500">{{ $order->created_at->format('H:i') }}</div>
            <div style="font-size:11px;color:var(--text-3)">{{ $order->created_at->format('d M Y') }}</div>
          </td>

          {{-- Aksi --}}
          <td>
            <div class="table-actions" style="justify-content:center">
              {{-- Status actions --}}
              @if($order->status === 'pending')
                <button class="status-btn btn-konfirmasi" onclick="updateStatus({{ $order->id }}, 'confirmed')">
                  <i class="bi bi-check-lg"></i> Konfirmasi
                </button>
              @elseif(in_array($order->status, ['confirmed','processing']))
                <button class="status-btn btn-siap" onclick="updateStatus({{ $order->id }}, 'ready')">
                  <i class="bi bi-arrow-right"></i> Siap Saji
                </button>
              @elseif($order->status === 'ready')
                <button class="status-btn btn-sajikan" onclick="updateStatus({{ $order->id }}, 'served')">
                  <i class="bi bi-arrow-right"></i> Sajikan
                </button>
              @elseif($order->status === 'served')
                <button class="status-btn btn-selesai" onclick="updateStatus({{ $order->id }}, 'completed')">
                  <i class="bi bi-check2-all"></i> Selesai
                </button>
              @endif

              {{-- Lunas kasir --}}
              @if($order->payment_status === 'unpaid' && $order->payment_method === 'cash')
                <button class="status-btn btn-lunas" onclick="confirmPayment({{ $order->id }})">
                  <i class="bi bi-cash-coin"></i> Lunas
                </button>
              @endif

              {{-- Detail --}}
              <a href="{{ route('admin.orders.show', $order) }}"
                 class="status-btn" style="background:var(--blue-light);color:var(--blue);border:1px solid #BFDBFE;text-decoration:none">
                <i class="bi bi-eye"></i>
              </a>

              {{-- Cetak --}}
              <a href="{{ route('admin.orders.print', $order) }}" target="_blank"
                 class="status-btn" style="background:var(--surface-3);color:var(--text-2);border:1px solid var(--border);text-decoration:none">
                <i class="bi bi-printer"></i>
              </a>
            </div>
          </td>
        </tr>
        @empty
        <tr class="empty-row">
          <td colspan="9">
            <i class="bi bi-inbox empty-icon"></i>
            Tidak ada pesanan ditemukan
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div class="pagination-wrap" style="padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border)">
    <div style="font-size:13px;color:var(--text-3)">
      Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}
      dari {{ $orders->total() }} pesanan
    </div>
    {{ $orders->links() }}
  </div>
</div>

@endsection

@push('scripts')
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;

async function updateStatus(id, status) {
  const btn = event.currentTarget;
  const original = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-hourglass-split"></i>';

  const res = await fetch(`/admin/orders/${id}/status`, {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
    body: JSON.stringify({ status })
  });

  if (res.ok) {
    location.reload();
  } else {
    btn.disabled = false;
    btn.innerHTML = original;
    alert('Gagal update status');
  }
}

async function confirmPayment(id) {
  const btn = event.currentTarget;
  btn.disabled = true;

  const res = await fetch(`/admin/orders/${id}/confirm-payment`, {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
  });

  if (res.ok) {
    location.reload();
  } else {
    btn.disabled = false;
    alert('Gagal konfirmasi pembayaran');
  }
}
</script>
@endpush