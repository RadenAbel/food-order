@extends('admin.layout')
@section('title', 'Dashboard')

@section('breadcrumb')
  <a href="{{ route('admin.dashboard') }}">Dashboard</a>
@endsection

@push('styles')
<style>
  .kanban { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
  .kanban-col { background: var(--surface-3); border-radius: var(--radius-lg); padding: 14px; }
  .kanban-col-header { display: flex; align-items: center; gap: 8px; padding: 4px 4px 12px; font-size: 13px; font-weight: 700; color: var(--text-1); }
  .status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
  .dot-orange { background: var(--brand); }
  .dot-blue   { background: var(--blue); }
  .dot-green  { background: var(--green); }

  .order-card {
    background: var(--surface);
    border-radius: var(--radius);
    padding: 14px;
    margin-bottom: 10px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    border-left: 3px solid var(--border);
    transition: all .15s;
  }
  .order-card:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }
  .order-card.new-order { border-left-color: var(--brand); animation: pulse-card .5s ease; }
  .order-card.paid-card { border-left-color: var(--green); }
  @keyframes pulse-card { 0%,100%{opacity:1} 50%{opacity:.6} }

  .order-meta { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
  .order-number { font-size: 12px; font-weight: 700; color: var(--text-1); }
  .order-time { font-size: 11px; color: var(--text-3); background: var(--surface-3); padding: 2px 7px; border-radius: 20px; }
  .order-table { font-size: 12px; color: var(--brand); font-weight: 600; margin-bottom: 4px; }
  .order-preview { font-size: 12px; color: var(--text-2); margin-bottom: 8px; }
  .order-footer { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
  .order-total { font-size: 14px; font-weight: 800; color: var(--text-1); }
  .pay-badge { font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; }
  .badge-cash    { background: #FEF3C7; color: #92400E; }
  .badge-ewallet { background: var(--purple-light); color: #4C1D95; }
  .badge-qris    { background: var(--green-light); color: #064E3B; }
  .badge-paid    { background: var(--green-light); color: #065F46; }
  .badge-unpaid  { background: var(--red-light); color: #991B1B; }

  .action-btns { display: flex; gap: 6px; }
  .action-btn {
    flex: 1; padding: 7px 0;
    border-radius: var(--radius-sm);
    font-size: 12px; font-weight: 600;
    font-family: 'Inter', sans-serif;
    border: none; cursor: pointer;
    transition: all .15s;
  }
  .action-btn:hover { opacity: 0.88; transform: translateY(-1px); }
  .btn-confirm { background: var(--brand); color: #fff; }
  .btn-print   { background: var(--surface-3); color: var(--text-2); border: 1px solid var(--border); }
  .btn-next    { background: var(--blue); color: #fff; }
  .btn-done    { background: var(--green); color: #fff; }
  .btn-cash    { background: #FEF3C7; color: #92400E; }

  .empty-col {
    text-align: center;
    color: var(--text-3);
    font-size: 13px;
    padding: 32px 16px;
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px dashed var(--border);
  }

  /* Reverb status */
  .reverb-status {
    position: fixed; bottom: 16px; right: 16px;
    font-size: 11px; padding: 5px 12px;
    border-radius: 20px; font-weight: 600;
    z-index: 100;
    display: flex; align-items: center; gap: 5px;
    box-shadow: var(--shadow);
    border: 1px solid;
  }
  .reverb-status.connected { background: var(--green-light); color: #065F46; border-color: #A7F3D0; }
  .reverb-status.disconnected { background: var(--red-light); color: #991B1B; border-color: #FECACA; }
  .reverb-dot { width: 6px; height: 6px; border-radius: 50%; }
  .reverb-status.connected .reverb-dot { background: var(--green); animation: blink 2s infinite; }
  .reverb-status.disconnected .reverb-dot { background: var(--red); }
  @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

  .board-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
  .board-title { font-size: 16px; font-weight: 700; color: var(--text-1); }

  @media (max-width: 768px) {
    .kanban { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')

{{-- Reverb status --}}
<div x-data="adminApp()" x-init="init()" id="adminApp">

<div class="reverb-status" :class="reverbConnected ? 'connected' : 'disconnected'">
  <span class="reverb-dot"></span>
  <span x-text="reverbConnected ? 'Realtime ON' : 'Realtime OFF'"></span>
</div>

{{-- Catatan: popup notifikasi pesanan baru/pembayaran TIDAK ditaruh di sini lagi.
     Itu sudah ditangani secara global oleh layout.blade.php (lihat #globalNotifWrap
     & initGlobalReverb di layout), supaya tidak tampil dobel di halaman dashboard. --}}

{{-- Stats --}}
<div class="stats-grid">

  <div class="stat-card">
    <div class="stat-icon" style="background:var(--brand-light)">
      <i class="bi bi-bell" style="color:var(--brand);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value" x-text="stats.pending">{{ $stats['pending'] }}</div>
      <div class="stat-label">Menunggu Konfirmasi</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:var(--blue-light)">
      <i class="bi bi-lightning" style="color:var(--blue);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value" x-text="stats.processing">{{ $stats['processing'] }}</div>
      <div class="stat-label">Sedang Diproses</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:var(--green-light)">
      <i class="bi bi-check-circle" style="color:var(--green);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value" x-text="stats.ready">{{ $stats['ready'] }}</div>
      <div class="stat-label">Siap Disajikan</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#FFFBEB">
      <i class="bi bi-cash-stack" style="color:var(--yellow);font-size:20px"></i>
    </div>
    <div>
      <div class="stat-value" style="font-size:15px;font-weight:800">
        Rp <span x-text="formatPrice(stats.today_revenue)">{{ number_format($stats['today_revenue'],0,',','.') }}</span>
      </div>
      <div class="stat-label">Pendapatan Hari Ini</div>
    </div>
  </div>
</div>

{{-- Kanban --}}
<div class="board-header">
  <div class="board-title">Pesanan Masuk</div>
  <button class="btn btn-secondary btn-sm" @click="loadOrders()">
    <i class="bi bi-arrow-clockwise"></i> Refresh
  </button>
</div>

<div class="kanban">

  {{-- Pending --}}
  <div class="kanban-col">
    <div class="kanban-col-header">
      <span class="status-dot dot-orange"></span>
      Menunggu Konfirmasi
      <span class="nav-badge" x-text="ordersBy('pending').length" x-show="ordersBy('pending').length > 0"></span>
    </div>
    <template x-for="order in ordersBy('pending')" :key="order.id">
      <div class="order-card" :class="{'new-order': order.isNew}">
        <div class="order-meta">
          <span class="order-number" x-text="order.order_number"></span>
          <span class="order-time" x-text="order.time"></span>
        </div>
        <div class="order-table" x-text="order.table_name"></div>
        <div class="order-preview" x-text="(order.items_count ?? order.items?.length ?? 0) + ' item · ' + (order.customer_name || 'Tanpa nama')"></div>
        <div class="order-footer">
          <span class="order-total" x-text="'Rp ' + formatPrice(order.total)"></span>
          <span class="pay-badge" :class="'badge-' + order.payment_method" x-text="payLabel(order.payment_method)"></span>
        </div>
        <div class="action-btns">
          <button class="action-btn btn-confirm" @click="updateStatus(order.id, 'confirmed')">Konfirmasi</button>
          <button class="action-btn btn-print" @click="printOrder(order.id)">Struk</button>
        </div>
      </div>
    </template>
    <div class="empty-col" x-show="ordersBy('pending').length === 0">
      <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px"></i>
      Tidak ada pesanan
    </div>
  </div>

  {{-- Diproses --}}
  <div class="kanban-col">
    <div class="kanban-col-header">
      <span class="status-dot dot-blue"></span>
      Diproses
      <span class="nav-badge" style="background:var(--blue)"
            x-text="ordersBy('confirmed').length + ordersBy('processing').length"
            x-show="ordersBy('confirmed').length + ordersBy('processing').length > 0"></span>
    </div>
    <template x-for="order in [...ordersBy('confirmed'), ...ordersBy('processing')]" :key="order.id">
      <div class="order-card" :class="{'paid-card': order.payment_status === 'paid'}">
        <div class="order-meta">
          <span class="order-number" x-text="order.order_number"></span>
          <span class="order-time" x-text="order.time"></span>
        </div>
        <div class="order-table" x-text="order.table_name"></div>
        <div class="order-preview" x-text="(order.items_count ?? order.items?.length ?? 0) + ' item'"></div>
        <div class="order-footer">
          <span class="order-total" x-text="'Rp ' + formatPrice(order.total)"></span>
          <span class="pay-badge"
                :class="order.payment_status === 'paid' ? 'badge-paid' : 'badge-unpaid'"
                x-text="order.payment_status === 'paid' ? 'Lunas' : 'Belum Bayar'"></span>
        </div>
        <div class="action-btns">
          <button class="action-btn btn-next" @click="updateStatus(order.id, 'ready')">Siap Saji</button>
          <button class="action-btn btn-print" @click="printOrder(order.id)">Struk</button>
          <template x-if="order.payment_status === 'unpaid' && order.payment_method === 'cash'">
            <button class="action-btn btn-cash" @click="confirmPayment(order.id)">Lunas</button>
          </template>
        </div>
      </div>
    </template>
    <div class="empty-col" x-show="ordersBy('confirmed').length + ordersBy('processing').length === 0">
      <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px"></i>
      Tidak ada pesanan
    </div>
  </div>

  {{-- Siap Disajikan --}}
  <div class="kanban-col">
    <div class="kanban-col-header">
      <span class="status-dot dot-green"></span>
      Siap Disajikan
      <span class="nav-badge" style="background:var(--green)"
            x-text="ordersBy('ready').length"
            x-show="ordersBy('ready').length > 0"></span>
    </div>
    <template x-for="order in ordersBy('ready')" :key="order.id">
      <div class="order-card">
        <div class="order-meta">
          <span class="order-number" x-text="order.order_number"></span>
          <span class="order-time" x-text="order.time"></span>
        </div>
        <div class="order-table" x-text="order.table_name"></div>
        <div class="order-preview" x-text="(order.items_count ?? order.items?.length ?? 0) + ' item'"></div>
        <div class="action-btns">
          <button class="action-btn btn-done" @click="updateStatus(order.id, 'served')">Sajikan</button>
          <button class="action-btn btn-print" @click="printOrder(order.id)">Struk</button>
        </div>
      </div>
    </template>
    <div class="empty-col" x-show="ordersBy('ready').length === 0">
      <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px"></i>
      Tidak ada pesanan
    </div>
  </div>

</div>
</div>
@endsection

@push('scripts')
<script>
function adminApp() {
  return {
    orders: [],
    reverbConnected: false,
    stats: {
      pending:       {{ $stats['pending'] }},
      processing:    {{ $stats['processing'] }},
      ready:         {{ $stats['ready'] }},
      today_revenue: {{ $stats['today_revenue'] }},
    },

    init() {
      this.loadOrders();
      this.initReverb();
      // Polling 30 detik dijadikan FALLBACK saja — hanya aktif kalau
      // Reverb gagal connect. Sebelumnya polling selalu jalan paralel
      // dengan Reverb real-time, membebani server tanpa perlu kalau
      // koneksi WebSocket sudah berfungsi normal.
      setInterval(() => {
        if (!this.reverbConnected) this.loadOrders();
      }, 30000);
    },
    
    initReverb() {
      // Guard GLOBAL (bukan per-instance Alpine), supaya kalau adminApp()
      // ter-init ulang (misal karena navigasi Livewire/Turbo, atau elemen
      // x-data ke-render ulang), listener tidak didaftarkan dua kali.
      if (window._adminReverbInitialized) {
        this.reverbConnected = true;
        return;
      }
      window._adminReverbInitialized = true;

      try {
        if (!window.Echo) { console.error('Echo tidak tersedia'); return; }

        // leaveChannel dulu untuk jaga-jaga ada sisa subscription lama
        // (misal dari hot-reload dev / kunjungan sebelumnya tanpa full reload)
        window.Echo.leave('admin-orders');

        // private() bukan channel() — harus cocok dengan PrivateChannel
        // di event NewOrderPlaced/PaymentConfirmed/OrderStatusUpdated.
        // Tanpa ini, dashboard tidak akan menerima broadcast apapun
        // karena public channel tidak menerima event yang dikirim
        // lewat PrivateChannel.
        window.Echo.private('admin-orders')
          .listen('.new-order', (data) => {
            // Cegah dobel: kalau order ini sudah ada di list, jangan
            // tambah stat lagi — cukup update datanya saja.
            const alreadyExists = this.orders.some(o => o.id === data.id);

            this.addOrUpdateOrder({
              ...data,
              table_name: data.table,
              time: new Date().toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit'}),
              isNew: true,
            });

            if (alreadyExists) return;

            this.stats.pending++;
            // NOTE: popup notifikasi + suara TIDAK ditampilkan di sini.
            // Itu sudah jadi tanggung jawab layout.blade.php (initGlobalReverb),
            // yang mendengar channel 'admin-orders' yang sama. Kalau ditampilkan
            // juga di sini, notifikasi & suara akan dobel.
          })
          .listen('.payment-confirmed', (data) => {
            const order = this.orders.find(o => o.id === data.id);
            if (order) order.payment_status = 'paid';
            this.stats.today_revenue += parseFloat(data.total);
            // Sama seperti di atas — popup ditangani oleh layout, bukan di sini.
          })
          .listen('.order-status-updated', (data) => {
            const order = this.orders.find(o => o.id === data.id);
            if (order) order.status = data.status;
          })
          .error((error) => {
            console.error('Gagal subscribe private channel admin-orders:', error);
            this.reverbConnected = false;
          });
    
        this.reverbConnected = true;
      } catch(e) {
        console.error('Reverb init error:', e);
        this.reverbConnected = false;
      }
    },

    async loadOrders() {
      try {
        const res = await fetch('/admin/orders/pending', {
          headers: { 'Accept': 'application/json' }
        });
        if (res.ok) {
          const data = await res.json();
          this.orders = data.map(o => ({
            ...o,
            table_name: o.table?.name ?? '-',
            items_count: o.items?.length ?? 0,
            time: new Date(o.created_at).toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit'}),
            isNew: false,
          }));
          this.stats.pending    = this.orders.filter(o => o.status === 'pending').length;
          this.stats.processing = this.orders.filter(o => ['confirmed','processing'].includes(o.status)).length;
          this.stats.ready      = this.orders.filter(o => o.status === 'ready').length;
        }
      } catch(e) { console.error('loadOrders error:', e); }
    },

    addOrUpdateOrder(order) {
      const idx = this.orders.findIndex(o => o.id === order.id);
      if (idx > -1) this.orders.splice(idx, 1, { ...this.orders[idx], ...order });
      else this.orders.unshift(order);
    },

    ordersBy(status) { return this.orders.filter(o => o.status === status); },

    async updateStatus(orderId, status) {
      await fetch(`/admin/orders/${orderId}/status`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ status }),
      });
      await this.loadOrders();
    },

    async confirmPayment(orderId) {
      await fetch(`/admin/orders/${orderId}/confirm-payment`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
      });
      const order = this.orders.find(o => o.id === orderId);
      if (order) { order.payment_status = 'paid'; this.stats.today_revenue += parseFloat(order.total); }
    },

    printOrder(orderId) { window.open(`/admin/orders/${orderId}/print`, '_blank'); },

    payLabel(m) { return { cash: 'Kasir', ewallet: 'E-Wallet', qris: 'QRIS' }[m] ?? m; },
    formatPrice(n) { return Math.round(n).toLocaleString('id-ID'); },
  };
}
</script>
@endpush