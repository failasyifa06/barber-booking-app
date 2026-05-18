@extends('layouts.app')

@section('content')
    <div class="hero">
        <div class="muted">Services Management</div>

        <h1>
            Barber <span class="accent">Services</span>
        </h1>

        @if (session('success'))
            <div
                style="background: #22c55e; color: white; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
            + Add New Service
        </a>
    </div>

    @forelse ($services as $service)
        <div class="card">
            <div class="card-body">
                <div class="service-card">
                    @if ($service->image && file_exists(public_path('uploads/services/' . $service->image)))
                        <img src="{{ asset('uploads/services/' . $service->image) }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=1200">
                    @endif
                </div>
                <h3>{{ $service->name }}</h3>
                <p class="muted">{{ $service->description }}</p>
                <div class="price">Rp{{ number_format($service->price) }}</div>

                <div class="actions">
                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning">Edit</a>

                    <button type="button" class="btn btn-danger btn-delete" data-id="{{ $service->id }}"
                        data-name="{{ $service->name }}">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body">
                Belum ada layanan.
            </div>
        </div>
    @endforelse

    <div class="bottom-nav">

        <a href="{{ route('admin.dashboard') }}">
            🏠
            <br>
            Dashboard
        </a>

        <a href="{{ route('admin.bookings.index') }}">
            📋
            <br>
            Booking
        </a>

        <a href="{{ route('admin.services.index') }}" class="nav-active">
            ✂️
            <br>
            Services
        </a>

    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            xhrFields: {
                withCredentials: true
            }
        });

        $(document).ready(function() {
            $('.btn-delete').on('click', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: `Layanan "${name}" akan dihapus permanen!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#334155',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/api/services/destroy/${id}`,
                            type: 'DELETE',
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire(
                                        'Terhapus!',
                                        response.message,
                                        'success'
                                    ).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire(
                                        'Gagal!',
                                        response.message,
                                        'error'
                                    );
                                }
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Terjadi kesalahan sistem.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
