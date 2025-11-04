<?php

namespace App\Exports;

use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class ProductsPngExport
{
    public function download()
    {
        $products = Product::all();
        $admin = Auth::user()->name ?? 'Administrator';
        $date = now()->format('d F Y - H:i');

        $html = View::make('Exports.products_pdf', compact('products', 'admin', 'date'))->render();

        $outputPath = storage_path('app/public/product_report.png');

        Browsershot::html($html)
            ->setNodeBinary('C:/Program Files/nodejs/node.exe')
            ->setIncludePath('C:/Program Files/nodejs')
            ->setScreenshotType('png')
            ->windowSize(1280, 720)
            ->waitUntilNetworkIdle()
            ->save($outputPath);

        return response()->download($outputPath)->deleteFileAfterSend(true);
    }
}
