<?php

namespace App\Http\Controllers;

use App\Models\Production;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan sudah install dompdf

class ProductionController extends Controller
{
    // Menampilkan daftar semua tag
    public function index()
    {
        $tags = Production::latest()->get();
        return view('production.index', compact('tags'));
    }

    // Menampilkan halaman cetak di browser (menggunakan fitur Print browser)
    public function print($id)
    {
        $tag = Production::findOrFail($id);
        $qrData = json_encode([
            'code'  => $tag->item_code,
            'batch' => $tag->batch_number,
            'date'  => $tag->production_date
        ]);

        return view('production.print', compact('tag', 'qrData'));
    }

    // Mengunduh tag dalam bentuk file PDF
    public function download($id)
    {
        $tag = Production::findOrFail($id);
        $qrData = json_encode([
            'code'  => $tag->item_code,
            'batch' => $tag->batch_number,
            'date'  => $tag->production_date
        ]);

        // Merender view production.print menjadi PDF
        $pdf = Pdf::loadView('production.print', compact('tag', 'qrData'));
        
        // Mengunduh dengan nama file unik
        return $pdf->download('Tag-' . $tag->item_code . '.pdf');
    }
}