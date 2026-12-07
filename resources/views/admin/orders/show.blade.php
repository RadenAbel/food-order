@extends('admin.layout')
@section('title', 'Detail Pesanan')

@section('breadcrumb')
  <a href="{{ route('admin.orders.index') }}">Lihat Pesanan</a>
@endsection

@push('styles')
<style>
  .detail-grid { display: grid; grid-template-columns: 1fr 380px; gap: 20px; align-items: start; }
  .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .info-item label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: var(--text-3); display: block; margin-bottom: 4px; }
  .info-item .value { font-size: 14px; font-weight: 600; color: var(--text-1); }

  .back-btn {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 13px; font-weight: 500; color: var(--text-2);
    text-decoration: none; padding: 6px 12px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    background: var(--surface);
    transition: all .15s;
    margin-bottom: 20px;
  }
  .back-btn:hover { color: var(--brand); border-color: var(--brand); text-decoration: none; }

  .order-header {
    display: flex; align-items: flex-start; justify-content: space-between;
    margin-bottom: 20px; gap: 12px; flex-wrap: wrap;
  }
  .order-title { font-size: 20px; font-weight: 800; color: var(--text-1); }
  .order-subtitle { font-size: 13px; color: var(--text-2); margin-top: 4px; }

  /* Status timeline */
  .status-steps { display: flex; align-items: center; gap: 0; margin: 4px 0; overflow-x: auto; padding-bottom: 4px; }
  .step {
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    flex: 1; min-width: 70px; position: relative;
  }
  .step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 14px; left: 50%;
    width: 100%; height: 2px;
    background: var(--border);
    z-index: 0;
  }
  .step.done:not(:last-child)::after { background: var(--green); }
  .step.active:not(:last-child)::after { background: var(--border); }

  .step-circle {
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700;
    border: 2px solid var(--border);
    background: var(--surface);
    color: var(--text-3);
    position: relative; z-index: 1;
    flex-shrink: 0;
  }
  .step.done .step-circle { background: var(--green); border-color: var(--green); color: #fff; }
  .step.active .step-circle { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 0 0 4px var(--brand-light); }
  .step.cancelled .step-circle { background: var(--red-light); border-color: var(--red); color: var(--red); }
  .step-label { font-size: 10px; font-weight: 600; color: var(--text-3); text-align: center; line-height: 1.2; white-space: nowrap; }
  .step.done .step-label { color: var(--green); }
  .step.active .step-label { color: var(--brand); }

  /* Item list */
  .item-row { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--border); }
  .item-row:last-child { border-bottom: none; }
  .item-icon {
    width: 40px; height: 40px; border-radius: var(--radius-sm);
    background: var(--brand-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
  }
  .item-name { font-size: 14px; font-weight: 600; }
  .item-note { font-size: 12px; color: var(--text-3); margin-top: 2px; }
  .item-qty { font-size: 12px; color: var(--text-2); background: var(--surface-3); padding: 2px 8px; border-radius: 20px; font-weight: 600; }
  .item-price { font-size: 14px; font-weight: 700; color: var(--text-1); margin-left: auto; white-space: nowrap; }

  /* Summary */
  .summary-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 14px; border-bottom: 1px solid var(--border); }
  .summary-row:last-child { border-bottom: none; }
  .summary-row.total { font-size: 16px; font-weight: 800; color: var(--brand); padding-top: 12px; margin-top: 4px; }

  /* Status update buttons */
  .status-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
  .status-update-btn {
    display: flex; align-items: center; justify-content: center; gap: 6px;
    padding: 10px; border-radius: var(--radius-sm);
    font-size: 13px; font-weight: 600;
    font-family: 'Inter', sans-serif;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-2);
    cursor: pointer; transition: all .15s;
  }
  .status-update-btn:hover:not(:disabled) { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }
  .status-update-btn.active { background: var(--brand); color: #fff; border-color: var(--brand); }
  .status-update-btn:disabled { opacity: .4; cursor: not-allowed; }
  .status-update-btn.danger { border-color: #FECACA; color: var(--red); }
  .status-update-btn.danger:hover:not(:disabled) { background: var(--red); color: #fff; border-color: var(--red); }

  @media (max-width: 900px) {
    .detail-grid { grid-template-columns: 1fr; }
    .info-grid { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 480px) {
    .info-grid { grid-template-columns: 1fr; }
    .status-grid { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')

<a href="{{ route('admin.orders.index') }}" class="back-btn">
  <i class="bi bi-arrow-left"></i> Kembali ke Pesanan
</a>

{{-- Header --}}
<div class="order-header">
  <div>
    <div class="order-title">{{ $order->order_number }}</div>
    <div class="order-subtitle">
      {{ $order->table->name }}
      @if($order->customer_name) · {{ $order->customer_name }} @endif
      · {{ $order->created_at->format('H:i, d M Y') }}
    </div>
  </div>
  <div style="display:flex;gap:8px">
    <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn btn-secondary">
      <i class="bi bi-printer"></i> Cetak Struk
    </a>
  </div>
</div>

{{-- Status timeline --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:20px 24px">
    @php
      $steps = ['pending','confirmed','processing','ready','served','completed'];
      $currentIdx = array_search($order->status, $steps);
      $isCancelled = $order->status === 'cancelled';
    @endphp
    <div style="font-size:12px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.5px;margin-bottom:14px">Status Pesanan</div>
    <div class="status-steps">
      @foreach($steps as $i => $step)
        @php
          if($isCancelled) $state = 'cancelled';
          elseif($i < $currentIdx) $state = 'done';
          elseif($i === $currentIdx) $state = 'active';
          else $state = '';
          $labels = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','processing'=>'Diproses','ready'=>'Siap Saji','served'=>'Disajikan','completed'=>'Selesai'];
        @endphp
        <div class="step {{ $state }}">
          <div class="step-circle">
            @if($state === 'done') <i class="bi bi-check"></i>
            @elseif($state === 'cancelled') <i class="bi bi-x"></i>
            @else {{ $i + 1 }} @endif
          </div>
          <span class="step-label">{{ $labels[$step] }}</span>
        </div>
      @endforeach
    </div>
    @if($isCancelled)
      <div style="margin-top:12px;padding:8px 12px;background:var(--red-light);border-radius:var(--radius-sm);font-size:13px;color:var(--red);font-weight:600">
        <i class="bi bi-x-circle"></i> Pesanan ini dibatalkan
      </div>
    @endif
  </div>
</div>

<div class="detail-grid">

  {{-- Kiri: Info + Items --}}
  <div style="display:flex;flex-direction:column;gap:16px">

    {{-- Info Pesanan --}}
    <div class="card">
      <div class="card-header">
        <span class="card-title">Informasi Pesanan</span>
        <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
      </div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item">
            <label>Meja</label>
            <div class="value" style="display:flex;align-items:center;gap:6px">
              <div style="width:24px;height:24px;background:var(--brand-light);border-radius:5px;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-grid" style="color:var(--brand);font-size:11px"></i>
              </div>
              {{ $order->table->name }}
            </div>
          </div>
          <div class="info-item">
            <label>Pelanggan</label>
            <div class="value">{{ $order->customer_name ?? 'Tanpa nama' }}</div>
          </div>
          <div class="info-item">
            <label>Metode Bayar</label>
            <span class="badge badge-{{ $order->payment_method }}">
              <i class="bi {{ ['cash'=>'bi-cash','ewallet'=>'bi-phone','qris'=>'bi-qr-code'][$order->payment_method] ?? 'bi-credit-card' }}"></i>
              {{ ['cash'=>'Kasir','ewallet'=>'E-Wallet','qris'=>'QRIS'][$order->payment_method] ?? '-' }}
            </span>
          </div>
          <div class="info-item">
            <label>Status Bayar</label>
            <span class="badge badge-{{ $order->payment_status }}">
              @if($order->payment_status === 'paid')
                <i class="bi bi-check-circle-fill"></i> Lunas
              @else
                <i class="bi bi-clock"></i> Belum Bayar
              @endif
            </span>
          </div>
          <div class="info-item">
            <label>Waktu Order</label>
            <div class="value">{{ $order->created_at->format('H:i, d M Y') }}</div>
          </div>
          @if($order->paid_at)
          <div class="info-item">
            <label>Waktu Bayar</label>
            <div class="value">{{ $order->paid_at->format('H:i, d M Y') }}</div>
          </div>
          @endif
          @if($order->notes)
          <div class="info-item" style="grid-column:span 2">
            <label>Catatan</label>
            <div class="value" style="background:var(--surface-3);padding:8px 12px;border-radius:var(--radius-sm);font-size:13px">
              {{ $order->notes }}
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Item Pesanan --}}
    <div class="card">
      <div class="card-header">
        <span class="card-title">Item Pesanan</span>
        <span style="font-size:13px;color:var(--text-3)">{{ $order->items->count() }} item</span>
      </div>
      <div class="card-body" style="padding:4px 20px">
        @foreach($order->items as $item)
        <div class="item-row">
          <div class="item-icon">
            @if($item->menuItem->image)
              <img src="{{ Storage::url($item->menuItem->image) }}" style="width:40px;height:40px;border-radius:var(--radius-sm);object-fit:cover">
            @else
              <i class="bi bi-egg-fried" style="color:var(--brand)"></i>
            @endif
          </div>
          <div style="flex:1;min-width:0">
            <div class="item-name">{{ $item->menuItem->name }}</div>
            @if($item->notes)
              <div class="item-note"><i class="bi bi-chat-text"></i> {{ $item->notes }}</div>
            @endif
          </div>
          <span class="item-qty">×{{ $item->quantity }}</span>
          <div class="item-price">Rp {{ number_format($item->subtotal,0,',','.') }}</div>
        </div>
        @endforeach
      </div>
      <div style="padding:16px 20px;border-top:1px solid var(--border)">
        <div class="summary-row">
          <span style="color:var(--text-2)">Subtotal</span>
          <span>Rp {{ number_format($order->subtotal,0,',','.') }}</span>
        </div>
        @if($order->tax > 0)
        <div class="summary-row">
          <span style="color:var(--text-2)">Pajak / Biaya Layanan</span>
          <span>Rp {{ number_format($order->tax,0,',','.') }}</span>
        </div>
        @endif
        <div class="summary-row total">
          <span>Total</span>
          <span>Rp {{ number_format($order->total,0,',','.') }}</span>
        </div>
      </div>
    </div>

  </div>

  {{-- Kanan: Update status + Aksi --}}
  <div style="display:flex;flex-direction:column;gap:16px">

    {{-- Update Status --}}
    @if($order->status !== 'completed' && $order->status !== 'cancelled')
    <div class="card">
      <div class="card-header"><span class="card-title">Update Status</span></div>
      <div class="card-body">
        <div class="status-grid">
          @foreach(['confirmed'=>['Konfirmasi','bi-check-lg'],'processing'=>['Proses','bi-lightning'],'ready'=>['Siap Saji','bi-bell'],'served'=>['Sajikan','bi-hand-thumbs-up'],'completed'=>['Selesai','bi-check2-all']] as $status => [$label, $icon])
          <button class="status-update-btn {{ $order->status === $status ? 'active' : '' }}"
                  onclick="updateStatus('{{ $status }}')"
                  {{ $order->status === $status ? 'disabled' : '' }}>
            <i class="bi {{ $icon }}"></i> {{ $label }}
          </button>
          @endforeach
          <button class="status-update-btn danger"
                  onclick="if(confirm('Batalkan pesanan ini?')) updateStatus('cancelled')">
            <i class="bi bi-x-lg"></i> Batalkan
          </button>
        </div>
      </div>
    </div>
    @endif

    {{-- Konfirmasi Pembayaran Kasir --}}
    @if($order->payment_status === 'unpaid' && $order->payment_method === 'cash')
    <div class="card" style="border:1.5px solid #FCD34D">
      <div class="card-header" style="background:var(--yellow-light)">
        <span class="card-title" style="color:#92400E">
          <i class="bi bi-exclamation-triangle"></i> Belum Dibayar
        </span>
      </div>
      <div class="card-body">
        <p style="font-size:13px;color:var(--text-2);margin-bottom:12px">
          Customer memilih bayar ke kasir. Klik tombol di bawah setelah menerima pembayaran.
        </p>
        <button class="btn btn-primary" style="width:100%" onclick="confirmPayment()">
          <i class="bi bi-cash-coin"></i> Konfirmasi Pembayaran Kasir
        </button>
      </div>
    </div>
    @endif

    {{-- Info Payment Gateway --}}
    @if($order->payment_method !== 'cash')
    <div class="card">
      <div class="card-header"><span class="card-title">Info Pembayaran Digital</span></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:8px;font-size:13px">
        <div style="display:flex;justify-content:space-between">
          <span style="color:var(--text-3)">Metode</span>
          <span class="badge badge-{{ $order->payment_method }}">{{ ['ewallet'=>'E-Wallet','qris'=>'QRIS'][$order->payment_method] ?? '-' }}</span>
        </div>
        <div style="display:flex;justify-content:space-between">
          <span style="color:var(--text-3)">Status</span>
          <span class="badge badge-{{ $order->payment_status }}">
            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Menunggu' }}
          </span>
        </div>
        @if($order->payment_transaction_id)
        <div style="display:flex;justify-content:space-between">
          <span style="color:var(--text-3)">Transaction ID</span>
          <span style="font-family:monospace;font-size:12px">{{ $order->payment_transaction_id }}</span>
        </div>
        @endif
        @if($order->paid_at)
        <div style="display:flex;justify-content:space-between">
          <span style="color:var(--text-3)">Dibayar</span>
          <span>{{ $order->paid_at->format('H:i d/m/Y') }}</span>
        </div>
        @endif
      </div>
    </div>
    @endif

  </div>
</div>

@endsection

@push('scripts')
<script>
const csrf = document.querySelector('meta[name=csrf-token]').content;
const orderId = {{ $order->id }};

async function updateStatus(status) {
  const res = await fetch(`/admin/orders/${orderId}/status`, {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
    body: JSON.stringify({ status })
  });
  if (res.ok) location.reload();
  else alert('Gagal update status');
}

async function confirmPayment() {
  const res = await fetch(`/admin/orders/${orderId}/confirm-payment`, {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
  });
  if (res.ok) location.reload();
  else alert('Gagal konfirmasi pembayaran');
}
</script>
@endpush