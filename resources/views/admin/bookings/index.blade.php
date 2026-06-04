@extends('layouts.app')

@section('title', 'Manajemen Pesanan')

@section('content')
<div class="container my-5">
    <h1>Manajemen Pesanan Tes Drive</h1>

    <div class="table-responsive mt-4">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Customer</th>
                    <th>Email</th>
                    <th>Mobil</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>
                        <td>{{ $booking->customer_name }}</td>
                        <td>{{ $booking->customer_email }}</td>
                        <td>{{ $booking->car->brand }} {{ $booking->car->model }}</td>
                        <td>{{ $booking->booking_date->format('d M Y') }} {{ $booking->preferred_time->format('H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail-{{ $booking->id }}">
                                Detail
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="detail-{{ $booking->id }}">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Pesanan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Nama:</strong> {{ $booking->customer_name }}</p>
                                            <p><strong>Email:</strong> {{ $booking->customer_email }}</p>
                                            <p><strong>Telepon:</strong> {{ $booking->customer_phone }}</p>
                                            <p><strong>Mobil:</strong> {{ $booking->car->brand }} {{ $booking->car->model }} ({{ $booking->car->year }})</p>
                                            <p><strong>Tanggal:</strong> {{ $booking->booking_date->format('d F Y') }}</p>
                                            <p><strong>Waktu:</strong> {{ $booking->preferred_time->format('H:i') }}</p>
                                            @if($booking->message)
                                                <p><strong>Pesan:</strong> {{ $booking->message }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $bookings->links() }}
</div>
@endsection
