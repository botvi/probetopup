<?php

namespace App\Http\Controllers\user;

use App\Models\DetailLoginUntukDiIsiUC;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class DetailLoginUntukDiIsiUCController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        DetailLoginUntukDiIsiUC::create([
            'data' => $request->all_data
        ]);

        return response()->json(['message' => 'Data berhasil disimpan']);
    }

    /**
     * Display the specified resource.
     */
    public function show(DetailLoginUntukDiIsiUC $detailLoginUntukDiIsiUC)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DetailLoginUntukDiIsiUC $detailLoginUntukDiIsiUC)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetailLoginUntukDiIsiUC $detailLoginUntukDiIsiUC)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailLoginUntukDiIsiUC $detailLoginUntukDiIsiUC)
    {
        //
    }
}
