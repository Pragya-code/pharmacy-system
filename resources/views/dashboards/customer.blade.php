@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')

<h2>Customer Dashboard</h2>

<p>Welcome, {{ auth()->user()->name }}.</p>

<p>This is the customer dashboard.</p>

@endsection