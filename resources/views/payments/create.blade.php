@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Pembayaran untuk Booking #{{ $booking->id }}</h3>
    <p>Mobil: {{ $booking->car->brand ?? '' }} {{ $booking->car->model ?? '' }}</p>
    <p>Jumlah: Rp {{ number_format($booking->car->price ?? 0, 0, ',', '.') }}</p>

    <div>
        <label for="bank">Pilih Bank</label>
        <select id="bank" class="form-control">
            <option value="bca_va">BCA VA</option>
            <option value="bni_va">BNI VA</option>
            <option value="bri_va">BRI VA</option>
            <option value="mandiri_bill">Mandiri Bill</option>
        </select>
    </div>

    <button id="payBtn" class="btn btn-primary mt-3">Bayar Sekarang</button>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.getElementById('payBtn').addEventListener('click', function () {
    const bank = document.getElementById('bank').value;

    fetch("{{ route('payments.create-va') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ booking_id: {{ $booking->id }}, bank: bank })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.snap_token) {
            snap.pay(data.snap_token, {
                onSuccess: function(result){
                    window.location.href = "{{ url('/') }}"; // redirect after success
                },
                onPending: function(result){
                    alert('Pembayaran pending');
                },
                onError: function(result){
                    alert('Pembayaran error');
                }
            });
        } else {
            alert(data.message || 'Gagal membuat pembayaran');
        }
    })
    .catch(err => { console.error(err); alert('Terjadi kesalahan'); });
});
</script>

@endsection
