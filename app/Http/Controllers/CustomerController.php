<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment;
use App\Models\Wishlist;
use App\Models\Car;
use App\Services\PaymentGatewayService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasCompleteProfile()) {
            return redirect()->route('customer.profile')->with('error', 'Lengkapi data diri di profil sebelum melakukan pembayaran.');
        }

        if (!$user->is_verified) {
            return redirect()->route('customer.profile')->with('error', 'Akun Anda belum diverifikasi admin. Tunggu konfirmasi sebelum membeli mobil.');
        }

        $selectedCar = null;

        $selectedCarId = $request->input('selected_car') ?? session('selected_car');
        if ($selectedCarId) {
            $selectedCar = Car::where('id', $selectedCarId)
                ->where('is_sold', false)
                ->first();
        }

        $availableCars = Car::where('is_sold', false)
            ->orderBy('brand')
            ->orderBy('model')
            ->get();

        $banks = $this->availableBanks();

        return view('account.checkout', compact('user', 'availableCars', 'selectedCar', 'banks'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'ktp_number' => 'required|string|max:50',
            'ktp_address' => 'required|string|max:1000',
            'domicile_address' => 'required|string|max:1000',
            'ktp_file' => ($user->ktp_file_path ? 'nullable' : 'required').'|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'selfie' => ($user->selfie_path ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png|max:5120',
        ];

        $data = $request->validate($rules);

        if ($request->hasFile('ktp_file')) {
            $file = $request->file('ktp_file');
            $path = $file->store('users/ktp', 'public');
            $data['ktp_file_path'] = 'storage/' . $path;
        }

        if ($request->hasFile('selfie')) {
            $file = $request->file('selfie');
            $path = $file->store('users/selfie', 'public');
            $data['selfie_path'] = 'storage/' . $path;
        }

        $user->update($data);
        return redirect()->back()->with('success', 'Profil diperbarui. Silakan tunggu verifikasi admin jika sudah lengkap.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->password = Hash::make($data['password']);
        $user->save();

        // send notification email
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\PasswordChangedMail($user));
        } catch (\Throwable $e) {
            // log but don't prevent user flow
            logger()->error('Password change email failed: '.$e->getMessage());
        }

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }

    public function purchases()
    {
        abort(404);
    }

    public function wishlist()
    {
        $user = Auth::user();
        $items = Wishlist::with('car')->where('user_id', $user->id)->get();
        return view('wishlist', compact('items'));
    }

    public function addToWishlist(Request $request, $carId)
    {
        $user = Auth::user();
        $car = Car::findOrFail($carId);
        Wishlist::firstOrCreate(['user_id' => $user->id, 'car_id' => $car->id]);
        return redirect()->back()->with('success', 'Ditambahkan ke wishlist.');
    }

    public function removeWishlist($id)
    {
        $user = Auth::user();
        $item = Wishlist::where('user_id', $user->id)->where('id', $id)->first();
        if ($item) $item->delete();
        return redirect()->back()->with('success', 'Item wishlist dihapus.');
    }

    public function toggleWishlist(Request $request, Car $car)
    {
        $user = Auth::user();
        $item = Wishlist::where('user_id', $user->id)->where('car_id', $car->id)->first();

        if ($item) {
            $item->delete();
            $inWishlist = false;
        } else {
            Wishlist::create(['user_id' => $user->id, 'car_id' => $car->id]);
            $inWishlist = true;
        }

        $count = Wishlist::where('user_id', $user->id)->count();

        return response()->json([
            'in_wishlist' => $inWishlist,
            'count' => $count,
        ]);
    }

    public function recordPayment(Request $request, PaymentGatewayService $gatewayService)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'payment_type' => 'required|string',
            'bank_name' => 'required|string|max:255',
            'amount' => 'nullable|numeric|min:1000',
            'description' => 'nullable|string|max:500',
        ]);

        // require proof only for manual bank transfer
        if ($validated['payment_type'] === 'Bank Transfer') {
            $request->validate([
                'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);
        }

        $car = Car::findOrFail($validated['car_id']);
        if ($car->is_sold) {
            return redirect()->back()->withErrors(['car_id' => 'Mobil sudah terjual dan tidak dapat dibeli lagi.']);
        }

        $amount = $validated['amount'] ?? $car->price;

        // handle proof upload before creating payment record
        $proofPath = null;
        if ($validated['payment_type'] === 'Bank Transfer' && $request->hasFile('proof')) {
            $proofFile = $request->file('proof');
            $stored = $proofFile->store('payment_proofs', 'public');
            $proofPath = $stored ? ('storage/' . $stored) : null;
        }

        $result = $gatewayService->process($user, [
            'amount' => $amount,
            'payment_type' => $validated['payment_type'],
            'bank_name' => $validated['bank_name'],
            'description' => $validated['description'] ?? "Pembayaran pembelian mobil {$car->brand} {$car->model}",
            'car' => $car,
        ]);

        $payment = Payment::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'amount' => $amount,
            'payment_type' => $validated['payment_type'],
            'bank_name' => $validated['bank_name'],
            'gateway' => $result['gateway'],
            'transaction_id' => $result['transaction_id'] ?? null,
            'order_id' => $result['order_id'] ?? null,
            'va_number' => $result['va_number'] ?? null,
            'expires_at' => $result['expires_at'] ?? null,
            'status' => $result['status'],
            'description' => $validated['description'] ?? $result['description'] ?? null,
            'payment_instructions' => $result['instructions'] ?? null,
            'proof_path' => $proofPath,
            'snap_token' => $result['snap_token'] ?? null,
        ]);

        $flash = [
            'success' => 'Checkout berhasil dibuat. Lihat instruksi pembayaran di bawah.',
            'payment_instructions' => $result['instructions'] ?? null,
            'payment_transaction_id' => $result['transaction_id'] ?? null,
            'payment_expires_at' => $result['expires_at'] ?? null,
            'selected_car' => $car->id,
        ];

        if (!empty($result['snap_token'])) {
            $flash['payment_snap_token'] = $result['snap_token'];
        }

        return redirect()->back()->with($flash);
    }

    protected function availableBanks()
    {
        return [
            'BCA',
            'Mandiri',
            'BNI',
            'BRI',
            'CIMB Niaga',
            'Permata',
            'BTN',
            'Danamon',
            'Maybank',
            'OCBC NISP',
            'Panin',
            'Sinarmas',
            'UOB',
            'BTPN',
        ];
    }
}

