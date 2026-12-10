
@extends('layouts.app')

@section('title', 'Edit Medicine')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Edit Medicine</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('medicines.update', $medicine) }}" method="POST">
            @method('PUT')
            @include('medicines.form')
        </form>
    </div>
</div>
@endsection
