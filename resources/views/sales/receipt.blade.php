<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Recibo {{ $sale->invoice_number }}</title>
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 18px; margin: 0; }
        .muted { color: #6b7280; }
        .header { border-bottom: 2px solid #1f2937; padding-bottom: 8px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        .info td { padding: 2px 0; vertical-align: top; }
        .items { margin-top: 14px; }
        .items th { background: #f3f4f6; text-align: left; padding: 6px; font-size: 10px; text-transform: uppercase; }
        .items td { padding: 6px; border-bottom: 1px solid #e5e7eb; }
        .right { text-align: right; }
        .center { text-align: center; }
        .total td { padding-top: 12px; font-size: 14px; font-weight: bold; }
        .footer { margin-top: 28px; text-align: center; color: #6b7280; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <h1>{{ config('app.name') }}</h1>
                    <span class="muted">Recibo de venta</span>
                </td>
                <td class="right">
                    <strong>{{ $sale->invoice_number }}</strong><br>
                    <span class="muted">{{ $sale->created_at->format('d/m/Y H:i') }}</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="info">
        <tr>
            <td class="muted" width="22%">Cliente</td>
            <td>{{ $sale->customer_name ?? 'Consumidor final' }}</td>
            <td class="muted" width="22%">Vendedor</td>
            <td>{{ $sale->user->name }}</td>
        </tr>
        <tr>
            <td class="muted">Método de pago</td>
            <td colspan="3">{{ ucfirst($sale->payment_method) }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Producto</th>
                <th class="center">Cant.</th>
                <th class="right">Precio</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}<br><span class="muted">SKU: {{ $item->product->sku }}</span></td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="right">$ {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="right">$ {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total">
        <tr>
            <td class="right">TOTAL</td>
            <td class="right" width="30%">$ {{ number_format($sale->total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        ¡Gracias por su compra!
    </div>
</body>
</html>