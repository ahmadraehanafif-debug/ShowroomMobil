@extends('layouts.app')

@section('title', 'Pesan Tes Drive')
@section('meta_description', 'Pesan tes drive mobil impian Anda secara gratis')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="section-title">Pesan Tes Drive</h1>

            <div class="card">
                <div class="card-body">
                    @if($car)
                        <div class="alert alert-info">
                            <strong>Mobil:</strong> {{ $car->brand }} {{ $car->model }} {{ $car->year }}
                        </div>
                    @endif

                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="car_id" value="{{ $car?->id ?? '' }}">

                        @if(!$car)
                            <div class="mb-3">
                                <label class="form-label">Pilih Mobil *</label>
                                <select name="car_id" class="form-select @error('car_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Mobil --</option>
                                    @foreach(\App\Models\Car::all() as $c)
                                        <option value="{{ $c->id }}" {{ old('car_id') == $c->id ? 'selected' : '' }}>
                                            {{ $c->brand }} {{ $c->model }} (Rp {{ number_format($c->price, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror" value="{{ old('customer_email') }}" required>
                            @error('customer_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Telepon *</label>
                            <input type="tel" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone') }}" required>
                            @error('customer_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Tes Drive *</label>
                            <input type="date" name="booking_date" class="form-control @error('booking_date') is-invalid @enderror" value="{{ old('booking_date') }}" required>
                            @error('booking_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Waktu Preferensi *</label>
                            <input type="time" name="preferred_time" class="form-control @error('preferred_time') is-invalid @enderror" value="{{ old('preferred_time') }}" required>
                            @error('preferred_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pesan/Catatan</label>
                            <textarea name="message" class="form-control" rows="4">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-check"></i> Pesan Tes Drive
                        </button>
                        <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
