
@extends('layouts.app')

@section('title', 'Add Medicine')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Add New Medicine</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('medicines.store') }}" method="POST">
            @include('medicines.form')
        </form>
    </div>
</div>
@endsection
