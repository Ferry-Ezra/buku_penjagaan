<?php

namespace App\Http\Controllers;

use App\Models\Eselon;
use App\Models\Pangkat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;


class PangkatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pangkat = Pangkat::all();
        $eselon = Eselon::all();
        // dd($pangkat);
        return view('pages.admin.penjagaan.pangkat.pangkat', compact('pangkat', 'eselon'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'eselonId' => 'required',
            'golongan_lama' => 'required',
            'tmt_lama' => 'required',
            'gaji_pokok_lama' => 'required',
            'masa_kerja_thn_lama' => 'required',
            'masa_kerja_bln_lama' => 'required',
            'jabatan_lama' => 'required',
            'unit_kerja_lama' => 'required',
            'no_surat_usulan' => 'required',
            'tanggal_surat_usulan' => 'required',
            'tanggal_surat_realisasi' => 'required',
            'no_surat_realisasi' => 'required',
            'tmt_realisasi' => 'required',
            'golongan_realisasi' => 'required',
            'gaji_pokok_realisasi' => 'required',
            'masa_kerja_thn_realisasi' => 'required',
            'masa_kerja_bln_realisasi' => 'required',
            'jabatan_realisasi' => 'required',
            'unit_kerja_realisasi' => 'required',
            'pejabat' => 'required',
            'sk_pangkat' => 'required',
            'keterangan' => 'required'
        ]);

        try {
            Pangkat::create($request->all());
            return redirect()->route('pangkat')->with('success', 'Data berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('pangkat')->with('error', 'Data gagal ditambahkan.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'eselonId' => 'required',
            'golongan_lama' => 'required',
            'tmt_lama' => 'required',
            'gaji_pokok_lama' => 'required',
            'masa_kerja_thn_lama' => 'required',
            'masa_kerja_bln_lama' => 'required',
            'jabatan_lama' => 'required',
            'unit_kerja_lama' => 'required',
            'no_surat_usulan' => 'required',
            'tanggal_surat_usulan' => 'required',
            'tanggal_surat_realisasi' => 'required',
            'no_surat_realisasi' => 'required',
            'tmt_realisasi' => 'required',
            'golongan_realisasi' => 'required',
            'gaji_pokok_realisasi' => 'required',
            'masa_kerja_thn_realisasi' => 'required',
            'masa_kerja_bln_realisasi' => 'required',
            'jabatan_realisasi' => 'required',
            'unit_kerja_realisasi' => 'required',
            'pejabat' => 'required',
            'sk_pangkat' => 'required',
            'keterangan' => 'required'
        ]);

        try {
            Pangkat::find($id)->update($request->all());
            return redirect()->route('pangkat')->with('success', 'Data berhasil diubah.');
        } catch (\Exception $e) {
            return redirect()->route('pangkat')->with('error', 'Data gagal diubah.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            Pangkat::find($id)->delete();
            return redirect()->route('pangkat')->with('success', 'Data berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pangkat')->with('error', 'Data gagal dihapus.');
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $pangkat = Pangkat::with('eselon') // Pastikan relasi eselon dimuat
            ->whereHas('eselon', function ($query) use ($search) {
                $query->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%");
            })
            ->get();

        return response()->json($pangkat);
    }

    public function report()
    {
        $pangkat = Pangkat::all();
        $pdf = PDF::loadView('pages/report/report-pangkat', array('pangkat' => $pangkat));
        return $pdf->download('report-pangkat.pdf');
    }

    public function reportUser($id)
    {
        $pangkat = Pangkat::findOrFail($id);

        $pdf = PDF::loadView('pages.report.report-user', compact('pangkat'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('report-user-' . $pangkat->id . '.pdf');
    }
}
