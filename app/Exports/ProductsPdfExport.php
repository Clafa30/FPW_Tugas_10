<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use Dompdf\Options;

class ProductsPdfExport
{
    public function download()
    {
        $products = Product::all();
        $admin = Auth::user()->name ?? 'Administrator';
        $date = now()->format('d F Y - H:i');

        $html = view('Exports.products_pdf', compact('products', 'admin', 'date'))->render();

        // 🔧 Tambahkan konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', public_path()); // izinkan akses folder public/

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $pdfPath = storage_path('app/public/product_report.pdf');
        file_put_contents($pdfPath, $dompdf->output());

        return response()->download($pdfPath)->deleteFileAfterSend(true);
    }
}

