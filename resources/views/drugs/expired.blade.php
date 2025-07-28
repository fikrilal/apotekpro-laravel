@extends('layouts.admin')

@section('title', 'Expired Drugs')

@section('content-header')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Expired Drugs</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('drugs.index') }}">Drugs</a></li>
                    <li class="breadcrumb-item active">Expired</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle text-danger mr-2"></i>
                        Expired Drugs List
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('drugs.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to All Drugs
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if($drugs->count() > 0)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Warning!</strong> The following drugs have expired and should be removed from inventory.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Drug Name</th>
                                        <th>Generic Name</th>
                                        <th>Manufacturer</th>
                                        <th>Supplier</th>
                                        <th>Expiry Date</th>
                                        <th>Days Expired</th>
                                        <th>Current Stock</th>
                                        <th>Price</th>
                                        <th style="width: 120px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($drugs as $index => $drug)
                                        <tr>
                                            <td>{{ $drugs->firstItem() + $index }}</td>
                                            <td>
                                                <strong>{{ $drug->NamaObat }}</strong>
                                                @if($drug->status === 'inactive')
                                                    <span class="badge badge-secondary ml-1">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ $drug->NamaGenerik ?? 'N/A' }}</td>
                                            <td>{{ $drug->Manufaktur ?? 'N/A' }}</td>
                                            <td>
                                                @if($drug->supplier)
                                                    <span class="badge badge-info">{{ $drug->supplier->NamaSupplier }}</span>
                                                @else
                                                    <span class="text-muted">No Supplier</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-danger">
                                                    {{ \Carbon\Carbon::parse($drug->TanggalKadaluarsa)->format('d M Y') }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $daysExpired = \Carbon\Carbon::parse($drug->TanggalKadaluarsa)->diffInDays(now());
                                                @endphp
                                                <span class="badge badge-dark">{{ $daysExpired }} days</span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $drug->Stok > 0 ? 'badge-warning' : 'badge-success' }}">
                                                    {{ $drug->Stok }} {{ $drug->SatuanStok }}
                                                </span>
                                            </td>
                                            <td>Rp {{ number_format($drug->Harga, 0, ',', '.') }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('drugs.show', $drug->DrugID) }}" 
                                                       class="btn btn-info btn-sm" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('drugs.edit', $drug->DrugID) }}" 
                                                       class="btn btn-warning btn-sm" title="Edit Drug">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm" 
                                                            onclick="confirmDelete({{ $drug->DrugID }}, '{{ $drug->NamaObat }}')"
                                                            title="Delete Drug">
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
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <p class="text-sm text-muted">
                                    Showing {{ $drugs->firstItem() }} to {{ $drugs->lastItem() }} of {{ $drugs->total() }} expired drugs
                                </p>
                            </div>
                            <div>
                                {{ $drugs->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                            <h4 class="mt-3 text-success">Great News!</h4>
                            <p class="text-muted">No expired drugs found in your inventory.</p>
                            <a href="{{ route('drugs.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Back to Inventory
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this expired drug?</p>
                <p><strong>Drug:</strong> <span id="drugName"></span></p>
                <p class="text-danger"><small><i class="fas fa-exclamation-triangle"></i> This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Drug</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(drugId, drugName) {
    document.getElementById('drugName').textContent = drugName;
    document.getElementById('deleteForm').action = `/drugs/${drugId}`;
    $('#deleteModal').modal('show');
}
</script>
@endpush
