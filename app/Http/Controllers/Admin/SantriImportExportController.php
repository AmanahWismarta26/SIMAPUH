<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Santri;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SantriExport;
use App\Imports\SantriImport;
use Illuminate\Support\Facades\Storage;
use App\Exports\SantriTemplateExport;

class SantriImportExportController extends Controller
{
    public function export(Kelas $kelas)
    {
        return Excel::download(new SantriExport($kelas), 'santri_kelas_'.$kelas->nama_kelas.'.xlsx');
    }

    public function import(Request $request, Kelas $kelas)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new SantriImport($kelas), $request->file('file'));

        return back()->with('success', 'Data santri berhasil diimpor!');
    }
public function template()
{
    return Excel::download(new SantriTemplateExport, 'template_import_santri.xlsx');
}

}
