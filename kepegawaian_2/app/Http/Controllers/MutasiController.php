<?php

namespace App\Http\Controllers;

use App\Models\Eselon;
use App\Models\Mutasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MutasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eselon = Eselon::all();
        $mutasi = Mutasi::all();
        return view('pages.admin.penjagaan.mutasi.mutasi', compact('eselon', 'mutasi'));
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
        // $request->validate([
        //     'eselonId' => 'required',
        //     'golongan' => 'required',
        //     'jabatan' => 'required',
        //     'gaji_pokok' => 'required',
        //     'tempat_tugas' => 'required',
        //     'tanggal_sk' => 'required',
        //     'no_sk' => 'required',
        //     'sk_cuti' => 'required',
        //     'unit_kerja' => 'required',
        //     'sk_mutasi' => 'required',
        // ]);

        // dd($request->all());

        try {
            Mutasi::create([
                'eselonId' => $request->eselonId,
                'golongan' => $request->golongan,
                'jabatan' => $request->jabatan,
                'gaji_pokok' => $request->gaji_pokok,
                'tempat_tugas' => $request->tempat_tugas,
                'pejabat' => $request->pejabat,
                'tanggal_sk' => $request->tanggal_sk,
                'no_sk' => $request->no_sk,
                'tmt' => $request->tmt,
                'sk_mutasi' => $request->sk_mutasi,
                'keterangan' => $request->keterangan,
                'unit_kerja' => $request->unit_kerja,
            ]);
            return redirect()->route('mutasi')->with('success', 'Data Mutasi berhasil ditambahkan');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('mutasi')->with('error', 'Data Mutasi gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Mutasi $mutasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mutasi $mutasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'eselonId' => 'required',
        //     'golongan' => 'required',
        //     'jabatan' => 'required',
        //     'gaji_pokok' => 'required',
        //     'tempat_tugas' => 'required',
        //     'tanggal_sk' => 'required',
        //     'no_sk' => 'required',
        //     // 'sk_mutasi' => 'required',
        //     'unit_kerja' => 'required',

        // ]);

        try {
            Mutasi::find($id)->update([
                'eselonId' => $request->eselonId,
                'golongan' => $request->golongan,
                'jabatan' => $request->jabatan,
                'gaji_pokok' => $request->gaji_pokok,
                'tempat_tugas' => $request->tempat_tugas,
                'pejabat' => $request->pejabat,
                'tanggal_sk' => $request->tanggal_sk,
                'no_sk' => $request->no_sk,
                'tmt' => $request->tmt,
                'sk_mutasi' => $request->sk_mutasi,
                'keterangan' => $request->keterangan,
                'unit_kerja' => $request->unit_kerja,
            ]);
            return redirect()->route('mutasi')->with('success', 'Data Mutasi berhasil diubah');
        } catch (\Exception $e) {
            return redirect()->route('mutasi')->with('error', 'Data Mutasi gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            Mutasi::find($id)->delete();
            return redirect()->route('mutasi')->with('success', 'Data Mutasi berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('mutasi')->with('error', 'Data Mutasi gagal dihapus');
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $mutasi = Mutasi::with('eselon')
            ->whereHas('eselon', function ($query) use ($search) {
                $query->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%");
            })
            ->get();

        return response()->json($mutasi);
    }

    public function report()
    {
        $mutasi = Mutasi::all();
        $pdf = PDF::loadView('pages/report/report-mutasi', array('mutasi' => $mutasi));
        return $pdf->download('report-mutasi.pdf');
    }

    public function reportUser($id)
    {
        // Ambil data mutasi berdasarkan ID
        $mutasi = Mutasi::with('eselon')->find($id);

        if (!$mutasi) {
            return redirect()->route('mutasi')->with('error', 'Data Mutasi tidak ditemukan');
        }

        // Generate PDF dengan view yang sesuai
        $pdf = PDF::loadView('pages.report.report-mutasi-user', compact('mutasi'));

        // Nama file PDF berdasarkan ID Mutasi
        return $pdf->download('report-mutasi-user-' . $mutasi->id . '.pdf');
    }



}
