<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Eselon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CutiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuti = Cuti::all();
        $eselon = Eselon::all();
        return view('pages.admin.penjagaan.cuti.cuti', compact('cuti', 'eselon'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'eselonId' => 'required',
            'jenis_cuti' => 'required',
            'tanggal_mulai_cuti' => 'required',
            'tanggal_selesai_cuti' => 'required',
            'no_persetujuan_cuti' => 'required',
            'tanggal_surat_persetujuan' => 'required',
            'sk_cuti' => 'required',
            'keterangan' => 'required',
        ]);


        try {
            //konversi tanggal agar bisa dilakukan perhitungan
            $tanggal_mulai = Carbon::parse($request->tanggal_mulai_cuti);
            $tanggal_selesai = Carbon::parse($request->tanggal_selesai_cuti);

            //tanggal selesai tidak boleh lebih besar dari tanggal mulai
            if ($tanggal_selesai->lessThan($tanggal_mulai)) {
                return redirect()->route('cuti')->with('error', 'Tanggal selesai cuti tidak boleh lebih awal dari tanggal mulai.');
            }

            // Hitung jumlah cuti berdasarkan selisih hari
            $jumlah_cuti = $tanggal_mulai->diffInDays($tanggal_selesai, false) + 1;

            // Ambil total cuti yang sudah diajukan oleh user
            $total_cuti_diajukan = Cuti::where('eselonId', $request->eselonId)->sum('jumlah_cuti');

            $jatah_cuti = 12;

            // Hitung sisa cuti sebelum pengajuan baru
            $sisa_cuti_sebelumnya = $jatah_cuti - $total_cuti_diajukan;

            // Cek apakah user masih memiliki jatah cuti yang cukup
            if ($sisa_cuti_sebelumnya < $jumlah_cuti) {
                return redirect()->route('cuti')->with('error', 'Jatah cuti Anda tidak mencukupi. Sisa cuti hanya ' . $sisa_cuti_sebelumnya . ' hari.');
            }

            $sisa_cuti = $sisa_cuti_sebelumnya - $jumlah_cuti;

            $eselon = Eselon::find($request->eselonId);
            if (!$eselon) {
                return redirect()->route('cuti')->with('error', 'Eselon tidak ditemukan.');
            }

            $eselon = Eselon::findOrFail($request->eselonId); // Ambil data eselon, jika tidak ditemukan akan error

            Cuti::create([
                'eselonId' => $request->eselonId,
                'golongan' => $eselon->golongan, // Otomatis mengambil golongan dari eselon
                'jenis_cuti' => $request->jenis_cuti,
                'tanggal_mulai_cuti' => $request->tanggal_mulai_cuti,
                'tanggal_selesai_cuti' => $request->tanggal_selesai_cuti,
                'jumlah_cuti' => $jumlah_cuti,
                'sisa_cuti' => $sisa_cuti,
                'no_persetujuan_cuti' => $request->no_persetujuan_cuti,
                'tanggal_surat_persetujuan' => $request->tanggal_surat_persetujuan,
                'sk_cuti' => $request->sk_cuti,
                'keterangan' => $request->keterangan,
            ]);

            return redirect()->route('cuti')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('cuti')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cuti $cuti)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cuti $cuti)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'eselonId' => 'required',
            'jenis_cuti' => 'required',
            'tanggal_mulai_cuti' => 'required',
            'tanggal_selesai_cuti' => 'required',
            'no_persetujuan_cuti' => 'required',
            'tanggal_surat_persetujuan' => 'required',
            'sk_cuti' => 'required',
            'keterangan' => 'required',
        ]);

        try {
            // Konversi tanggal untuk perhitungan
            $tanggal_mulai = Carbon::parse($request->tanggal_mulai_cuti);
            $tanggal_selesai = Carbon::parse($request->tanggal_selesai_cuti);

            // Validasi tanggal cuti
            if ($tanggal_selesai->lessThan($tanggal_mulai)) {
                return redirect()->route('cuti')->with('error', 'Tanggal selesai cuti tidak boleh lebih awal dari tanggal mulai.');
            }

            // Hitung jumlah cuti baru
            $jumlah_cuti_baru = $tanggal_mulai->diffInDays($tanggal_selesai, false) + 1;

            // Ambil data cuti lama sebelum update
            $cuti = Cuti::find($id);
            if (!$cuti) {
                return redirect()->route('cuti')->with('error', 'Data cuti tidak ditemukan.');
            }

            $jumlah_cuti_lama = $cuti->jumlah_cuti;

            // Hitung total cuti user sebelum update, termasuk cuti yang sedang diupdate
            $total_cuti_termasuk_lama = Cuti::where('eselonId', $request->eselonId)->sum('jumlah_cuti');

            // Jatah cuti awal
            $jatah_cuti = 12;

            $sisa_cuti_sebelumnya = $jatah_cuti - $total_cuti_termasuk_lama;

            $sisa_cuti_setelah_update = $sisa_cuti_sebelumnya + $jumlah_cuti_lama - $jumlah_cuti_baru;

            // Pastikan sisa cuti tidak lebih dari jatah cuti maksimum (12 hari)
            if ($sisa_cuti_setelah_update > $jatah_cuti) {
                $sisa_cuti_setelah_update = $jatah_cuti;
            }

            // Jika sisa cuti menjadi negatif, batalkan update
            if ($sisa_cuti_setelah_update < 0) {
                return redirect()->route('cuti')->with('error', 'Jatah cuti tidak mencukupi untuk update ini. Sisa cuti hanya ' . $sisa_cuti_sebelumnya . ' hari.');
            }

            // Update data cuti
            $eselon = Eselon::find($request->eselonId);
            if (!$eselon) {
                return redirect()->route('cuti')->with('error', 'Eselon tidak ditemukan.');
            }

            $eselon = Eselon::findOrFail($request->eselonId);

            $cuti->update([
                'eselonId' => $request->eselonId,
                'golongan' => $eselon->golongan, // Update golongan
                'jenis_cuti' => $request->jenis_cuti,
                'tanggal_mulai_cuti' => $request->tanggal_mulai_cuti,
                'tanggal_selesai_cuti' => $request->tanggal_selesai_cuti,
                'jumlah_cuti' => $jumlah_cuti_baru,
                'sisa_cuti' => $sisa_cuti_setelah_update,
                'no_persetujuan_cuti' => $request->no_persetujuan_cuti,
                'tanggal_surat_persetujuan' => $request->tanggal_surat_persetujuan,
                'sk_cuti' => $request->sk_cuti,
                'keterangan' => $request->keterangan,
            ]);



            return redirect()->route('cuti')->with('success', 'Data cuti berhasil diperbarui. Sisa cuti sekarang ' . $sisa_cuti_setelah_update . ' hari.');
        } catch (\Exception $e) {
            return redirect()->route('cuti')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $cuti = Cuti::find($id);
            $cuti->delete();
            return redirect()->route('cuti')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('cuti')->with('error', 'Data gagal dihapus');
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $cuti = Cuti::with('eselon') // Pastikan relasi eselon dimuat
            ->whereHas('eselon', function ($query) use ($search) {
                $query->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%");
            })
            ->get();

        return response()->json($cuti);
    }

    public function getGolongan(Request $request)
    {
        $eselon = Eselon::find($request->eselonId);
        return response()->json(['golongan' => $eselon ? $eselon->golongan : '']);
    }


    public function report()
    {
        $cuti = Cuti::all();
        $eselon = Eselon::all();

        $data = [
            'cuti' => $cuti,
            'eselon' => $eselon
        ];

        $pdf = PDF::loadView('pages/report/report-cuti', $data);
        return $pdf->download('report-cuti.pdf');

    }
    public function reportUser($eselonId)
    {
        // Ambil data cuti untuk user berdasarkan eselonId
        $cuti = Cuti::where('eselonId', $eselonId)->get();

        // Ambil data eselon yang terkait
        $eselon = Eselon::find($eselonId);

        // Jika eselon tidak ditemukan, kembalikan pesan error
        if (!$eselon) {
            return redirect()->route('cuti')->with('error', 'Eselon tidak ditemukan.');
        }

        // Data yang akan dikirim ke PDF
        $data = [
            'cuti' => $cuti,
            'eselon' => $eselon
        ];

        // Load tampilan untuk laporan PDF
        $pdf = PDF::loadView('pages/report/report-cuti-user', $data);

        // Download PDF
        return $pdf->download('report-cuti-user-' . $eselon->nama . '.pdf');
    }

}
