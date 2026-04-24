<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\DetailLoginUntukDiIsiUC;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index()
    {
        $data = DetailLoginUntukDiIsiUC::orderBy('created_at', 'desc')->get();
        return view('pagesuperadmin.data_buat_ditopupkan.index', compact('data'));
    }

    public function destroy($id)
    {
        DetailLoginUntukDiIsiUC::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
