<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $sale->Nota }} - ApotekPro</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            line-height: 1.4;
        }
        
        .receipt {
            max-width: 300px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 15px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        
        .info-section {
            margin-bottom: 15px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        
        .items-table {
            width: 100%;
            margin-bottom: 15px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        
        .items-table th,
        .items-table td {
            text-align: left;
            padding: 2px 0;
            font-size: 10px;
        }
        
        .items-table th {
            border-bottom: 1px solid #000;
            font-weight: bold;
        }
        
        .item-name {
            max-width: 120px;
            word-wrap: break-word;
        }
        
        .text-right {
            text-align: right;
        }
        
        .total-section {
            margin-top: 10px;
            border-top: 2px solid #000;
            padding-top: 5px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 14px;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .receipt {
                border: none;
                box-shadow: none;
                max-width: none;
                width: 100%;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <h1>APOTEKPRO</h1>
            <p>Pharmacy Management System</p>
            <p>Jl. Pharmacy No. 123, Kota</p>
            <p>Tel: (021) 123-4567</p>
        </div>

        <!-- Transaction Info -->
        <div class="info-section">
            <div class="info-row">
                <span>Receipt #:</span>
                <span>{{ $sale->Nota }}</span>
            </div>
            <div class="info-row">
                <span>Date:</span>
                <span>{{ \Carbon\Carbon::parse($sale->TglNota)->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span>Customer:</span>
                <span>{{ $sale->customer->NmPelanggan ?? 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span>Served by:</span>
                <span>Pharmacist</span>
            </div>
        </div>

        <!-- Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Item</th>
                    <th style="width: 15%;" class="text-right">Qty</th>
                    <th style="width: 20%;" class="text-right">Price</th>
                    <th style="width: 15%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach($sale->saleDetails as $detail)
                    @php 
                        $subtotal = $detail->Jumlah * $detail->HargaJual;
                        $grandTotal += $subtotal;
                    @endphp
                    <tr>
                        <td class="item-name">
                            {{ $detail->drug->NmObat ?? $detail->KdObat }}
                        </td>
                        <td class="text-right">{{ $detail->Jumlah }}</td>
                        <td class="text-right">{{ number_format($detail->HargaJual, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total -->
        <div class="total-section">
            <div class="total-row">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your purchase!</p>
            <p>Keep this receipt for your records</p>
            <p>{{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <!-- Print Button (hidden when printing) -->
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 14px;">
            Print Receipt
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 14px; margin-left: 10px;">
            Close
        </button>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            // Uncomment the line below if you want auto-print
            // window.print();
        }
    </script>
</body>
</html>
