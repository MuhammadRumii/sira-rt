<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    // =====================
    // LIST RIWAYAT
    // =====================
    public function index()
    {
        $surats = Surat::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.pengajuan.index', compact('surats'));
    }

    // =====================
    // DETAIL SURAT
    // =====================
    public function show($id)
    {
        $surat = Surat::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('user.pengajuan.show', compact('surat'));
    }

    // =====================
    // FORM EDIT
    // =====================
    public function edit($id)
    {
        $surat = Surat::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // hanya boleh edit jika belum selesai
        if ($surat->status === 'selesai') {
            abort(403, 'Surat sudah selesai dan tidak dapat diubah');
        }

        return view('user.pengajuan.edit', compact('surat'));
    }

    // =====================
    // FORM PENGAJUAN BARU
    // =====================
    public function create()
    {
        return view('user.surat_pengajuan');
    }

    // =====================
    // SIMPAN PENGAJUAN BARU
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat' => 'required|string',
            'lampiran'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $jenis = $request->jenis_surat;
        $keperluanData = [];

        if ($jenis === 'Usaha') {
            $request->validate([
                'nama_usaha'   => 'required|string|max:255',
                'jenis_usaha'  => 'required|string|max:255',
                'alamat_usaha' => 'required|string',
                'omset'        => 'required|numeric',
            ]);
            $keperluanData = [
                'Nama Usaha'   => $request->nama_usaha,
                'Jenis Usaha'  => $request->jenis_usaha,
                'Alamat Usaha' => $request->alamat_usaha,
                'Omset Bulanan'=> 'Rp ' . number_format($request->omset, 0, ',', '.'),
            ];
        } elseif ($jenis === 'Domisili') {
            $request->validate([
                'alamat_asal'     => 'required|string',
                'alamat_domisili' => 'required|string',
                'tujuan_domisili' => 'required|string|max:255',
                'lama_tinggal'    => 'required|string',
            ]);
            $keperluanData = [
                'Alamat Asal'     => $request->alamat_asal,
                'Alamat Domisili' => $request->alamat_domisili,
                'Tujuan Domisili' => $request->tujuan_domisili,
                'Lama Tinggal'    => $request->lama_tinggal,
            ];
        } elseif ($jenis === 'KTP') {
            $request->validate([
                'nik_pemohon'      => 'required|string|size:16',
                'alasan_ktp'       => 'required|string',
                'alamat_pemohon'   => 'required|string',
            ]);
            $keperluanData = [
                'NIK Pemohon'      => $request->nik_pemohon,
                'Alasan Pengajuan' => $request->alasan_ktp,
                'Alamat Pemohon'   => $request->alamat_pemohon,
            ];
        } elseif ($jenis === 'KK') {
            $request->validate([
                'kepala_keluarga' => 'required|string|max:255',
                'no_kk_lama'      => 'required|string|size:16',
                'alasan_kk'       => 'required|string',
            ]);
            $keperluanData = [
                'Nama Kepala Keluarga' => $request->kepala_keluarga,
                'No KK Lama'           => $request->no_kk_lama,
                'Alasan Pengajuan'     => $request->alasan_kk,
            ];
        } else {
            $request->validate([
                'keperluan' => 'required|string|max:255',
            ]);
            $keperluanData = [
                'Keperluan' => $request->keperluan
            ];
        }

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('lampiran', 'public');
        }

        Surat::create([
            'user_id'     => auth()->id(),
            'jenis_surat' => $jenis,
            'keperluan'   => json_encode($keperluanData),
            'status'      => 'pending',
            'lampiran'    => $lampiranPath,
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Pengajuan surat profesional Anda berhasil dikirim!');
    }

    // =====================
    // UPDATE DATA EDIT
    // =====================
    public function update(Request $request, $id)
    {
        $surat = Surat::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($surat->status === 'selesai') {
            abort(403, 'Surat sudah selesai dan tidak dapat diubah');
        }

        $request->validate([
            'jenis_surat' => 'required|string',
            'lampiran'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $jenis = $request->jenis_surat;
        $keperluanData = [];

        if ($jenis === 'Usaha') {
            $request->validate([
                'nama_usaha'   => 'required|string|max:255',
                'jenis_usaha'  => 'required|string|max:255',
                'alamat_usaha' => 'required|string',
                'omset'        => 'required|numeric',
            ]);
            $keperluanData = [
                'Nama Usaha'   => $request->nama_usaha,
                'Jenis Usaha'  => $request->jenis_usaha,
                'Alamat Usaha' => $request->alamat_usaha,
                'Omset Bulanan'=> 'Rp ' . number_format($request->omset, 0, ',', '.'),
            ];
        } elseif ($jenis === 'Domisili') {
            $request->validate([
                'alamat_asal'     => 'required|string',
                'alamat_domisili' => 'required|string',
                'tujuan_domisili' => 'required|string|max:255',
                'lama_tinggal'    => 'required|string',
            ]);
            $keperluanData = [
                'Alamat Asal'     => $request->alamat_asal,
                'Alamat Domisili' => $request->alamat_domisili,
                'Tujuan Domisili' => $request->tujuan_domisili,
                'Lama Tinggal'    => $request->lama_tinggal,
            ];
        } elseif ($jenis === 'KTP') {
            $request->validate([
                'nik_pemohon'      => 'required|string|size:16',
                'alasan_ktp'       => 'required|string',
                'alamat_pemohon'   => 'required|string',
            ]);
            $keperluanData = [
                'NIK Pemohon'      => $request->nik_pemohon,
                'Alasan Pengajuan' => $request->alasan_ktp,
                'Alamat Pemohon'   => $request->alamat_pemohon,
            ];
        } elseif ($jenis === 'KK') {
            $request->validate([
                'kepala_keluarga' => 'required|string|max:255',
                'no_kk_lama'      => 'required|string|size:16',
                'alasan_kk'       => 'required|string',
            ]);
            $keperluanData = [
                'Nama Kepala Keluarga' => $request->kepala_keluarga,
                'No KK Lama'           => $request->no_kk_lama,
                'Alasan Pengajuan'     => $request->alasan_kk,
            ];
        } else {
            $request->validate([
                'keperluan' => 'required|string|max:255',
            ]);
            $keperluanData = [
                'Keperluan' => $request->keperluan
            ];
        }

        if ($request->hasFile('lampiran')) {
            if ($surat->lampiran) {
                Storage::disk('public')->delete($surat->lampiran);
            }
            $surat->lampiran = $request->file('lampiran')->store('lampiran', 'public');
        }

        $surat->update([
            'jenis_surat' => $jenis,
            'keperluan'   => json_encode($keperluanData),
            'status'      => 'pending',
            'lampiran'    => $surat->lampiran,
        ]);

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan surat berhasil diperbarui!');
    }


    public function tracking()
        {
            $surat = Surat::where('user_id', auth()->id())
                ->whereIn('status', ['pending','proses','selesai'])
                ->latest()
                ->first();

            return view('user.tracking.index', compact('surat'));
        }

    // =====================
    // DOWNLOAD PDF
    // =====================
    public function download($id)
    {
        $surat = Surat::findOrFail($id);

        if (!$surat->file_pdf || !Storage::disk('public')->exists($surat->file_pdf)) {
            return back()->with('error', 'File PDF tidak tersedia.');
        }

        return Storage::disk('public')->download($surat->file_pdf);
    }
}
