@extends('layouts.app')

@section('title', 'Delivery Dashboard')

@section('content')

<h2>Delivery Dashboard</h2>

<p>Welcome, {{ auth()->user()->name }}.</p>

<p>This is the delivery staff dashboard.</p>

@endsection