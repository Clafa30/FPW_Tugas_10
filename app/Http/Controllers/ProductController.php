<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Html;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Exports\ProductsPdfExport;
use App\Exports\ProductsPngExport;

class ProductController extends Controller
{
    // menampilkan semua item
    public function index()
    {
        $data = Product::all();
        return view("master-data.product-master.index-product", compact('data'));
    }

    // buat produk
    public function create()
    {
        return view("master-data.product-master.create-product");
    }

    // store item ke db
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer',
            'producer' => 'required|string|max:255',
        ]);

        Product::create($validated);
        return redirect()->back()->with('success', 'Product created successfully!');
    }

    // detail produk
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.product-detail', compact('product'));
    }

    // edit produk
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    // update produk
    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    // delete produk
    public function destroy(string $id)
    {
        try {
            Product::findOrFail($id)->delete();
            return redirect()->back()->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    // export ke excel
    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }

    // export ke pdf
    public function exportPdfDirect()
    {
        return (new ProductsPdfExport())->download();
    }

    // export ke png
    public function exportPngDirect()
    {
        return (new ProductsPngExport())->download();
    }
}
