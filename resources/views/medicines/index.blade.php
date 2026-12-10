
@extends('layouts.app')

@section('title', 'Medicine Catalogue')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Medicine Catalogue</h2>
        <p class="text-muted mb-0">Manage pharmacy medicine records</p>
    </div>

    <a href="{{ route('medicines.create') }}" class="btn btn-primary">
        + Add Medicine
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="GET" action="{{ route('medicines.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control"
               placeholder="Search by brand or generic name..."
               value="{{ $search }}">
        <button class="btn btn-dark" type="submit">Search</button>
        <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary">
            Clear
        </a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Brand Name</th>
                    <th>Generic Name</th>
                    <th>Strength</th>
                    <th>Form</th>
                    <th>Price</th>
                    <th>Type</th>
                    <th>Shelf</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($medicines as $medicine)
                    <tr>
                        <td>{{ $medicine->brand_name }}</td>
                        <td>{{ $medicine->generic_name }}</td>
                        <td>{{ $medicine->strength }}</td>
                        <td>{{ $medicine->form }}</td>
                        <td>Rs. {{ $medicine->selling_price }}</td>
                        <td>
                            <span class="badge {{ $medicine->prescription_type === 'Rx' ? 'bg-warning text-dark' : 'bg-success' }}">
                                {{ $medicine->prescription_type }}
                            </span>
                        </td>
                        <td>{{ $medicine->shelf_location ?? 'Not assigned' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('medicines.edit', $medicine) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <form action="{{ route('medicines.destroy', $medicine) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this medicine?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No medicines found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $medicines->links() }}
</div>

@endsection
