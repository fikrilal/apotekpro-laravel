@extends('layouts.admin')

@section('title', 'Apoteker Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">Apoteker Details</h1>
            <p class="text-muted">View apoteker information</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('apoteker.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Apoteker List
            </a>
        </div>
    </div>

    <!-- Apoteker Details Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Apoteker Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="150"><strong>ID:</strong></td>
                            <td>{{ $apoteker->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Name:</strong></td>
                            <td>{{ $apoteker->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $apoteker->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Role:</strong></td>
                            <td><span class="badge bg-info">{{ ucfirst($apoteker->role) }}</span></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="150"><strong>Phone:</strong></td>
                            <td>{{ $apoteker->phone ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <td><strong>License Number:</strong></td>
                            <td>{{ $apoteker->license_number ?? 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Created:</strong></td>
                            <td>{{ $apoteker->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Updated:</strong></td>
                            <td>{{ $apoteker->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($apoteker->address)
            <div class="row mt-3">
                <div class="col-12">
                    <h6><strong>Address:</strong></h6>
                    <p class="text-muted">{{ $apoteker->address }}</p>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-12">
                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('apoteker.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <a href="{{ route('apoteker.edit', $apoteker->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Apoteker
                        </a>
                        <form action="{{ route('apoteker.destroy', $apoteker->id) }}" 
                              method="POST" 
                              style="display: inline-block;"
                              onsubmit="return confirm('Are you sure you want to delete this apoteker?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Apoteker
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 