<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    // 📄 EXPORT PDF DES VENTES
    public function salesPdf()
    {
        $sales = Sale::with('client', 'user')->latest()->get();

        $pdf = Pdf::loadView('exports.sales_pdf', compact('sales'));

        return $pdf->download('liste-ventes.pdf');
    }
}