<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Gaji;
use App\Models\Pangkat;
use App\Models\Pensiun;
use App\Models\Notifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perPage = request()->input('per_page', 10);

        $data = [
            'cuti' => Cuti::count(),
            'pangkat' => Pangkat::count(),
            'pensiun' => Pensiun::count(),
            'gaji' => Gaji::count(),       
            'notifications' => Notifications::orderBy('created_at', 'desc')->paginate($perPage),
        ];
        return view('pages.dashboard.dashboard', compact('data'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
