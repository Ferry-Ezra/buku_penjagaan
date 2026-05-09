<?php

namespace App\Http\Controllers;

use App\Models\Eselon;
use App\Models\Gaji;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;


class GajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gaji = Gaji::with('eselon')->get(); // Tambahkan eager loading
        $eselon = Eselon::all();
        return view('pages.admin.penjagaan.gaji.gaji', compact('gaji', 'eselon'));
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
            'tanggal_diusulkan' => 'required',
            'no_surat_diusulkan' => 'required',
            'tanggal_surat_kgb' => 'required',
            'no_surat_kgb' => 'required',
            'tmt_kgb' => 'required',
            'golongan_baru' => 'required',
            'gaji_pokok_baru' => 'required',
            'masa_kerja_thn_baru' => 'required',
            'masa_kerja_bln_baru' => 'required',
            'jabatan_baru' => 'required',
            'sk_gaji' => 'required',
            'unit_kerja_baru' => 'required',
        ]);

        try {
            Gaji::create($request->all());
            return redirect()->route('gaji')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('gaji')->with('error', 'Data gagal ditambahkan');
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
            'tanggal_diusulkan' => 'required',
            'no_surat_diusulkan' => 'required',
            'tanggal_surat_kgb' => 'required',
            'no_surat_kgb' => 'required',
            'tmt_kgb' => 'required',
            'golongan_baru' => 'required',
            'gaji_pokok_baru' => 'required',
            'masa_kerja_thn_baru' => 'required',
            'masa_kerja_bln_baru' => 'required',
            'jabatan_baru' => 'required',
            'sk_gaji' => 'required',
            'unit_kerja_baru' => 'required',
        ]);

        try {
            Gaji::find($id)->update($request->all());
            return redirect()->route('gaji')->with('success', 'Data berhasil diubah');
        } catch (\Exception $e) {
            return redirect()->route('gaji')->with('error', 'Data gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            Gaji::find($id)->delete();
            return redirect()->route('gaji')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('gaji')->with('error', 'Data gagal dihapus');
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $gaji = gaji::with('eselon') // Pastikan relasi eselon dimuat
            ->whereHas('eselon', function ($query) use ($search) {
                $query->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%");
            })
            ->get();

        return response()->json($gaji);
    }

    public function report()
    {
        $gaji = Gaji::all();
        $pdf = PDF::loadView('pages/report/report-gaji', array('gaji' => $gaji));
        return $pdf->download('report-gaji.pdf');
    }

    public function reportUser($id)
    {
        $gaji = Gaji::with('eselon')->findOrFail($id);

        $pdf = PDF::loadView('pages.report.report-gaji-user', compact('gaji'));
        return $pdf->download('report-gaji-user-' . $id . '.pdf');
    }
}
