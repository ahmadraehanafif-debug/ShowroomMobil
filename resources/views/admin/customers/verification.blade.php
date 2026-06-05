@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <h2 class="mb-4">🔎 Verifikasi Biodata Pelanggan</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#verify-{{ $customer->id }}">
                            <td><strong>{{ $loop->iteration + ($customers->currentPage() - 1) * 20 }}</strong></td>
                            <td>{{ $customer->name }}</td>
                            <td><small>{{ $customer->email }}</small></td>
                            <td><small class="text-muted">{{ $customer->phone ?? '-' }}</small></td>
                            <td>
                                @if($customer->is_verified)
                                    <span class="badge bg-success text-white" style="font-size: 11px;">Verified</span>
                                @else
                                    <span class="badge bg-warning text-dark" style="font-size: 11px;">Belum Verified</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.customers.verify', $customer->id) }}" method="POST" class="d-inline me-1">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-secondary verify-action">Verified</button>
                                </form>
                                <form action="{{ route('admin.customers.unverify', $customer->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-secondary unverify-action">Unverified</button>
                                </form>
                            </td>
                        </tr>

                        <tr class="collapse" id="verify-{{ $customer->id }}">
                            <td colspan="6" class="p-0 border-0">
                                <div class="bg-light p-3">
                                    <h6 class="mb-3"><i class="bi bi-person-badge"></i> Detail Verifikasi</h6>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <p class="mb-1"><strong>Nama:</strong> {{ $customer->name }}</p>
                                            <p class="mb-1"><strong>Email:</strong> {{ $customer->email }}</p>
                                            <p class="mb-1"><strong>Telepon:</strong> {{ $customer->phone ?? '-' }}</p>
                                            <p class="mb-1"><strong>Nomor KTP:</strong> {{ $customer->ktp_number ?? '-' }}</p>
                                            <p class="mb-1"><strong>Alamat KTP:</strong> {{ $customer->ktp_address ?? '-' }}</p>
                                            <p class="mb-1"><strong>Alamat Domisili:</strong> {{ $customer->domicile_address ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <p class="mb-1"><strong>Foto KTP:</strong></p>
                                            @if($customer->ktp_file_path)
                                                <img src="{{ asset($customer->ktp_file_path) }}" alt="KTP {{ $customer->name }}" class="img-fluid rounded" style="max-height: 260px; object-fit: contain; width: 100%;">
                                            @else
                                                <div class="border rounded p-4 text-center text-muted">Tidak ada foto KTP</div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <p class="mb-1"><strong>Foto Selfie:</strong></p>
                                            @if($customer->selfie_path)
                                                <img src="{{ asset($customer->selfie_path) }}" alt="Selfie {{ $customer->name }}" class="img-fluid rounded" style="max-height: 260px; object-fit: contain; width: 100%;">
                                            @else
                                                <div class="border rounded p-4 text-center text-muted">Tidak ada foto selfie</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted">Belum ada data pelanggan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $customers->links() }}
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.verify-action, .unverify-action').forEach(function(button) {
            button.addEventListener('click', function() {
                const row = this.closest('td');
                const verifyBtn = row.querySelector('.verify-action');
                const unverifyBtn = row.querySelector('.unverify-action');

                verifyBtn.classList.remove('btn-success', 'btn-danger');
                unverifyBtn.classList.remove('btn-success', 'btn-danger');

                verifyBtn.classList.add('btn-secondary');
                unverifyBtn.classList.add('btn-secondary');

                if (this.classList.contains('verify-action')) {
                    this.classList.remove('btn-secondary');
                    this.classList.add('btn-success');
                } else {
                    this.classList.remove('btn-secondary');
                    this.classList.add('btn-danger');
                }
            });
        });
    });
</script>
@endsection
