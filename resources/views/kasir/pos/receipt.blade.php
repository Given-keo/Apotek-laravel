<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota - {{ $sale->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            padding: 10px;
            max-width: 58mm;
            margin: 0 auto;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .bold {
            font-weight: bold;
        }
        
        .divider {
            border-bottom: 1px dashed #000;
            margin: 8px 0;
        }
        
        .divider.double {
            border-bottom: 2px solid #000;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }
        
        table td {
            padding: 4px 0;
            vertical-align: top;
        }
        
        .item-name {
            width: 55%;
        }
        
        .item-qty {
            width: 15%;
            text-align: center;
        }
        
        .item-price {
            width: 15%;
            text-align: right;
        }
        
        .item-subtotal {
            width: 15%;
            text-align: right;
        }
        
        .header {
            margin-bottom: 10px;
        }
        
        .store-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .store-info {
            font-size: 11px;
            margin-bottom: 2px;
        }
        
        .invoice-info {
            margin: 8px 0;
        }
        
        .invoice-info td {
            padding: 2px 0;
        }
        
        .label {
            width: 45%;
        }
        
        .value {
            width: 55%;
            text-align: right;
        }
        
        .summary {
            margin-top: 8px;
        }
        
        .total-row {
            font-size: 14px;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 11px;
        }
        
        .thank-you {
            margin-top: 10px;
            font-size: 13px;
            font-weight: bold;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <div class="text-center store-name">{{ env('APP_NAME') }}</div>
        <div class="text-center store-info">Jl. Contoh No. 123, Kota</div>
        <div class="text-center store-info">Telp: 0812-3456-7890</div>
    </div>
    
    <div class="divider double"></div>
    
    <table class="invoice-info">
        <tr>
            <td class="label">No. Invoice</td>
            <td class="value bold">{{ $sale->invoice_number }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td class="value">{{ $sale->transaction_date->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Waktu</td>
            <td class="value">{{ $sale->transaction_time }}</td>
        </tr>
        <tr>
            <td class="label">Kasir</td>
            <td class="value">{{ $sale->user->name }}</td>
        </tr>
        <tr>
            <td class="label">Customer</td>
            <td class="value">{{ $sale->customer->nama_customer }}</td>
        </tr>
    </table>
    
    <div class="divider"></div>
    
    <table>
        <thead>
            <tr>
                <th class="item-name">Item</th>
                <th class="item-qty">Qty</th>
                <th class="item-price">Harga</th>
                <th class="item-subtotal">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->saleDetails as $detail)
            <tr>
                <td class="item-name">
                    {{ $detail->product_name }}
                    @if($detail->expiry_date)
                    <br><small style="font-size: 9px;">EXP: {{ $detail->expiry_date->format('d/m/Y') }}</small>
                    @endif
                </td>
                <td class="item-qty">{{ $detail->quantity }}</td>
                <td class="item-price">{{ number_format($detail->price, 0, ',', '.') }}</td>
                <td class="item-subtotal">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider"></div>
    
    <table class="summary">
        <tr>
            <td class="label">Subtotal</td>
            <td class="value">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($sale->discount > 0)
        <tr>
            <td class="label">Diskon</td>
            <td class="value">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="total-row">
            <td class="label">TOTAL</td>
            <td class="value">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Pembayaran</td>
            <td class="value">{{ strtoupper($sale->payment_method) }}</td>
        </tr>
        <tr>
            <td class="label">Uang Diterima</td>
            <td class="value">Rp {{ number_format($sale->payment, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Kembalian</td>
            <td class="value">Rp {{ number_format($sale->change, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    <div class="divider double"></div>
    
    <div class="thank-you text-center">
        *** TERIMA KASIH ***
    </div>
    <div class="footer text-center">
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
        <p>Simpan nota ini sebagai bukti pembayaran</p>
    </div>
    
    <div class="text-center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; margin: 5px; cursor: pointer;">
            <i class="fas fa-print"></i> Cetak Ulang
        </button>
        <a href="{{ route('kasir.pos.index') }}" style="padding: 10px 20px; margin: 5px; text-decoration: none; background: #007bff; color: white; border-radius: 4px;">
            <i class="fas fa-plus"></i> Transaksi Baru
        </a>
    </div>
</body>
</html>
