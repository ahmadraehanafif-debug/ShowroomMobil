@extends('layouts.app')

@section('title', isset($car) ? 'Edit Mobil' : 'Tambah Mobil')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1>{{ isset($car) ? 'Edit Mobil' : 'Tambah Mobil Baru' }}</h1>

            <div class="card mt-4">
                <div class="card-body">
                    <form action="{{ isset($car) ? route('admin.cars.update', $car->id) : route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($car))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Merek *</label>
                                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" value="{{ old('brand', $car->brand ?? '') }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Model *</label>
                                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror" value="{{ old('model', $car->model ?? '') }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun *</label>
                                <input type="number" name="year" class="form-control @error('year') is-invalid @enderror" value="{{ old('year', $car->year ?? '') }}" min="2000" required>
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp) *</label>
                                <input type="text" name="price" class="form-control price-input @error('price') is-invalid @enderror" 
                                       value="{{ old('price', $car->price ?? '') }}" 
                                       placeholder="Contoh: 165000000" 
                                       inputmode="numeric"
                                       required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipe Mesin *</label>
                                <input type="text" name="engine_type" class="form-control @error('engine_type') is-invalid @enderror" value="{{ old('engine_type', $car->engine_type ?? '') }}" required>
                                @error('engine_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Transmisi *</label>
                                <select name="transmission" class="form-select @error('transmission') is-invalid @enderror" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Manual" {{ old('transmission', $car->transmission ?? '') == 'Manual' ? 'selected' : '' }}>Manual</option>
                                    <option value="Automatic" {{ old('transmission', $car->transmission ?? '') == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                                </select>
                                @error('transmission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bahan Bakar *</label>
                                <input type="text" name="fuel_type" class="form-control @error('fuel_type') is-invalid @enderror" value="{{ old('fuel_type', $car->fuel_type ?? '') }}" required>
                                @error('fuel_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Duduk *</label>
                                <input type="number" name="seating" class="form-control @error('seating') is-invalid @enderror" value="{{ old('seating', $car->seating ?? '') }}" min="1" required>
                                @error('seating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Warna *</label>
                            <input type="text" name="color" class="form-control @error('color') is-invalid @enderror" value="{{ old('color', $car->color ?? '') }}" required>
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Mobil Utama</label>
                            <input type="file" name="image_path" class="form-control @error('image_path') is-invalid @enderror" accept="image/*">
                            @if(isset($car) && $car->image_path)
                                <small class="form-text text-muted d-block mt-2">Foto utama saat ini: {{ basename($car->image_path) }}</small>
                            @endif
                            <small class="form-text text-muted">Format: JPG, PNG, GIF, max 2MB</small>
                            @error('image_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Galeri Foto Mobil (maks 20 foto)</label>
                            <input type="file" name="image_paths[]" class="form-control @error('image_paths') is-invalid @enderror" accept="image/*" multiple>
                            <small class="form-text text-muted">Pilih banyak foto sekaligus. Foto galeri akan ditampilkan di detail mobil.</small>
                            @error('image_paths')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @error('image_paths.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $car->description ?? '') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Meta Description (SEO)</label>
                            <textarea name="meta_description" class="form-control @error('meta_description') is-invalid @enderror" rows="2" maxlength="160">{{ old('meta_description', $car->meta_description ?? '') }}</textarea>
                            <small class="form-text text-muted">Max 160 karakter untuk SEO</small>
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($car) ? 'Perbarui Mobil' : 'Tambah Mobil' }}
                            </button>
                            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
