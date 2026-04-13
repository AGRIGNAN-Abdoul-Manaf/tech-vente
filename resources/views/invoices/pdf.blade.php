<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture {{ $sale->invoice_number }}</title>

    <style>
        body { font-family: DejaVu Sans; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #2563eb; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f3f4f6; }

        .totals { margin-top: 20px; float: right; width: 40%; }
        .totals td { padding: 5px; }
        .bold { font-weight: bold; }

        .footer { margin-top: 50px; text-align: center; font-size: 12px; }
    </style>
</head>

<body>

<div class="header">
    <h1>TECHVENTE</h1>
    <p>Merci pour votre confiance 🙏</p>
</div>

<p><strong>Facture :</strong> {{ $sale->invoice_number }}</p>
<p><strong>Date :</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
<p><strong>Vendeur :</strong> {{ $sale->user->name }}</p>

<hr>

<h3>Client</h3>
<p>
    {{ $sale->client->name }} <br>
    {{ $sale->client->phone }} <br>
    {{ $sale->client->email }}
</p>

<table>
    <thead>
        <tr>
            <th>Produit</th>
            <th>Qté</th>
            <th>Prix</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sale->items as $item)
        <tr>
            <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->unit_price, 0, ',', ' ') }} €</td>
            <td>{{ number_format($item->subtotal, 0, ',', ' ') }} €</td>
        </tr>
        @endforeach
    </tbody>
</table>

<table class="totals">
    <tr>
        <td>Total HT</td>
        <td>{{ number_format($sale->amount, 0, ',', ' ') }} €</td>
    </tr>

    @if($sale->discount > 0)
    <tr>
        <td>Remise</td>
        <td>- {{ number_format($sale->discount, 0, ',', ' ') }} €</td>
    </tr>
    @endif

    <tr>
        <td>TVA</td>
        <td>{{ number_format(($sale->amount - $sale->discount) * ($sale->tax_rate / 100), 0, ',', ' ') }} €</td>
    </tr>

    <tr>
        <td class="bold">TOTAL TTC</td>
        <td class="bold" style="color:#2563eb;">
            {{ number_format($sale->total_amount, 0, ',', ' ') }} €
        </td>
    </tr>
</table>

<div class="footer">
    TechVente © {{ date('Y') }}
</div>

</body>
</html>