<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MainBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MainBannerController extends Controller
{
    public function index()
    {
        $banners = MainBanner::orderBy('order', 'asc')->get();
        return view('admin.main_banners.index', compact('banners'));
    }

    public function uploadAJAX(Request $request)
    {
        $request->validate([
            'banners.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:20072', // Batas 3MB
        ]);

        $newBanners = [];
        if ($request->hasFile('banners')) {
            foreach ($request->file('banners') as $file) {
                $path = $file->store('main_banners', 'public');

                // Ambil urutan terakhir
                $lastOrder = MainBanner::max('order') ?? 0;

                $banner = MainBanner::create([
                    'image_path' => $path,
                    'order' => $lastOrder + 1,
                    'is_active' => true
                ]);

                $newBanners[] = [
                    'id' => $banner->id,
                    'url' => asset('storage/' . $path),
                    'title' => '',
                    'subtitle' => ''
                ];
            }
        }

        return response()->json(['success' => true, 'banners' => $newBanners]);
    }

    public function updateData(Request $request, $id)
    {
        $banner = MainBanner::findOrFail($id);
        $banner->update($request->only(['title', 'subtitle', 'is_active']));

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $item) {
            MainBanner::where('id', $item['id'])->update(['order' => $item['position']]);
        }
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $banner = MainBanner::findOrFail($id);
        Storage::disk('public')->delete($banner->image_path);
        $banner->delete();

        return response()->json(['success' => true]);
    }
}
