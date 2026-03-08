<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    /**
     * Generate Surat Pengantar Magang PDF
     */
    public function cetakPengantar(Lamaran $lamaran)
    {
        // Pastikan lamaran sudah berstatus diterima dan user memiliki akses admin/kampus
        if ($lamaran->status !== 'diterima' && !auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi'])) {
            abort(403, 'Unauthorized action atau lamaran belum berstatus Diterima.');
        }

        // Pastikan relasi penting sudah diload untuk mencegah N+1 problem di template
        $lamaran->load(['mahasiswa.user', 'lowongan.mitra']);

        $pdf = Pdf::loadView('pdf.surat-pengantar', [
            'lamaran' => $lamaran
        ]);

        return $pdf->stream('Surat_Pengantar_Magang_' . $lamaran->mahasiswa->nim . '.pdf');
    }
}
