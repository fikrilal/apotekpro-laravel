@extends('layouts.admin')

@section('title', 'Apoteker')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Apoteker</h1>
            <p class="text-muted">Manage pharmacy apoteker</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('apoteker.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Apoteker
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Apoteker Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">All Apoteker</h5>
        </div>
        <div class="card-body">
            @if($apoteker->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>License Number</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($apoteker as $apotekerItem)
                                <tr>
                                    <td>{{ $apotekerItem->id }}</td>
                                    <td>{{ $apotekerItem->name }}</td>
                                    <td>{{ $apotekerItem->email }}</td>
                                    <td>{{ $apotekerItem->phone ?? '-' }}</td>
                                    <td>{{ $apotekerItem->license_number ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($apotekerItem->role) }}</span>
                                    </td>
                                    <td>{{ $apotekerItem->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('apoteker.show', $apotekerItem->id) }}" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('apoteker.edit', $apotekerItem->id) }}" 
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('apoteker.destroy', $apotekerItem->id) }}" 
                                                  method="POST" 
                                                  style="display: inline-block;"
                                                  onsubmit="return confirm('Are you sure you want to delete this apoteker?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $apoteker->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No apoteker found</h5>
                    <p class="text-muted">Start by adding your first apoteker</p>
                    <a href="{{ route('apoteker.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Apoteker
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 