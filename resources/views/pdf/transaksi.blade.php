<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: white;
        padding: 20px;
    }

    .container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }

    .title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 20px;
        letter-spacing: 2px;
    }

    .divider {
        border-top: 2px solid #333;
        margin-bottom: 20px;
    }

    .customer-info {
        margin-bottom: 20px;
        font-size: 13px;
    }

    .customer-info p {
        margin-bottom: 8px;
        line-height: 1.4;
    }

    .customer-info strong {
        display: inline-block;
        width: 140px;
        font-weight: bold;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    .items-table th {
        padding: 12px 8px;
        text-align: left;
        font-weight: bold;
        font-size: 13px;
        border-top: 2px solid #333;
        border-bottom: 1px solid #333;
    }

    .items-table td {
        padding: 12px 8px;
        font-size: 13px;
    }

    .text-right {
        text-align: right;
    }

    .items-table tbody tr {
        border-bottom: 1px solid #ddd;
    }

    .items-table tbody tr:last-child {
        border-bottom: 2px solid #333;
    }

    .thank-you {
        margin-top: 20px;
        margin-bottom: 15px;
        font-size: 12px;
        color: #999;
    }

    .payment-status {
        padding: 12px 15px;
        font-size: 13px;
        font-weight: bold;
        display: inline-block;
        border-radius: 3px;
    }

    .payment-status.unpaid {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .payment-status.paid {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    @media print {
        body {
            background-color: white;
            padding: 0;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <!-- Title -->
        <div class="title">INVOICE</div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Customer Info -->
        <div class="customer-info">
            <p><strong>ID:</strong> <span>{{ $record->id }}</span></p>
            <p><strong>Name:</strong> <span>{{ $record->name }}</span></p>
            <p><strong>Alamat:</strong> <span>{{ $record->address }}, {{ $record->city }}
                    {{ $record->post_code }}</span></p>
            <p><strong>Transaksi ID:</strong> <span>{{ $record->booking_trx_id }}</span></p>
            <p><strong>Shoe:</strong> <span>{{ $record->produk->nama_produk ?? 'N/A' }}</span></p>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Jumlah</th>
                    <th>Size</th>
                    <th class="text-right">Subtotal</th>
                    <th class="text-right">Grand Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $record->quantity }}</td>
                    <td>{{ $record->produk_size }}</td>
                    <td class="text-right">Rp {{ number_format($record->sub_total_amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($record->grand_total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Thank You Message -->
        <div class="thank-you">Thank you for your purchase</div>

        <!-- Payment Status -->
        <div class="payment-status {{ $record->is_paid ? 'paid' : 'unpaid' }}">
            @if($record->is_paid)
            ✓ PAID
            @else
            ⚠ UNPAID
            @endif
        </div>
    </div>
</body>

</html>