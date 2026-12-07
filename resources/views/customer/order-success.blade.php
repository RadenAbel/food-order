<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan Berhasil</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F7F7F7; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }

  .card { background: #fff; border-radius: 20px; padding: 40px 32px; max-width: 420px; width: 100%; text-align: center; box-shadow: 0 4px 24px rgba(0,0,0,.08); }

  /* Success icon circle */
  .success-icon {
    width: 80px; height: 80px; border-radius: 50%;
    background: linear-gradient(135deg, #FF6B35, #FF8C5A);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 8px 24px rgba(255,107,53,.3);
  }
  .success-icon i { font-size: 40px; color: #fff; }

  .title { font-size: 22px; font-weight: 800; margin-bottom: 8px; color: #111; }
  .subtitle { font-size: 14px; color: #888; margin-bottom: 24px; line-height: 1.5; }

  .order-num {
    background: #FFF0EB; color: #FF6B35;
    padding: 10px 20px; border-radius: 10px;
    font-size: 18px; font-weight: 800;
    display: inline-flex; align-items: center; gap: 8px;
    margin-bottom: 24px;
  }
  .order-num i { font-size: 18px; }

  .items { text-align: left; background: #F7F7F7; border-radius: 12px; padding: 16px; margin-bottom: 20px; }
  .item-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; color: #333; }
  .item-row:last-child { margin-bottom: 0; }
  .total-row { display: flex; justify-content: space-between; font-size: 16px; font-weight: 800; color: #FF6B35; padding-top: 10px; border-top: 1.5px dashed #E5E5E5; margin-top: 10px; }

  /* Payment method badge */
  .pay-method {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: 600;
    padding: 8px 16px; border-radius: 20px;
    margin-bottom: 16px;
  }
  .pay-cash    { background: #FFFBEB; color: #92400E; }
  .pay-ewallet { background: #F5F3FF; color: #6D28D9; }
  .pay-qris    { background: #ECFDF5; color: #065F46; }
  .pay-method i { font-size: 16px; }

  /* Table/name info */
  .meta-row {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 13px; color: #888; margin-bottom: 24px;
  }
  .meta-row i { font-size: 14px; }
  .meta-sep { color: #ccc; }

  .back-btn {
    background: #FF6B35; color: #fff;
    border: none; padding: 14px 32px;
    border-radius: 12px; font-size: 15px; font-weight: 700;
    font-family: inherit; cursor: pointer;
    text-decoration: none; display: inline-flex;
    align-items: center; gap: 8px;
    transition: background .15s;
  }
  .back-btn:hover { background: #E85A24; }
  .back-btn i { font-size: 18px; }
</style>
</head>
<body>
<div class="card">

  {{-- Success icon --}}
  <div class="success-icon">
    <i class="ti ti-check"></i>
  </div>

  <div class="title">Pesanan Berhasil!</div>
  <div class="subtitle">Pesanan Anda sedang diproses.<br>Silakan tunggu.</div>

  {{-- Order number --}}
  <div class="order-num">
    <i class="ti ti-receipt"></i>
    {{ $order->order_number }}
  </div>

  {{-- Item list --}}
  <div class="items">
    @foreach($order->items as $item)
    <div class="item-row">
      <span>{{ $item->menuItem->name ?? 'Menu tidak tersedia' }} &times;{{ $item->quantity }}</span>
      <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
    </div>
    @endforeach
    <div class="total-row">
      <span>Total</span>
      <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
    </div>
  </div>

  {{-- Payment method --}}
  @if($order->payment_method === 'cash')
    <div class="pay-method pay-cash">
      <i class="ti ti-cash"></i> Bayar ke Kasir
    </div>
  @elseif($order->payment_method === 'ewallet')
    <div class="pay-method pay-ewallet">
      <i class="ti ti-device-mobile"></i> Pembayaran E-Wallet
    </div>
  @elseif($order->payment_method === 'qris')
    <div class="pay-method pay-qris">
      <i class="ti ti-qrcode"></i> Pembayaran QRIS
    </div>
  @endif

  {{-- Table & customer name --}}
  <div class="meta-row">
    <i class="ti ti-armchair"></i>
    {{ $order->table->name }}
    @if($order->customer_name)
      <span class="meta-sep">·</span>
      <i class="ti ti-user"></i>
      {{ $order->customer_name }}
    @endif
  </div>

  <br>

  <a href="/menu?table={{ $order->table->number }}" class="back-btn">
    <i class="ti ti-arrow-left"></i> Kembali ke Menu
  </a>

</div>
</body>
</html>