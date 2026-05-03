<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function create()
    {
        return view('invoice.create');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'client_name'    => 'required|string',
            'client_email'   => 'nullable|email',
            'client_address' => 'nullable|string',
            'items'          => 'required|array|min:1',
            'items.*.name'   => 'required|string',
            'items.*.qty'    => 'required|numeric|min:1',
            'items.*.price'  => 'required|numeric|min:0',
            'notes'          => 'nullable|string',
            'currency'       => 'required|in:SAR,USD,EUR,',
            'tax_percent'    => 'required|numeric|min:0|max:100',
        ]);

        $items = collect($request->items)->map(fn($i) => [
            'name'  => $i['name'],
            'qty'   => (float) $i['qty'],
            'price' => (float) $i['price'],
            'total' => $i['qty'] * $i['price'],
        ]);

        $subtotal = $items->sum('total');
        $tax      = $subtotal * ($request->tax_percent / 100);

        $data = [
            'invoice' => [
                'number' => 'INV-' . strtoupper(uniqid()),
                'date'   => now()->format('Y-m-d'),
                'due'    => now()->addDays(30)->format('Y-m-d'),
            ],
            'client' => [
                'name'    => $request->client_name,
                'email'   => $request->client_email,
                'address' => $request->client_address,
            ],
            'items'       => $items->toArray(),
            'subtotal'    => $subtotal,
            'tax'         => $tax,
            'tax_percent' => $request->tax_percent,
            'total'       => $subtotal + $tax,
            'currency'    => $request->currency,
            'notes'       => $request->notes,
        ];

        $mpdf = new Mpdf([
            'mode'        => 'utf-8',
            'format'      => 'A4',
            'orientation' => 'P',
            'directionality' => 'rtl', 
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
        ]);

        $html = view('pdf.invoice', $data)->render();

        $mpdf->WriteHTML($html);

        $mpdf->Output('invoice.pdf', 'I');
        exit;
    }
}