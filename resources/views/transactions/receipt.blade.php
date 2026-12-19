<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Struk {{ $order->invoice_number }} | ZulMarket</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <style>
      body {
        font-family: 'Courier New', Courier, monospace;
        background: #f4f6f9;
        color: #111;
        margin: 0;
        padding: 24px 12px;
      }
      .receipt-wrapper {
        max-width: 340px;
        margin: 0 auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
      }
      .text-center { text-align: center; }
      .text-right { text-align: right; }
      .divider {
        border-top: 1px dashed #999;
        margin: 10px 0;
      }
      .row-line {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 4px;
      }
      .item-block {
        font-size: 13px;
        margin-bottom: 6px;
      }
      .actions {
        max-width: 340px;
        margin: 16px auto 0;
        display: flex;
        gap: 8px;
        justify-content: center;
      }
      .btn {
        font-family: system-ui, sans-serif;
        padding: 8px 14px;
        border-radius: 6px;
        border: 1px solid #0d6efd;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
      }
      .btn-primary { background: #0d6efd; color: #fff; }
      .btn-secondary { background: #fff; color: #333; border-color: #ccc; }
      @media print {
        body { background: #fff; padding: 0; }
        .receipt-wrapper { box-shadow: none; max-width: 100%; padding: 8px; }
        .actions { display: none; }
      }
    </style>
  </head>
  <body>
    <div class="receipt-wrapper">
      <div class="text-center">
        <div style="font-size: 18px; font-weight: bold;">ZulMarketZzz</div>
        <div style="font-size: 12px;">Point of Sale &amp; Minimarket</div>
        <div style="font-size: 11px; color: #555;">{{ $order->created_at->format('d/m/Y H:i:s') }}</div>
      </div>

      <div class="divider"></div>

      <div class="row-line"><span>Invoice</span><strong>{{ $order->invoice_number }}</strong></div>
      <div class="row-line"><span>Kasir</span><span>{{ $order->user?->name ?? 'Kasir' }}</span></div>
      <div class="row-line"><span>Member</span><span>{{ $order->member?->name ?? 'Umum' }}</span></div>
      <div class="row-line"><span>Status</span><span>{{ strtoupper($order->status) }}</span></div>

      <div class="divider"></div>

      @foreach ($order->items as $item)
        <div class="item-block">
          <div><strong>{{ $item->product_name }}</strong></div>
          <div class="row-line" style="margin-bottom: 0;">
            <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
          </div>
        </div>
      @endforeach

      <div class="divider"></div>

      <div class="row-line"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
      @if ($order->discount_amount > 0)
        <div class="row-line"><span>Diskon ({{ $order->discount_percent }}%)</span><span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
      @endif
      @if ($order->tax_amount > 0)
        <div class="row-line"><span>Pajak ({{ $order->tax_percent }}%)</span><span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span></div>
      @endif
      <div class="row-line" style="font-size: 15px; font-weight: bold; margin-top: 6px;">
        <span>TOTAL</span>
        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
      </div>
      <div class="row-line"><span>{{ $order->payment_method_label }}</span><span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span></div>
      <div class="row-line"><span>Kembalian</span><span>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</span></div>

      <div class="divider"></div>

      <div class="text-center" style="font-size: 12px;">
        Terima kasih telah berbelanja di ZulMarket!
      </div>
    </div>

    <div class="actions">
      <button type="button" class="btn btn-primary" onclick="window.print()">
        <i class="bi bi-printer"></i> Cetak Struk
      </button>
      <a href="{{ route('transactions.show', $order) }}" class="btn btn-secondary">Kembali</a>
    </div>
  </body>
</html>
