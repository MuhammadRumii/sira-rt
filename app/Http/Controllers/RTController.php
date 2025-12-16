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

        $suratTerbaru = Surat::with('user')
        ->latest()
        ->take(5)
        ->get();


        return view('rt.dashboard', compact(
            'total','pending','diproses','selesai','suratTerbaru' 
        ));
    }

    /**
     * Daftar semua surat (RT)
     */
    public function index()
    {
        $surats = Surat::latest()->get();
        return view('rt.surat', compact('surats'));
    }



    /**
     * Update status surat oleh RT
     */
    public function updateStatus(Request $request, $id)
    {
        // VALIDASI STATUS (PENTING)
        $request->validate([
            'status' => 'required|in:pending,proses,selesai'
        ]);

        $surat = Surat::findOrFail($id);

        // update status
        $surat->status = $request->status;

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


}
