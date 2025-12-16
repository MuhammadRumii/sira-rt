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
            'jenis_surat' => 'required',
            'keperluan'   => 'required|string|max:255',
        ]);

        Surat::create([
            'user_id'     => auth()->id(),
            'jenis_surat' => $request->jenis_surat,
            'keperluan'   => $request->keperluan,
            'status'      => 'pending',
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Pengajuan dikirim!');
    }

    // =====================
    // UPDATE DATA EDIT
    // =====================
    public function update(Request $request, $id)
    {
        $surat = Surat::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // tidak boleh edit jika sudah selesai
        if ($surat->status === 'selesai') {
            abort(403, 'Surat sudah selesai dan tidak dapat diubah');
        }

        $request->validate([
            'jenis_surat' => 'required',
            'keperluan'   => 'required|string|max:255',
        ]);

        $surat->update([
            'jenis_surat' => $request->jenis_surat,
            'keperluan'   => $request->keperluan,
            'status'      => 'pending', // reset status
        ]);

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil diperbarui');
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
