<?php
namespace App\Http\Controllers;

use App\Imports\ProductsImport;
use App\Imports\SalesImport;
use App\Imports\StockImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function index() {
        return view('import.index');
    }

    public function importProducts(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,xlsx,xls|max:5120']);
        Excel::import(new ProductsImport(Auth::user()->store_id), $request->file('file'));
        return back()->with('success', __('messages.import_products_ok'));
    }

    public function importSales(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,xlsx,xls|max:5120']);
        Excel::import(new SalesImport(Auth::user()->store_id), $request->file('file'));
        return back()->with('success', __('messages.import_sales_ok'));
    }

    public function importStock(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,xlsx,xls|max:5120']);
        Excel::import(new StockImport(Auth::user()->store_id), $request->file('file'));
        return back()->with('success', __('messages.import_stock_ok'));
    }

    public function downloadTemplate(string $type)
    {
        $files = [
            'products' => 'template_produits.csv',
            'sales'    => 'template_ventes.csv',
            'stock'    => 'template_stock.csv',
        ];
        abort_unless(isset($files[$type]), 404);
        return response()->download(public_path('templates/' . $files[$type]));
    }
}
