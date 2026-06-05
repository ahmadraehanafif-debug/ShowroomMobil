@extends('layouts.app')

@section('title','Profil Saya')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>Profil Saya</h2>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if($user->is_verified)
                    <div class="alert alert-success">Akun Anda telah diverifikasi admin.</div>
                @elseif($user->hasCompleteProfile())
                    <div class="alert alert-warning">Data profil sudah lengkap. Tunggu verifikasi admin untuk bisa membeli atau tes drive.</div>
                @else
                    <div class="alert alert-info">Lengkapi data diri sesuai KTP dan unggah foto KTP serta selfie untuk verifikasi.</div>
                @endif

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        @if($user->is_verified)
                            <span class="badge bg-success">Terverifikasi</span>
                        @elseif($user->hasCompleteProfile())
                            <span class="badge bg-warning text-dark">Belum Diverifikasi</span>
                        @else
                            <span class="badge bg-danger">Verifikasi Gagal</span>
                        @endif
                    </div>
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor KTP</label>
                    <input type="text" name="ktp_number" class="form-control @error('ktp_number') is-invalid @enderror" value="{{ old('ktp_number', $user->ktp_number) }}" required>
                    @error('ktp_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat sesuai KTP</label>
                    <textarea name="ktp_address" class="form-control @error('ktp_address') is-invalid @enderror" rows="3" required>{{ old('ktp_address', $user->ktp_address) }}</textarea>
                    @error('ktp_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Domisili</label>
                    <textarea name="domicile_address" class="form-control @error('domicile_address') is-invalid @enderror" rows="3" required>{{ old('domicile_address', $user->domicile_address) }}</textarea>
                    @error('domicile_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto KTP</label>
                    @if($user->ktp_file_path)
                        <div class="mb-2"><a href="{{ asset($user->ktp_file_path) }}" target="_blank">Lihat dokumen KTP</a></div>
                    @endif
                    <input type="file" name="ktp_file" class="form-control @error('ktp_file') is-invalid @enderror" accept="image/*,application/pdf" {{ $user->ktp_file_path ? '' : 'required' }}>
                    @error('ktp_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Selfie / Wajah</label>
                    @if($user->selfie_path)
                        <div class="mb-2"><img src="{{ asset($user->selfie_path) }}" alt="Selfie" style="max-width: 180px; display: block; margin-bottom: 8px;"></div>
                    @endif
                    <input type="file" name="selfie" class="form-control @error('selfie') is-invalid @enderror" accept="image/*" {{ $user->selfie_path ? '' : 'required' }}>
                    @error('selfie')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </form>
            <hr class="my-4">

            <h4>Riwayat Transaksi</h4>
            <div class="table-responsive mb-4">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mobil</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->payments()->orderBy('created_at','desc')->get() as $p)
                            <tr>
                                <td>{{ optional($p->car)->brand }} {{ optional($p->car)->model }}</td>
                                <td>{{ $p->created_at->format('d M Y H:i') }}</td>
                                <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
                                <td>{{ $p->payment_type ?? $p->method }}</td>
                                <td>{{ ucfirst($p->status) }}</td>
                                <td>{{ $p->description }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Belum ada riwayat pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h4>Wishlist</h4>
            <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
                @forelse($user->wishlists()->with('car')->get() as $item)
                    <div class="col">
                        <div class="card h-100">
                            @php
                                $image = optional($item->car)->image_path ?: optional(optional($item->car)->image_paths)[0] ?? null;
                            @endphp
                            @if($image)
                                <img src="{{ asset($image) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 180px;">
                                    <i class="fas fa-image fa-2x"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title mb-2">{{ optional($item->car)->brand }} {{ optional($item->car)->model }}</h5>
                                <p class="mb-1"><small>{{ optional($item->car)->year }} • {{ optional($item->car)->transmission }}</small></p>
                                <p class="mb-1 text-primary"><strong>Rp {{ number_format(optional($item->car)->price ?? 0,0,',','.') }}</strong></p>
                                <a href="{{ route('cars.show', optional($item->car)->slug) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">Belum ada wishlist.</div>
                    </div>
                @endforelse
            </div>

            <hr class="my-4">
            <h4>Ubah Password</h4>
            <form action="{{ route('customer.profile.password') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" required>
                    @if($errors->has('current_password'))
                        <div class="text-danger small mt-1">{{ $errors->first('current_password') }}</div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                    @if($errors->has('password'))
                        <div class="text-danger small mt-1">{{ $errors->first('password') }}</div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                </div>
                <button type="submit" class="btn btn-primary">Ubah Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
