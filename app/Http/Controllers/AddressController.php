<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MapUsage;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        // Pastikan semua field divalidasi
        $request->validate([
            'label' => 'required|string|max:50',
            'receiver_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'full_address' => 'required|string',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',     // <-- Ini yang tadi error
            'postal_code' => 'required|string|max:20',
            'landmark' => 'nullable|string', // <-- Field tambahan untuk patokan
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_primary' => 'nullable|boolean',
            'province' => 'nullable|string|max:100', // <-- Field tambahan untuk provinsi
        ]);

        $user = auth()->user();
        $isPrimary = $user->addresses()->count() === 0;

        // Simpan alamat termasuk kolom province dan landmark baru[cite: 3]
        $user->addresses()->create(array_merge($request->all(), ['is_primary' => $isPrimary]));

        // REDIRECT CERDAS:
        if ($request->has('from_checkout') && $request->from_checkout == 1) {
            // Ambil kembali selected_items dari form tadi[cite: 3]
            $selectedItems = $request->input('selected_items', []);

            // Kirim balik ke checkout beserta paramater barangnya[cite: 3]
            return redirect()->route('checkout.index', ['selected_items' => $selectedItems])
                ->with('success', 'Alamat baru berhasil disimpan!');
        }

        return redirect()->route('settings.edit')->with('success', 'Alamat baru berhasil ditambahkan.');
    }

    public function update(Request $request, Address $address)
    {
        // 1. Keamanan: Pastikan alamat ini memang milik user yang sedang login
        abort_unless($address->user_id === auth()->id(), 403);

        // 2. Validasi Data
        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'receiver_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'full_address' => 'required|string',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
        ]);

        // 3. Eksekusi Update
        $address->update($validated);

        return back()->with('success', 'Alamat ' . $address->label . ' berhasil diperbarui!');
    }

    public function destroy(Address $address)
    {
        $this->authorizeAccess($address);

        if ($address->is_primary) {
            return back()->with('error', 'Alamat utama tidak bisa dihapus!');
        }

        $address->delete();
        return back()->with('success', 'Alamat berhasil dihapus!');
    }

    public function setPrimary(Address $address)
    {
        $this->authorizeAccess($address);

        DB::transaction(function () use ($address) {
            auth()->user()->addresses()->update(['is_primary' => false]);
            $address->update(['is_primary' => true]);
        });

        return back()->with('success', 'Alamat utama telah diganti!');
    }

    private function authorizeAccess(Address $address)
    {
        abort_unless($address->user_id === auth()->id(), 403);
    }


    //function tambahan untuk checkout
    // 1. Menampilkan Form Tambah Alamat
    public function addresseCreate(Request $request)
    {
        $user = auth()->user();

        // Hitung pemakaian
        $todayUsage = MapUsage::where('user_id', $user->id)->whereDate('created_at', today())->count();
        $monthUsage = MapUsage::where('user_id', $user->id)->whereMonth('created_at', now()->month)->count();

        // Tentukan apakah tombol aktif
        $canUseMap = ($todayUsage < 3 && $monthUsage < 10);

        $lat = $request->query('lat');
        $lng = $request->query('lng');
        $fromCheckout = $request->query('from_checkout');

        return view('settings.address_create', compact('lat', 'lng', 'fromCheckout', 'canUseMap', 'todayUsage', 'monthUsage'));
    }

    // 2. Fungsi AJAX untuk mencatat pemakaian saat peta dibuka
    public function logMapUsage(Request $request)
    {
        $user = auth()->user();
        $todayUsage = MapUsage::where('user_id', $user->id)->whereDate('created_at', today())->count();
        $monthUsage = MapUsage::where('user_id', $user->id)->whereMonth('created_at', now()->month)->count();

        if ($todayUsage < 3 && $monthUsage < 10) {
            MapUsage::create(['user_id' => $user->id]);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Limit tercapai'], 403);
    }
}
