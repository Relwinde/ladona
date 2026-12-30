@php
    use App\Support\Phone;

    // Courier dials Burkina numbers locally ("70 00 00 00"); foreign numbers stay international.
    $formatPhone = function (?string $phone): string {
        if (blank($phone)) {
            return '';
        }
        $local = Phone::toBurkinaLocal($phone);

        return preg_match('/^\d{8}$/', $local) ? trim(chunk_split($local, 2, ' ')) : $phone;
    };
    $logo = config('shop.logo');
@endphp
<html>
<head>
    <style>
        body { font-family: dejavusanscondensed; font-size: 8pt; color: #000; }
        .center { text-align: center; }
        .muted { font-size: 7pt; }
        .title { font-size: 10pt; font-weight: bold; letter-spacing: 1px; }
        .reference { font-size: 13pt; font-weight: bold; }
        .section { font-size: 8pt; font-weight: bold; text-transform: uppercase; border-bottom: 0.3mm solid #000; padding-bottom: 0.5mm; margin-top: 3mm; margin-bottom: 1mm; }
        .big { font-size: 10pt; font-weight: bold; }
        .paid { border: 0.4mm solid #000; padding: 1mm 3mm; font-weight: bold; font-size: 9pt; }
        hr { height: 0; border: 0; border-top: 0.3mm dashed #000; margin: 2.5mm 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 0.6mm 0; vertical-align: top; font-size: 8pt; }
        th { text-align: left; border-bottom: 0.2mm solid #000; }
        .qty { text-align: right; width: 12mm; white-space: nowrap; }
        .label { width: 17mm; }
        .total td { border-top: 0.2mm solid #000; font-weight: bold; }
        .sign td { padding-top: 4mm; }
    </style>
</head>
<body>
    <div class="center">
        @if (is_file($logo))
            <img src="{{ $logo }}" style="height: 12mm;" /><br />
        @else
            <div class="big">{{ config('shop.name') }}</div>
        @endif
        <span class="muted">{{ config('shop.phone') }}</span>
    </div>

    <hr />

    <div class="center">
        <div class="title">BORDEREAU DE LIVRAISON</div>
        <div class="reference">{{ $order->reference }}</div>
        <barcode code="{{ $order->reference }}" type="C128B" size="0.7" height="0.8" />
        <div class="muted" style="margin-top: 1mm;">Commande du {{ $order->created_at->format('d/m/Y à H:i') }}</div>
        @if ($order->isPaid())
            <div style="margin-top: 1.5mm;"><span class="paid">PAYÉE — RIEN À ENCAISSER</span></div>
        @endif
    </div>

    <div class="section">Destinataire</div>
    <table>
        <tr>
            <td class="label">Nom</td>
            <td class="big">{{ $order->customer_name }}</td>
        </tr>
        <tr>
            <td class="label">WhatsApp</td>
            <td class="big">{{ $formatPhone($order->customer_whatsapp) }}</td>
        </tr>
        @if (filled($order->customer_phone))
            <tr>
                <td class="label">Téléphone</td>
                <td class="big">{{ $formatPhone($order->customer_phone) }}</td>
            </tr>
        @endif
        <tr>
            <td class="label">Zone</td>
            <td class="big">{{ $order->delivery_address }}</td>
        </tr>
    </table>

    @if (filled($order->notes))
        <div class="section">Notes</div>
        <div>{!! nl2br(e($order->notes)) !!}</div>
    @endif

    <div class="section">Articles</div>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th class="qty">Qté</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="qty">{{ $item->quantity }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td>Total articles</td>
                <td class="qty">{{ $itemsCount }}</td>
            </tr>
        </tbody>
    </table>

    <hr />

    <table class="sign">
        <tr><td>Reçu par : ..........................................................</td></tr>
        <tr><td>Date : ....................................................................</td></tr>
        <tr><td>Signature :</td></tr>
        <tr><td style="height: 12mm;"></td></tr>
    </table>

    <div class="center muted">Merci pour votre confiance — {{ config('shop.name') }}</div>
</body>
</html>
