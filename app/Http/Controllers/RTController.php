<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\InformasiRT; // ✅ WAJIB ADA

class RTController extends Controller
{


    public function dashboard()
    {
        $total = Surat::count();
        $pending = Surat::where('status','pending')->count();
        $diproses = Surat::where('status','diproses')->count();
        $selesai = Surat::where('status','selesai')->count();
        $ditolak = Surat::where('status','ditolak')->count();

        // Hitung distribusi jenis surat
        $ktpCount = Surat::where('jenis_surat', 'KTP')->count();
        $kkCount = Surat::where('jenis_surat', 'KK')->count();
        $domisiliCount = Surat::where('jenis_surat', 'Domisili')->count();
        $usahaCount = Surat::where('jenis_surat', 'Usaha')->count();

        // Hitung SLA Completion Rate (Rasio penyelesaian berkas)
        $slaRate = $total > 0 ? round(($selesai / $total) * 100) : 100;

        $suratTerbaru = Surat::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('rt.dashboard', compact(
            'total', 'pending', 'diproses', 'selesai', 'ditolak',
            'ktpCount', 'kkCount', 'domisiliCount', 'usahaCount',
            'slaRate', 'suratTerbaru'
        ));
    }

    /**
     * Daftar semua surat (RT) dengan dukungan pencarian/filter
     */
    public function index(Request $request)
    {
        $query = Surat::with('user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $surats = $query->latest()->get();

        return view('rt.surat', compact('surats'));
    }

    /**
     * Ekspor laporan data surat sebagai CSV
     */
    public function exportLaporan(Request $request)
    {
        $query = Surat::with('user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $surats = $query->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan_administrasi_rt26_' . date('Ymd_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($surats) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for proper UTF-8 handling in Microsoft Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header
            fputcsv($file, [
                'No',
                'Nomor Surat Resmi',
                'Nama Pemohon',
                'NIK Pemohon',
                'Jenis Surat',
                'Tanggal Pengajuan',
                'Status Layanan',
                'Catatan Umpan Balik RT',
                'Tanggal Perubahan'
            ], ',');

            foreach ($surats as $index => $s) {
                fputcsv($file, [
                    $index + 1,
                    $s->nomor_surat ?? '-',
                    $s->user->name ?? '-',
                    $s->user->nik ?? '-',
                    $s->jenis_surat,
                    $s->created_at->format('d/m/Y H:i') . ' WIB',
                    ucfirst($s->status),
                    $s->catatan_rt ?? '-',
                    $s->updated_at->format('d/m/Y H:i') . ' WIB'
                ], ',');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



    /**
     * Update status surat oleh RT
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'     => 'required|in:pending,proses,diproses,selesai,ditolak',
            'catatan_rt' => 'nullable|string'
        ]);

        $surat = Surat::findOrFail($id);

        // update status dan catatan
        $surat->status = $request->status;
        if ($request->has('catatan_rt')) {
            $surat->catatan_rt = $request->catatan_rt;
        }

        /**
         * Jika status SELESAI
         * - generate nomor surat
         * - generate PDF
         * - simpan file
         */
        if ($request->status === 'selesai') {

            // hindari generate ulang
            if (!$surat->file_pdf) {

                // nomor surat otomatis
                $surat->nomor_surat = 'RT26-' . date('Ymd') . '-' . $surat->id;

                // generate PDF
                $pdf = Pdf::loadView('pdf.surat', compact('surat'));

                // nama file
                $fileName = 'surat/' . $surat->nomor_surat . '.pdf';

                // simpan ke storage/public
                Storage::disk('public')->put($fileName, $pdf->output());

                // simpan path
                $surat->file_pdf = $fileName;
            }
        }

        $surat->save();

        return back()->with('success', 'Status surat berhasil diperbarui');
    }

    public function informasi()
    {
        $informasi = InformasiRT::latest()->get();
        return view('rt.informasi', compact('informasi'));
    }

    public function storeInformasi(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required'
        ]);

        InformasiRT::create($request->all());

        return back()->with('success', 'Informasi RT berhasil ditambahkan');
    }

    /**
     * Tampilkan daftar warga digital (RT)
     */
    public function warga(Request $request)
    {
        $query = \App\Models\User::where('role', 'user')->withCount('surats');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $wargaList = $query->latest()->get();

        return view('rt.warga', compact('wargaList'));
    }

    /**
     * Update pengumuman/informasi RT
     */
    public function updateInformasi(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required'
        ]);

        $info = InformasiRT::findOrFail($id);
        $info->update($request->all());

        return back()->with('success', 'Informasi RT berhasil diperbarui');
    }

    /**
     * Hapus pengumuman/informasi RT
     */
    public function destroyInformasi($id)
    {
        $info = InformasiRT::findOrFail($id);
        $info->delete();

        return back()->with('success', 'Informasi RT berhasil dihapus');
    }
}
