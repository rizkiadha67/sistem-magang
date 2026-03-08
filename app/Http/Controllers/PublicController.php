<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Mitra;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function pusatKarir()
    {
        // 6 Lowongan terbaru
        $lowongans = Lowongan::with('mitra')
            ->where('status', 'buka')
            ->latest()
            ->take(6)
            ->get();

        // Mitra terverifikasi
        $mitras = Mitra::where('is_verified', true)
            ->latest()
            ->take(10)
            ->get();

        // Testimoni aktif
        $testimonials = Testimonial::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        // Statistik ringkas
        $stats = [
            'lowongan_count' => Lowongan::where('status', 'buka')->count(),
            'mitra_count' => Mitra::where('is_verified', true)->count(),
            'mahasiswa_count' => \App\Models\Mahasiswa::count(),
        ];

        return view('pusat_karir', compact('lowongans', 'mitras', 'testimonials', 'stats'));
    }

    public function daftarLowongan(Request $request)
    {
        $query = Lowongan::with('mitra')->where('status', 'buka');

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('posisi', 'like', '%' . $request->search . '%')
                    ->orWhereHas('mitra', function ($m) use ($request) {
                    $m->where('nama_perusahaan', 'like', '%' . $request->search . '%');
                }
                );
            });
        }

        if ($request->has('kategori') && $request->kategori != 'semua') {
            $query->where('kategori', $request->kategori);
        }

        $lowongans = $query->latest()->paginate(9);
        return view('lowongan.index', compact('lowongans'));
    }

    public function detailLowongan($id)
    {
        $lowongan = Lowongan::with('mitra')->findOrFail($id);
        return view('lowongan.show', compact('lowongan'));
    }

    public function daftarMitra(Request $request)
    {
        $query = Mitra::where('is_verified', true);

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_perusahaan', 'like', '%' . $request->search . '%')
                    ->orWhere('bidang_usaha', 'like', '%' . $request->search . '%')
                    ->orWhere('alamat', 'like', '%' . $request->search . '%');
            });
        }

        $mitras = $query->latest()->paginate(12);

        $stats = [
            'total_mitra' => Mitra::where('is_verified', true)->count(),
            'total_lowongan' => \App\Models\Lowongan::where('status', 'buka')->count(),
        ];

        return view('mitra.index', compact('mitras', 'stats'));
    }

    public function daftarLayanan()
    {
        return view('layanan');
    }

    public function kontak()
    {
        return view('kontak');
    }
}
