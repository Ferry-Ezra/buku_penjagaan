<?php

namespace App\Http\Controllers;

use App\Models\Eselon;
use App\Models\Pensiun;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EselonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eselon = Eselon::all();
        return view('pages.admin.penjagaan.eselon.eselon', compact('eselon'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'golongan' => 'required',
            'esselon' => 'required',
            'tanggal_lahir' => 'required|date',
        ]);

        try {
            $tanggal_lahir = new \DateTime($request->tanggal_lahir);

            // Tentukan usia pensiun berdasarkan eselon
            $usia_pensiun = ($request->esselon == '2') ? 60 : 58;

            // Hitung tanggal pensiun
            $tanggal_pensiun = clone $tanggal_lahir;
            $tanggal_pensiun->modify("+$usia_pensiun years");

            // Hitung status pensiun
            $status_pensiun = ($tanggal_pensiun > new \DateTime()) ? "Aktif" : "Sudah Purna Tugas";

            Eselon::create([
                'nip' => $request->nip,
                'nama' => $request->nama,
                'golongan' => $request->golongan,
                'esselon' => $request->esselon,
                'tanggal_lahir' => $request->tanggal_lahir,
                'usia_pensiun' => $usia_pensiun,
                'tanggal_pensiun' => $tanggal_pensiun->format('Y-m-d'),
                'status_pensiun' => $status_pensiun,
            ]);

            return redirect()->route('eselon')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('eselon')->with('error', 'Data gagal ditambahkan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Eselon $eselon)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Eselon $eselon)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'golongan' => 'required',
            'esselon' => 'required',
            'tanggal_lahir' => 'required|date',
        ]);

        try {
            $eselon = Eselon::findOrFail($id);
            $tanggal_lahir = new \DateTime($request->tanggal_lahir);
    
            // Tentukan usia pensiun berdasarkan eselon
            $usia_pensiun = match ($request->esselon) {
                "Esselon 2" => 60,
                "Esselon 3", "Esselon 4" => 58,
                "Non-Eselon" => 58,
                default => null,
            };
    
            // Pastikan usia pensiun ditemukan
            if ($usia_pensiun === null) {
                return redirect()->route('eselon')->with('error', 'Eselon tidak valid');
            }
    
            // Hitung tanggal pensiun
            $tanggal_pensiun = (clone $tanggal_lahir)->modify("+$usia_pensiun years");
    
            // Tentukan status pensiun berdasarkan tanggal hari ini
            $status_pensiun = (new \DateTime() >= $tanggal_pensiun) ? "Sudah Purna Tugas" : "Aktif";
    
            $eselon->update([
                'nip' => $request->nip,
                'nama' => $request->nama,
                'golongan' => $request->golongan,
                'esselon' => $request->esselon,
                'tanggal_lahir' => $request->tanggal_lahir,
                'usia_pensiun' => $usia_pensiun,
                'tanggal_pensiun' => $tanggal_pensiun->format('Y-m-d'),
                'status_pensiun' => $status_pensiun,
            ]);
    
            return redirect()->route('eselon')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('eselon')->with('error', 'Data gagal diperbarui: ' . $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $eselon = Eselon::find($id);
            $eselon->delete();
            return redirect()->route('eselon')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('eselon')->with('error', 'Data gagal dihapus');
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $eselon = Eselon::where('nama', 'LIKE', "%{$search}%")
            ->orWhere('nip', 'LIKE', "%{$search}%")
            ->get();

        return response()->json($eselon);
    }

    public function report()
    {
        $eselon = Eselon::all();
        $pdf = PDF::loadView('pages/report/report-eselon', array('eselon' => $eselon));
        return $pdf->download('report-eselon.pdf');
    }

    public function reportUser($id)
    {
        $user = Eselon::findOrFail($id);
        $pdf = PDF::loadView('pages.report.report-eselon-user', compact('user'));
        return $pdf->download('report-user-' . $user->nip . '.pdf');
    }


    
}
