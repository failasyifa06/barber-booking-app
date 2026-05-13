@extends('layouts.app')

@section('content')

<div class="hero">
    <div class="muted">Services Management</div>

    <h1>
        Barber <span class="accent">Services</span>
    </h1>

    <a href="{{ route('services.create') }}" class="btn btn-primary">
        + Add New Service
    </a>
</div>

@forelse ($services as $service)
    <div class="card">
        <div class="card-body">
            <h3>{{ $service->name }}</h3>
            <p class="muted">{{ $service->description }}</p>
            <div class="price">Rp{{ number_format($service->price) }}</div>
        </div>
    </div>
@empty
    <div class="card">
        <div class="card-body">
            Belum ada layanan.
        </div>
    </div>
@endforelse

@endsection