<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Booking;
use App\Models\BlogPost;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
   
    public function dashboard()
    {
        $totalCars = Car::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalPosts = BlogPost::count();

        return view('admin.dashboard', [
            'totalCars' => $totalCars,
            'totalBookings' => $totalBookings,
            'pendingBookings' => $pendingBookings,
            'totalPosts' => $totalPosts
        ]);
    }

    public function customerIndex()
    {
        $customers = User::where('is_admin', false)->with('payments', 'wishlists')->latest()->paginate(20);
        return view('admin.customers.index', ['customers' => $customers]);
    }

    public function verifyCustomer(User $user)
    {
        $user->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.customers.index')->with('success', "Pengguna {$user->name} berhasil diverifikasi.");
    }

    public function unverifyCustomer(User $user)
    {
        $user->update([
            'is_verified' => false,
            'verified_at' => null,
        ]);

        return redirect()->route('admin.customers.index')->with('success', "Pengguna {$user->name} status verifikasi telah dibatalkan.");
    }

    public function customerVerificationIndex()
    {
        $customers = User::where('is_admin', false)->paginate(20);
        return view('admin.customers.verification', ['customers' => $customers]);
    }

    public function carIndex()
    {
        $cars = Car::paginate(20);
        return view('admin.cars.index', ['cars' => $cars]);
    }

    public function carCreate()
    {
        return view('admin.cars.create');
    }

    public function carStore(Request $request)
    {
        // Sanitize harga - hapus separator ribuan sebelum validasi
        $data = $request->all();
        if (isset($data['price']) && is_string($data['price'])) {
            $data['price'] = str_replace(['.', ','], '', $data['price']);
            $request->merge(['price' => $data['price']]);
        }
        
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:2000',
            'price' => 'required|numeric|min:0',
            'engine_type' => 'required|string',
            'transmission' => 'required|string',
            'fuel_type' => 'required|string',
            'seating' => 'required|integer|min:1',
            'color' => 'required|string',
            'description' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_paths' => 'nullable|array|max:20',
            'image_paths.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Use sanitized price
        $validated['price'] = (int)$data['price'];

        $gallery = [];
        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('cars', $filename, 'public');
            $gallery[] = 'storage/' . $path;
            $validated['image_path'] = $gallery[0];
        }

        if ($request->hasFile('image_paths')) {
            $gallery = $this->storeUploadedImages($request->file('image_paths'), $gallery);
            if (count($gallery) > 0) {
                $validated['image_path'] = $gallery[0];
            }
        }

        if (count($gallery) > 0) {
            $validated['image_paths'] = $gallery;
        }

        $validated['slug'] = Str::slug($validated['brand'] . ' ' . $validated['model'] . ' ' . $validated['year']);

        Car::create($validated);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function carEdit(Car $car)
    {
        return view('admin.cars.edit', ['car' => $car]);
    }

    public function carUpdate(Request $request, Car $car)
    {
        // Sanitize harga - hapus separator ribuan sebelum validasi
        $data = $request->all();
        if (isset($data['price']) && is_string($data['price'])) {
            $data['price'] = str_replace(['.', ','], '', $data['price']);
            $request->merge(['price' => $data['price']]);
        }
        
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:2000',
            'price' => 'required|numeric|min:0',
            'engine_type' => 'required|string',
            'transmission' => 'required|string',
            'fuel_type' => 'required|string',
            'seating' => 'required|integer|min:1',
            'color' => 'required|string',
            'description' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_paths' => 'nullable|array|max:20',
            'image_paths.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'string'
        ]);
        
        // Use sanitized price
        $validated['price'] = (int)$data['price'];

        $existingGallery = $car->image_paths ?? [];
        if (empty($existingGallery) && $car->image_path) {
            $existingGallery[] = $car->image_path;
        }

        if ($request->filled('remove_images')) {
            $toRemove = $request->input('remove_images', []);
            $existingGallery = array_values(array_filter($existingGallery, function ($path) use ($toRemove) {
                if (in_array($path, $toRemove, true)) {
                    $filePath = public_path($path);
                    if (file_exists($filePath)) {
                        @unlink($filePath);
                    }
                    return false;
                }
                return true;
            }));
        }

        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('cars', $filename, 'public');
            $newImage = 'storage/' . $path;
            $existingGallery[] = $newImage;
            $validated['image_path'] = $newImage;
        }

        if ($request->hasFile('image_paths')) {
            $existingGallery = $this->storeUploadedImages($request->file('image_paths'), $existingGallery);
        }

        if (count($existingGallery) > 0) {
            $existingGallery = array_values(array_unique($existingGallery));
            $existingGallery = array_slice($existingGallery, 0, 20);

            $validated['image_paths'] = $existingGallery;
            $validated['image_path'] = $validated['image_path'] ?? $existingGallery[0];
        } else {
            $validated['image_paths'] = [];
            if (empty($validated['image_path'])) {
                $validated['image_path'] = null;
            }
        }

        $car->update($validated);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Mobil berhasil diperbarui!');
    }

    protected function storeUploadedImages(array $files, array $existing = []): array
    {
        $gallery = $existing;

        foreach ($files as $file) {
            if (!$file) {
                continue;
            }

            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('cars', $filename, 'public');
            $gallery[] = 'storage/' . $path;

            if (count($gallery) >= 20) {
                break;
            }
        }

        return array_slice(array_values($gallery), 0, 20);
    }

    public function carDestroy(Car $car)
    {
        $car->delete();
        return redirect()->route('admin.cars.index')
            ->with('success', 'Mobil berhasil dihapus!');
    }

    public function bookingIndex()
    {
        $bookings = Booking::with('car', 'user')->latest()->paginate(20);
        return view('admin.bookings.index', ['bookings' => $bookings]);
    }

    public function bookingUpdate(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $booking->update($validated);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Status pemesanan berhasil diperbarui!');
    }

    public function paymentIndex()
    {
        $search = request('search');
        $sort = request('sort');

        $payments = Payment::select('payments.*')
            ->leftJoin('users', 'payments.user_id', '=', 'users.id')
            ->with('user', 'car')
            ->when($search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('payments.id', $search)
                        ->orWhere('users.name', 'like', "%{$search}%")
                        ->orWhere('users.email', 'like', "%{$search}%");
                });
            })
            ->when($sort, function ($query, $sort) {
                if ($sort === 'id') {
                    $query->orderBy('payments.id', 'desc');
                } elseif ($sort === 'name') {
                    $query->orderBy('users.name', 'asc');
                } elseif ($sort === 'email') {
                    $query->orderBy('users.email', 'asc');
                }
            }, function ($query) {
                $query->orderBy('payments.created_at', 'desc');
            })
            ->paginate(20)
            ->appends(request()->query());

        return view('admin.payments.index', ['payments' => $payments]);
    }

    public function paymentConfirm(Payment $payment)
    {
        if ($payment->status === 'completed') {
            return redirect()->back()->with('info', 'Pembayaran sudah dikonfirmasi.');
        }

        $payment->update(['status' => 'completed']);
        if ($payment->car) {
            $payment->car->update(['is_sold' => true]);
        }

        return redirect()->back()->with('success', 'Pembayaran dikonfirmasi dan mobil ditandai sebagai terjual.');
    }

    public function paymentDestroy(Payment $payment)
    {
        if ($payment->proof_path) {
            $proofFile = public_path($payment->proof_path);
            if (file_exists($proofFile)) {
                @unlink($proofFile);
            }
        }

        $payment->delete();

        return redirect()->back()->with('success', 'Pembayaran berhasil dihapus.');
    }

    // Blog CRUD for admin
    public function blogIndex()
    {
        $posts = BlogPost::with('category', 'author')->latest()->paginate(20);
        return view('admin.blogs.index', ['posts' => $posts]);
    }

    public function blogCreate()
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.blogs.create', ['categories' => $categories]);
    }

    public function blogStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_posts,slug',
            'category_id' => 'nullable|exists:categories,id',
            'content' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'published' => 'nullable|boolean',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('blogs', $filename, 'public');
            $data['featured_image'] = 'storage/' . $path;
        }

        $data['user_id'] = auth()->id();
        $data['published_at'] = $request->filled('published') ? now() : null;

        BlogPost::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function blogEdit(BlogPost $post)
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.blogs.edit', ['post' => $post, 'categories' => $categories]);
    }

    public function blogUpdate(Request $request, BlogPost $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_posts,slug,' . $post->id,
            'category_id' => 'nullable|exists:categories,id',
            'content' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'published' => 'nullable|boolean',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('featured_image')) {
            // remove old image
            if ($post->featured_image) {
                $old = public_path($post->featured_image);
                if (file_exists($old)) @unlink($old);
            }
            $file = $request->file('featured_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('blogs', $filename, 'public');
            $data['featured_image'] = 'storage/' . $path;
        }

        $data['published_at'] = $request->filled('published') ? ($post->published_at ?? now()) : null;

        $post->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function blogDestroy(BlogPost $post)
    {
        if ($post->featured_image) {
            $f = public_path($post->featured_image);
            if (file_exists($f)) @unlink($f);
        }
        $post->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil dihapus.');
    }

    // Admin: show form to add purchase record for a user
    public function purchaseCreate()
    {
        $users = \App\Models\User::orderBy('name')->get();
        return view('admin.purchases.create', ['users' => $users]);
    }

    public function purchaseStore(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
            'method' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,completed,cancelled'
        ]);

        \App\Models\Payment::create([
            'user_id' => $data['user_id'],
            'amount' => $data['amount'],
            'method' => $data['method'] ?? 'offline',
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Riwayat pembelian berhasil ditambahkan.');
    }
}

