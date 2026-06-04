@extends('layouts.app')

@section('title', 'Edit Mobil')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1>Edit Mobil</h1>

            <div class="card mt-4">
                <div class="card-body">
                    <form action="{{ route('admin.cars.update', $car->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Brand *</label>
                                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" value="{{ old('brand', $car->brand) }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model *</label>
                                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror" value="{{ old('model', $car->model) }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun *</label>
                                <input type="number" name="year" class="form-control" value="{{ old('year', $car->year) }}" min="2000" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp) *</label>
                                <input type="number" name="price" class="form-control" value="{{ old('price', $car->price) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipe Mesin *</label>
                                <input type="text" name="engine_type" class="form-control" value="{{ old('engine_type', $car->engine_type) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Transmisi *</label>
                                <select name="transmission" class="form-select" required>
                                    <option value="Manual" {{ old('transmission', $car->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                                    <option value="Automatic" {{ old('transmission', $car->transmission) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bahan Bakar *</label>
                                <input type="text" name="fuel_type" class="form-control" value="{{ old('fuel_type', $car->fuel_type) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Duduk *</label>
                                <input type="number" name="seating" class="form-control" value="{{ old('seating', $car->seating) }}" min="1" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Warna *</label>
                            <input type="text" name="color" class="form-control" value="{{ old('color', $car->color) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $car->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Meta Description (SEO)</label>
                            <textarea name="meta_description" class="form-control" rows="2" maxlength="160">{{ old('meta_description', $car->meta_description) }}</textarea>
                            <small class="form-text text-muted">Max 160 karakter</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Perbarui Mobil</button>
                            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
