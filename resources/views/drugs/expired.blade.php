@extends('layouts.admin')

@section('title', 'Expired Drugs - ApotekPro')
@section('page-title', 'Expired Drugs')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('drugs.index') }}">Drugs</a></li>
    <li class="breadcrumb-item active">Expired</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-danger-soft me-3">
                                    <i class="fas fa-exclamation-triangle text-danger fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1">Expired Drugs</h1>
                                    <p class="mb-0 text-muted">
                                        Monitor and manage expired medications in your inventory
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="btn-group" role="group">
                                <a href="{{ route('drugs.index') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-1"></i> All Drugs
                                </a>
                                <a href="{{ route('drugs.low-stock') }}" class="btn btn-outline-warning">
                                    <i class="fas fa-exclamation-circle me-1"></i> Low Stock
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Expired Drugs List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-calendar-times text-danger me-2"></i>Expired Medications
                        </h5>
                        @if($drugs->count() > 0)
                            <span class="badge bg-danger fs-6 px-3 py-2">
                                {{ $drugs->total() }} expired items
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="card-body">
                    @if($drugs->count() > 0)
                        <div class="alert alert-danger border-0 mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle fa-lg me-3"></i>
                                <div>
                                    <h6 class="mb-1">Critical Alert!</h6>
                                    <p class="mb-0">
                                        <strong>{{ $drugs->total() }} drugs</strong> have expired and must be removed from inventory immediately for safety compliance.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px">#</th>
                                        <th>Drug Information</th>
                                        <th>Supplier</th>
                                        <th>Expiry Date</th>
                                        <th>Days Expired</th>
                                        <th>Stock</th>
                                        <th>Price</th>
                                        <th style="width: 120px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($drugs as $index => $drug)
                                        <tr class="expired-row">
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $drugs->firstItem() + $index }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="drug-icon bg-danger-soft rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas fa-pills text-danger"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1">{{ $drug->NmObat }}</h6>
                                                        <div class="d-flex align-items-center">
                                                            <span class="badge bg-secondary me-2">{{ $drug->Jenis }}</span>
                                                            @if($drug->status === 'inactive')
                                                                <span class="badge bg-warning">Inactive</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($drug->supplier)
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-truck text-muted me-2"></i>
                                                        <span>{{ $drug->supplier->NmSupplier }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted">
                                                        <i class="fas fa-question-circle me-1"></i>No Supplier
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    <div class="badge bg-danger fs-6 px-3 py-2">
                                                        {{ \Carbon\Carbon::parse($drug->TanggalKadaluarsa)->format('d M Y') }}
                                                    </div>
                                                    <div class="text-muted small mt-1">
                                                        {{ \Carbon\Carbon::parse($drug->TanggalKadaluarsa)->format('l') }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $daysExpired = \Carbon\Carbon::parse($drug->TanggalKadaluarsa)->diffInDays(now());
                                                @endphp
                                                <div class="text-center">
                                                    <span class="badge bg-dark fs-6 px-3 py-2">{{ $daysExpired }}</span>
                                                    <div class="text-muted small mt-1">days ago</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    <span class="badge {{ $drug->Stok > 0 ? 'bg-warning' : 'bg-success' }} fs-6 px-3 py-2">
                                                        {{ $drug->Stok }}
                                                    </span>
                                                    <div class="text-muted small mt-1">{{ $drug->Satuan }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    <div class="fw-semibold">Rp {{ number_format($drug->HargaJual, 0, ',', '.') }}</div>
                                                    <div class="text-muted small">per {{ $drug->Satuan }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('drugs.show', $drug->KdObat) }}" 
                                                       class="btn btn-outline-info" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('drugs.edit', $drug->KdObat) }}" 
                                                       class="btn btn-outline-warning" title="Edit Drug">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="confirmDelete('{{ $drug->KdObat }}', '{{ $drug->NmObat }}')"
                                                            title="Remove Drug">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $drugs->firstItem() }} to {{ $drugs->lastItem() }} of {{ $drugs->total() }} expired drugs
                            </div>
                            <div>
                                {{ $drugs->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="icon-circle bg-success-soft mx-auto mb-4" style="width: 100px; height: 100px;">
                                <i class="fas fa-check-circle text-success fa-3x"></i>
                            </div>
                            <h4 class="text-success mb-3">Excellent News!</h4>
                            <p class="text-muted mb-4">No expired drugs found in your inventory.<br>Your medication stock is safe and compliant.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('drugs.index') }}" class="btn btn-primary">
                                    <i class="fas fa-pills me-1"></i> View All Drugs
                                </a>
                                <a href="{{ route('drugs.low-stock') }}" class="btn btn-outline-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Check Low Stock
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>Remove Expired Drug
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning border-0">
                    <i class="fas fa-info-circle me-2"></i>
                    You are about to remove an expired drug from the system.
                </div>
                <p><strong>Drug Name:</strong> <span id="drugName" class="text-primary"></span></p>
                <p class="text-danger small">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    This action cannot be undone. Please ensure the physical stock has been properly disposed of according to regulations.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Remove Drug
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Expired Drugs Specific Styling */
.expired-row {
    transition: all 0.2s ease;
}

.expired-row:hover {
    background-color: rgba(220, 53, 69, 0.05);
    transform: translateX(2px);
}

.drug-icon {
    transition: all 0.3s ease;
}

.expired-row:hover .drug-icon {
    transform: scale(1.1);
}

/* Icon Circle */
.icon-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Danger Soft Background */
.bg-danger-soft {
    background-color: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.2);
}

/* Success Soft Background */
.bg-success-soft {
    background-color: rgba(25, 135, 84, 0.1);
    border: 1px solid rgba(25, 135, 84, 0.2);
}

/* Table Enhancements */
.table th {
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
}

/* Badge Enhancements */
.badge {
    font-weight: 500;
}

.badge.fs-6 {
    font-size: 0.875rem;
}

/* Button Group Enhancements */
.btn-group-sm .btn {
    border-radius: 6px;
    margin: 0 1px;
}
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(drugCode, drugName) {
    document.getElementById('drugName').textContent = drugName;
    document.getElementById('deleteForm').action = `/drugs/${drugCode}`;
    
    // Use Bootstrap 5 Modal
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>
@endpush
