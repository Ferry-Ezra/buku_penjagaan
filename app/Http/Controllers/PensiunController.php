<?php

namespace App\Http\Controllers;

use App\Models\Eselon;
use App\Models\Pensiun;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PensiunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pensiun = Pensiun::all();
        $eselon = Eselon::all();
        return view('pages.admin.penjagaan.pensiun.pensiun', compact('pensiun', 'eselon'));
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
        // dd($request->all());
        $request->validate([
            'eselonId' => 'required',
            'sk_pensiun' => 'required',
            'keterangan' => 'required'
        ]);

        $filePath = null;
        if ($request->hasFile('sk_pensiun')) {
            $file = $request->file('sk_pensiun');
            $fileName = $file->getClientOriginalName();
            $destinationPath = public_path('sk_pensiun');
            $file->move($destinationPath, $fileName);
            $filePath = 'sk_pensiun/' . $fileName;
        }

        // Ambil data Eselon berdasarkan ID
        $eselon = Eselon::findOrFail($request->eselonId);

        try {
            Pensiun::create([
                'eselonId' => $request->eselonId,
                'esselon' => $eselon->nama, // Mengambil nama eselon otomatis
                'golongan' => $eselon->golongan, // Mengambil golongan otomatis
                'tanggal_pensiun' => $eselon->tanggal_pensiun, // Mengambil tanggal pensiun otomatis
                'sk_pensiun' => $filePath,
                'keterangan' => $request->keterangan
            ]);

            return redirect()->route('pensiun')->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('pensiun')->with('error', 'Data gagal ditambahkan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pensiun $pensiun)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pensiun $pensiun)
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
            'sk_pensiun' => 'required',
            'keterangan' => 'required'
        ]);

        $pensiun = Pensiun::findOrFail($id);
        $filePath = $pensiun->sk_pensiun;

        if ($request->hasFile('sk_pensiun')) {
            $file = $request->file('sk_pensiun');
            $fileName = $file->getClientOriginalName();
            $destinationPath = public_path('sk_pensiun');

            if ($pensiun->sk_pensiun && file_exists(public_path($pensiun->sk_pensiun))) {
                unlink(public_path($pensiun->sk_pensiun));
            }

            $file->move($destinationPath, $fileName);
            $filePath = 'sk_pensiun/' . $fileName;
        }

        // Ambil data Eselon berdasarkan ID
        $eselon = Eselon::findOrFail($request->eselonId);

        try {
            $pensiun->update([
                'eselonId' => $request->eselonId,
                'esselon' => $eselon->nama,
                'golongan' => $eselon->golongan,
                'tanggal_pensiun' => $eselon->tanggal_pensiun,
                'sk_pensiun' => $filePath,
                'keterangan' => $request->keterangan
            ]);

            return redirect()->route('pensiun')->with('success', 'Data berhasil diubah');
        } catch (\Exception $e) {
            return redirect()->route('pensiun')->with('error', 'Data gagal diubah: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            Pensiun::find($id)->delete();
            return redirect()->route('pensiun')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('pensiun')->with('error', 'Data gagal dihapus');
        }
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $pensiun = Pensiun::with('eselon')
            ->whereHas('eselon', function ($query) use ($search) {
                $query->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%");
            })
            ->get();

        return response()->json($pensiun);
    }

    public function report()
    {
        $pensiun = Pensiun::all();
        $pdf = PDF::loadView('pages/report/report-pensiun', array('pensiun' => $pensiun));
        return $pdf->download('report-pensiun.pdf');
    }

    public function reportUser($id)
    {
        $pensiun = Pensiun::findOrFail($id);

        $pdf = PDF::loadView('pages.report.report-pensiun-user', compact('pensiun'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('report-pensiun-user' . $pensiun->id . '.pdf');
    }

}


