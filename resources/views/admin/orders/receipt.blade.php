<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk {{ $order->order_number }}</title>
<style>
  @page {
    margin: 0;
    size: 80mm auto;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Courier New', Courier, monospace;
    font-size: 12px;
    color: #000;
    background: #fff;
    padding: 8px;
    width: 80mm;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }

  .center { text-align: center; }
  .bold { font-weight: bold; }
  .large { font-size: 16px; }
  .small { font-size: 10px; }

  .divider-solid { border-top: 1px solid #000; margin: 6px 0; }
  .divider-dashed { border-top: 1px dashed #000; margin: 6px 0; }

  .header { text-align: center; margin-bottom: 8px; }
  .restaurant-name { font-size: 18px; font-weight: bold; margin-bottom: 2px; }
  .restaurant-tagline { font-size: 10px; color: #555; }

  .order-info { margin: 6px 0; }
  .info-row { display: flex; justify-content: space-between; margin-bottom: 2px; }

  .items-table { width: 100%; margin: 6px 0; }
  .item-name { font-weight: bold; }
  .item-detail { font-size: 10px; color: #333; }
  .item-row { margin-bottom: 6px; }
  .item-pricing { display: flex; justify-content: space-between; font-size: 11px; }

  .totals { margin: 4px 0; }
  .total-row { display: flex; justify-content: space-between; margin-bottom: 2px; }
  .grand-total { font-size: 15px; font-weight: bold; }

  .footer { text-align: center; margin-top: 8px; font-size: 10px; color: #555; }
  .thank-you { font-size: 13px; font-weight: bold; margin-bottom: 4px; }

  .payment-info {
    border: 1px dashed #000;
    padding: 6px 8px;
    margin: 6px 0;
    font-size: 11px;
  }

  @media print {
    body { padding: 4px; }
    .no-print { display: none; }
  }
</style>
</head>
<body>

<!-- Print button (hanya di screen) -->
<div class="no-print" style="text-align:center;margin-bottom:12px;padding:8px">
  <button onclick="window.print()"
          style="background:#FF6B35;color:#fff;border:none;padding:10px 24px;border-radius:8px;font-size:14px;cursor:pointer;font-weight:700">
    Cetak Struk
  </button>
  <button onclick="window.close()"
          style="background:#f0f0f0;color:#333;border:none;padding:10px 24px;border-radius:8px;font-size:14px;cursor:pointer;margin-left:8px">
    Tutup
  </button>
</div>

<!-- Struk -->
<div class="header">
  <div class="restaurant-name">FoodOrder</div>
  <div class="restaurant-tagline">Pesan Meja, Bayar Mudah</div>
  <div class="small" style="margin-top:4px">Jl. Pendidikan No. 87, Sangatta Utara</div>
</div>

<div class="divider-solid"></div>

<div class="order-info">
  <div class="info-row">
    <span>No. Order</span>
    <span class="bold">{{ $order->order_number }}</span>
  </div>
  <div class="info-row">
    <span>Meja</span>
    <span class="bold">{{ $order->table->name }}</span>
  </div>
  @if($order->customer_name)
  <div class="info-row">
    <span>Pelanggan</span>
    <span>{{ $order->customer_name }}</span>
  </div>
  @endif
  <div class="info-row">
    <span>Tanggal</span>
    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
  </div>
  <div class="info-row">
    <span>Kasir</span>
    <span>{{ auth()->user()->name ?? 'Sistem' }}</span>
  </div>
</div>

<div class="divider-dashed"></div>

<!-- Items -->
<div class="items-table">
  @foreach($order->items as $item)
  <div class="item-row">
    <div class="item-name">{{ $item->menuItem->name }}</div>
    @if($item->notes)
    <div class="item-detail">* {{ $item->notes }}</div>
    @endif
    <div class="item-pricing">
      <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
      <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
    </div>
  </div>
  @endforeach
</div>

<div class="divider-dashed"></div>

<!-- Totals -->
<div class="totals">
  <div class="total-row">
    <span>Subtotal</span>
    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
  </div>
  <div class="total-row">
    <span>PPN 10%</span>
    <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
  </div>
</div>

<div class="divider-solid"></div>

<div class="total-row grand-total">
  <span>TOTAL</span>
  <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
</div>

<div class="divider-solid"></div>

<!-- Payment info -->
<div class="payment-info">
  <div class="info-row">
    <span>Metode Bayar</span>
    <span class="bold">
    @if($order->payment_method === 'cash')
      Kasir Langsung
    @elseif($order->payment_method === 'ewallet')
      E-Wallet
    @elseif($order->payment_method === 'qris')
      QRIS
    @endif
    </span>
  </div>
  <div class="info-row">
    <span>Status</span>
    <span class="bold">
      {{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM DIBAYAR' }}
    </span>
  </div>
  @if($order->paid_at)
  <div class="info-row">
    <span>Dibayar</span>
    <span>{{ $order->paid_at->format('H:i d/m/Y') }}</span>
  </div>
  @endif
</div>

@if($order->notes)
<div style="font-size:11px;margin:6px 0">
  <span class="bold">Catatan:</span> {{ $order->notes }}
</div>
@endif

<div class="divider-dashed"></div>

<div class="footer">
  <div class="thank-you">Terima kasih!</div>
  <div>Selamat menikmati hidangan Anda</div>
  <div style="margin-top:4px">Struk ini adalah bukti pembayaran sah</div>
  <div style="margin-top:4px">{{ now()->format('d/m/Y H:i:s') }}</div>
</div>

<script>
  // Auto print jika dibuka dari tombol print admin
  if (window.opener || document.referrer.includes('/admin')) {
    window.onload = () => setTimeout(() => window.print(), 300);
  }
</script>
</body>
</html>