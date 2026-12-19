<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\AlatImage;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Alat::with(['kategori', 'images']);

        // Filter by kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter by kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                  ->orWhere('kode_alat', 'like', "%{$search}%");
            });
        }

        $alats = $query->latest()->paginate(12);
        $kategoris = Kategori::all();

        return view('alat.index', compact('alats', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('alat.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        unset($validated['images']);

        // Generate kode alat
        $validated['kode_alat'] = Alat::generateKodeAlat($validated['kategori_id']);
        $validated['stok_tersedia'] = $validated['stok'];

        // Handle multiple & single gambar upload
        $uploadedPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $uploadedPaths[] = $imageFile->store('alat', 'public');
            }
        }
        if ($request->hasFile('gambar')) {
            $uploadedPaths[] = $request->file('gambar')->store('alat', 'public');
        }

        if (! empty($uploadedPaths)) {
            $validated['gambar'] = $uploadedPaths[0];
        }

        $alat = Alat::create($validated);

        foreach ($uploadedPaths as $path) {
            $alat->images()->create(['image_path' => $path]);
        }

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alat $alat)
    {
        $alat->load(['kategori', 'images', 'peminjamanDetails.peminjaman.user']);
        return view('alat.show', compact('alat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alat $alat)
    {
        $alat->load('images');
        $kategoris = Kategori::all();
        return view('alat.edit', compact('alat', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alat $alat)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|exists:alat_images,id',
        ]);

        unset($validated['images'], $validated['delete_images']);

        // Hapus gambar lama yang dicentang untuk dihapus
        if ($request->filled('delete_images')) {
            $imagesToDelete = $alat->images()->whereIn('id', $request->input('delete_images'))->get();
            foreach ($imagesToDelete as $img) {
                Storage::disk('public')->delete($img->image_path);
                if ($alat->gambar === $img->image_path) {
                    $validated['gambar'] = null;
                }
                $img->delete();
            }
        }

        // Upload multiple gambar baru
        $newPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $path = $imageFile->store('alat', 'public');
                $alat->images()->create(['image_path' => $path]);
                $newPaths[] = $path;
            }
        }

        // Kompatibilitas single input jika dikirim
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('alat', 'public');
            $alat->images()->create(['image_path' => $path]);
            $newPaths[] = $path;
        }

        $alat->update($validated);

        // Pastikan kolom gambar utama terisi dengan gambar pertama yang tersedia
        $firstImage = $alat->images()->first();
        if (! $alat->gambar && $firstImage) {
            $alat->update(['gambar' => $firstImage->image_path]);
        } elseif (! $alat->gambar && ! empty($newPaths)) {
            $alat->update(['gambar' => $newPaths[0]]);
        }

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alat $alat)
    {
        // Check if alat is being used in peminjaman
        if ($alat->peminjamanDetails()->whereHas('peminjaman', function ($q) {
            $q->whereIn('status', ['menunggu', 'disetujui', 'dipinjam']);
        })->exists()) {
            return redirect()->route('alat.index')
                ->with('error', 'Alat tidak dapat dihapus karena sedang digunakan dalam peminjaman.');
        }

        // Delete all stored images
        foreach ($alat->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }

        $alat->delete();

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil dihapus.');
    }

    /**
     * Delete a single image from alat gallery.
     */
    public function destroyImage(Alat $alat, AlatImage $alatImage)
    {
        if ($alatImage->alat_id !== $alat->id) {
            abort(404);
        }

        Storage::disk('public')->delete($alatImage->image_path);
        $deletedPath = $alatImage->image_path;
        $alatImage->delete();

        if ($alat->gambar === $deletedPath) {
            $nextImage = $alat->images()->first();
            $alat->update(['gambar' => $nextImage?->image_path]);
        }

        return back()->with('success', 'Gambar alat berhasil dihapus.');
    }

    /**
     * Update stock
     */
    public function updateStock(Request $request, Alat $alat)
    {
        $validated = $request->validate([
            'stok' => 'required|integer|min:0',
            'stok_tersedia' => 'required|integer|min:0|lte:stok',
        ]);

        $alat->update($validated);

        return redirect()->route('alat.show', $alat)
            ->with('success', 'Stok alat berhasil diperbarui.');
    }
}
