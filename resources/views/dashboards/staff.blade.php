@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')

<h2>Staff Dashboard</h2>

<p>Welcome, {{ auth()->user()->name }}.</p>

<p>This is the pharmacy staff dashboard.</p>

@endsection