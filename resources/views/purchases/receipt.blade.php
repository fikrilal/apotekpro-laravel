<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Receipt - {{ $purchase->Nota }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
            .container-fluid { padding: 0; }
        }
        .receipt-header {
            border-bottom: 3px solid #007bff;
            margin-bottom: 30px;
        }
        .receipt-logo {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }
        .receipt-table th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Print Button -->
        <div class="row no-print mb-4">
            <div class="col-12 text-end">
                <button onclick="window.print()" class="btn btn-primary me-2">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
                <a href="{{ route('purchases.show', $purchase->Nota) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Details
                </a>
            </div>
        </div>

        <!-- Receipt Content -->
        <div class="row">
            <div class="col-12">
                <!-- Header -->
                <div class="receipt-header pb-4">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="receipt-logo">ApotekPro</div>
                            <p class="text-muted mb-0">Pharmacy Management System</p>
                            <p class="text-muted small">Jl. Farmasi No. 123, Jakarta</p>
                            <p class="text-muted small">Phone: (021) 123-4567</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <h2 class="mb-2">PURCHASE RECEIPT</h2>
                            <p class="mb-1"><strong>Receipt No:</strong> {{ $purchase->Nota }}</p>
                            <p class="mb-1"><strong>Date:</strong> {{ $purchase->TglNota->format('d F Y') }}</p>
                            <p class="mb-0"><strong>Time:</strong> {{ $purchase->created_at->format('H:i:s') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Supplier Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="mb-3">Purchase Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Order Number:</th>
                                <td>{{ $purchase->Nota }}</td>
                            </tr>
                            <tr>
                                <th>Purchase Date:</th>
                                <td>{{ $purchase->TglNota->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th>Total Items:</th>
                                <td>{{ $purchase->purchaseDetails->count() }} items</td>
                            </tr>
                            <tr>
                                <th>Total Quantity:</th>
                                <td>{{ $purchase->purchaseDetails->sum('Jumlah') }} units</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Supplier Details</h5>
                        <div class="border p-3 rounded">
                            <h6 class="mb-2">{{ $purchase->supplier->NmSupplier }}</h6>
                            <p class="mb-1"><strong>Code:</strong> {{ $purchase->supplier->KdSupplier }}</p>
                            <p class="mb-1"><strong>Address:</strong> {{ $purchase->supplier->Alamat }}</p>
                            <p class="mb-1"><strong>City:</strong> {{ $purchase->supplier->Kota }}</p>
                            <p class="mb-0"><strong>Phone:</strong> {{ $purchase->supplier->Telpon }}</p>
                        </div>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="mb-4">
                    <h5 class="mb-3">Purchased Items</h5>
                    <table class="table table-bordered receipt-table">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">#</th>
                                <th width="15%">Code</th>
                                <th width="30%">Drug Name</th>
                                <th width="10%">Type</th>
                                <th width="10%">Unit</th>
                                <th width="10%" class="text-end">Unit Price</th>
                                <th width="10%" class="text-center">Qty</th>
                                <th width="10%" class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchase->purchaseDetails as $index => $detail)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $detail->drug->KdObat }}</td>
                                    <td>{{ $detail->drug->NmObat }}</td>
                                    <td>{{ $detail->drug->Jenis }}</td>
                                    <td>{{ $detail->drug->Satuan }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->drug->HargaBeli, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $detail->Jumlah }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->Jumlah * $detail->drug->HargaBeli, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="6" class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-center"><strong>{{ $purchase->purchaseDetails->sum('Jumlah') }}</strong></td>
                                <td class="text-end">
                                    <strong>Rp {{ number_format($purchase->purchaseDetails->sum(function($detail) { 
                                        return $detail->Jumlah * $detail->drug->HargaBeli; 
                                    }), 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            @if($purchase->Diskon > 0)
                                <tr>
                                    <td colspan="7" class="text-end"><strong>Discount:</strong></td>
                                    <td class="text-end"><strong>- Rp {{ number_format($purchase->Diskon, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endif
                            <tr class="table-success">
                                <td colspan="7" class="text-end"><strong>TOTAL AMOUNT:</strong></td>
                                <td class="text-end">
                                    <h5 class="mb-0"><strong>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</strong></h5>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Purchase Summary -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="mb-3">Purchase Summary</h6>
                        <div class="border p-3 rounded">
                            <div class="row">
                                <div class="col-6">
                                    <p class="mb-2"><strong>Total Items:</strong></p>
                                    <p class="mb-2"><strong>Total Quantity:</strong></p>
                                    <p class="mb-0"><strong>Purchase Value:</strong></p>
                                </div>
                                <div class="col-6 text-end">
                                    <p class="mb-2">{{ $purchase->purchaseDetails->count() }} items</p>
                                    <p class="mb-2">{{ $purchase->purchaseDetails->sum('Jumlah') }} units</p>
                                    <p class="mb-0 text-success">
                                        <strong>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">Notes</h6>
                        <div class="border p-3 rounded">
                            <p class="text-muted small mb-2">
                                This purchase receipt is generated automatically by ApotekPro system.
                            </p>
                            <p class="text-muted small mb-2">
                                All inventory quantities have been updated according to this purchase.
                            </p>
                            <p class="text-muted small mb-0">
                                For any queries, please contact the pharmacy management.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="row">
                    <div class="col-12">
                        <div class="text-center border-top pt-3">
                            <p class="text-muted small mb-2">
                                Generated on {{ now()->format('d F Y, H:i:s') }} by ApotekPro System
                            </p>
                            <p class="text-muted small mb-0">
                                Thank you for using ApotekPro Pharmacy Management System
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
</body>
</html>
