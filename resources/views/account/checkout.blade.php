@extends('layouts.app')

@section('title','Checkout Mobil')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>Checkout Mobil</h2>

            <div class="card p-4 mb-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p>Pilih mobil, metode pembayaran, dan lakukan checkout. Setelah checkout dibuat, ikuti instruksi pembayaran berikut dan tunggu konfirmasi admin.</p>
                @if($availableCars->isEmpty())
                    <div class="alert alert-warning">Tidak ada mobil tersedia untuk checkout saat ini.</div>
                @else
                    <form action="{{ route('customer.payment.record') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Pilih Mobil</label>
                                <select name="car_id" id="carSelect" class="form-select" required>
                                    <option value="">-- Pilih mobil untuk checkout --</option>
                                    @foreach($availableCars as $car)
                                        <option value="{{ $car->id }}" data-price="{{ $car->price }}" {{ optional($selectedCar)->id === $car->id ? 'selected' : '' }}>
                                            {{ $car->brand }} {{ $car->model }} – Rp {{ number_format($car->price, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Total Harga</label>
                                <input type="text" id="selectedCarPrice" class="form-control" value="{{ optional($selectedCar)->price ? 'Rp ' . number_format($selectedCar->price, 0, ',', '.') : '' }}" disabled>
                                <input type="hidden" name="amount" id="amountInput" value="{{ old('amount', optional($selectedCar)->price) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="payment_type" id="paymentType" class="form-select" required>
                                    <option value="Bank Transfer" @selected(old('payment_type', 'Bank Transfer') === 'Bank Transfer')>Bank Transfer</option>
                                    <option value="Virtual Account" @selected(old('payment_type') === 'Virtual Account')>Virtual Account</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bank</label>
                                <select name="bank_name" id="bankName" class="form-select" required>
                                    @foreach($banks as $bank)
                                        <option value="{{ $bank }}" @selected(old('bank_name') === $bank)>{{ $bank }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12">
                                <div id="paymentInfoBox" class="alert alert-secondary" style="display: none;"></div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Deskripsi</label>
                                <input type="text" name="description" class="form-control" value="{{ old('description') }}" placeholder="Mis. pembayaran DP mobil" />
                            </div>
                            <div class="col-md-12" id="proofRow">
                                <label class="form-label">Unggah Bukti Pembayaran</label>
                                <input type="file" name="proof" class="form-control" accept="image/*,application/pdf">
                                <div class="form-text">Untuk metode <strong>Bank Transfer</strong>, unggah bukti pembayaran. Untuk Virtual Account/Online, unggah bukti hanya jika diperlukan.</div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary">Checkout Sekarang</button>
                            </div>
                        </div>
                    </form>
                @endif

                @if(session('payment_instructions'))
                    <div class="alert alert-info mt-4">
                        <h5>Instruksi Pembayaran</h5>
                        @if(session('payment_transaction_id'))
                            <p><strong>Transaksi:</strong> {{ session('payment_transaction_id') }}</p>
                        @endif
                        <p>{!! nl2br(e(session('payment_instructions'))) !!}</p>
                        @if(session('payment_expires_at'))
                            <p><strong>Batas Waktu:</strong> {{ \Carbon\Carbon::parse(session('payment_expires_at'))->format('d M Y H:i') }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carSelect = document.getElementById('carSelect');
        const priceOutput = document.getElementById('selectedCarPrice');
        const amountInput = document.getElementById('amountInput');
        const paymentType = document.getElementById('paymentType');
        const bankName = document.getElementById('bankName');
        const paymentInfoBox = document.getElementById('paymentInfoBox');

        function updatePaymentInfo() {
            if (!paymentType || !bankName || !paymentInfoBox) {
                return;
            }

            const type = paymentType.value;
            const bank = bankName.value;

            if (type === 'Virtual Account') {
                paymentInfoBox.style.display = 'block';
                paymentInfoBox.className = 'alert alert-info';
                paymentInfoBox.innerHTML = '<strong>Virtual Account:</strong> Pilih VA ' + bank + '.<br>' +
                    '<small>Nomor VA akan muncul setelah checkout, dan bukti otomatis terhubung ke transaksi VA tersebut.</small>';
                document.getElementById('proofRow').style.display = 'none';
            } else {
                paymentInfoBox.style.display = 'block';
                paymentInfoBox.className = 'alert alert-info';
                paymentInfoBox.innerHTML = '<strong>Bank Transfer:</strong> Transfer sesuai instruksi yang muncul setelah checkout.<br>' +
                    '<small>Unggah bukti pembayaran jika Anda melakukan transfer manual.</small>';
                document.getElementById('proofRow').style.display = 'block';
            }
        }

        if (carSelect) {
            carSelect.addEventListener('change', function () {
                const selected = carSelect.options[carSelect.selectedIndex];
                const price = selected.dataset.price || '';
                if (price) {
                    const formatted = new Intl.NumberFormat('id-ID').format(price);
                    priceOutput.value = 'Rp ' + formatted;
                    amountInput.value = price;
                } else {
                    priceOutput.value = '';
                    amountInput.value = '';
                }
                updatePaymentInfo();
            });
        }

        if (paymentType) {
            paymentType.addEventListener('change', updatePaymentInfo);
        }

        if (bankName) {
            bankName.addEventListener('change', updatePaymentInfo);
        }

        updatePaymentInfo();
    });
</script>

@if(session('payment_snap_token'))
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const token = '{{ session('payment_snap_token') }}';
            if (token && window.snap) {
                snap.pay(token, {
                    onSuccess: function(result){ window.location.reload(); },
                    onPending: function(result){ alert('Pembayaran pending'); },
                    onError: function(result){ alert('Pembayaran error'); }
                });
            }
        });
    </script>
@endif

@endsection
