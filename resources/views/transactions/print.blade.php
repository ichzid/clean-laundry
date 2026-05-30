<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->invoice_number }}</title>
    <style>
        @page { margin: 15px; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 10px; 
            color: #333;
            line-height: 1.4;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .border-bottom { border-bottom: 1px dashed #ccc; padding-bottom: 5px; margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .w-full { width: 100%; }
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; }
        
        .header h2 { margin: 0; font-size: 14px; }
        .header p { margin: 2px 0; }
        
        .info-table td { padding: 1px 0; }
        .item-table th { border-bottom: 1px solid #ddd; padding-bottom: 3px; text-align: left;}
        .item-table td { padding: 3px 0; }
    </style>
</head>
<body>
    <div class="header text-center border-bottom">
        <h2>CLEAN LAUNDRY</h2>
        <p>Jl. Contoh Alamat No. 123, Kota</p>
        <p>Telp: 0812-3456-7890</p>
    </div>

    <div class="border-bottom mb-2">
        <table class="w-full info-table">
            <tr>
                <td width="30%">No. Inv</td>
                <td>: {{ $transaction->invoice_number }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>: {{ $transaction->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>: <b>{{ $transaction->customer->name ?? '-' }}</b></td>
            </tr>
            <tr>
                <td>Estimasi Selesai</td>
                <td>: {{ \Carbon\Carbon::parse($transaction->estimated_completion_date)->format('d M Y') }}</td>
            </tr>
        </table>
    </div>

    <div class="border-bottom mb-2">
        <table class="item-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td>
                        {{ $detail->service->name ?? '-' }} <br>
                        <small>{{ floatval($detail->quantity) }} x {{ number_format($detail->price, 0, ',', '.') }}</small>
                    </td>
                    <td class="text-right">
                        {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-bottom mb-2">
        <table class="w-full font-bold">
            <tr>
                <td>TOTAL</td>
                <td class="text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>STATUS BAYAR</td>
                <td class="text-right">{{ strtoupper(str_replace('_', ' ', $transaction->payment_status)) }}</td>
            </tr>
        </table>
    </div>

    <div class="text-center" style="margin-top: 15px;">
        <p>Terima Kasih</p>
        <p style="font-size: 8px;">Cucian yang tidak diambil lebih dari 1 bulan bukan tanggung jawab kami.</p>
    </div>
</body>
</html>