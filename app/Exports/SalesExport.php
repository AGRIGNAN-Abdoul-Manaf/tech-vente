<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Sale::with('client', 'user')->get()->map(function ($sale) {
            return [
                'Facture' => $sale->invoice_number,
                'Client' => $sale->client->name ?? '',
                'Vendeur' => $sale->user->name ?? '',
                'Total' => $sale->total_amount,
                'Date' => $sale->created_at->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Facture',
            'Client',
            'Vendeur',
            'Total',
            'Date'
        ];
    }
}