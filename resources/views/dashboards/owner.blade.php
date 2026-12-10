@extends('layouts.app')

@section('title', 'Owner Dashboard')

@section('content')

<h2>Owner Dashboard</h2>

<p>Welcome, {{ auth()->user()->name }}.</p>

<p>This is the owner dashboard.</p>

@endsection