@extends('layouts.app')

@section('title', 'Edit Mobil')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1>Edit Mobil</h1>

            <div class="card mt-4">
                <div class="card-body">
                    <form action="{{ route('admin.cars.update', $car->slug) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Merek *</label>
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
                                <input type="text" name="price" class="form-control price-input @error('price') is-invalid @enderror" 
                                       value="{{ old('price', $car->price) }}" 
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
                            <label class="form-label">Foto Mobil Utama</label>
                            <input type="file" name="image_path" class="form-control @error('image_path') is-invalid @enderror" accept="image/*">
                            @if($car->image_path)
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
                            <small class="form-text text-muted">Tambahkan foto galeri. Foto baru akan ditambahkan ke galeri hingga 20 gambar.</small>
                            @error('image_paths')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @error('image_paths.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @php
                            $existingGallery = $car->image_paths ?? [];
                            if (empty($existingGallery) && $car->image_path) {
                                $existingGallery[] = $car->image_path;
                            }
                        @endphp

                        @if(count($existingGallery))
                            <div class="mb-3">
                                <label class="form-label">Foto Galeri Saat Ini</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($existingGallery as $index => $path)
                                        <div style="position: relative; width: 100px;">
                                            <img src="{{ asset($path) }}" alt="Foto galeri" class="img-thumbnail" style="width:100px;height:100px;object-fit:cover;">
                                            <label class="form-check-label" style="position: absolute; top: 4px; left: 4px; background: rgba(255,255,255,0.9); padding: 2px 4px; border-radius: 4px; font-size: 0.75rem;">
                                                <input type="checkbox" name="remove_images[]" value="{{ $path }}" style="margin-right: 3px;"> Hapus
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <small class="form-text text-muted">Centang foto yang ingin dihapus dari galeri. Foto utama akan diganti dengan foto pertama yang tersisa jika dihapus.</small>
                            </div>
                        @endif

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
