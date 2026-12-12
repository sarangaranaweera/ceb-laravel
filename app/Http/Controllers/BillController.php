<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillRequest;
use App\Models\Bill;
use App\Support\BillDocumentData;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BillController extends Controller
{
    public function create(): View
    {
        return view('bills.create');
    }

    public function store(StoreBillRequest $request): RedirectResponse
    {
        $bill = Bill::create([
            'job_no' => $request->input('job_number'),
            'place' => $request->input('place'),
            'bill_no' => $request->input('bill_no'),
            'issue_no' => $request->input('issue_no'),
            'date' => $request->input('date'),
            'complete_date' => $request->input('completed_date'),
        ]);

        return redirect()->route('bills.edit', $bill);
    }

    public function edit(Bill $bill): View
    {
        $bill->load('lineItems');

        return view('bills.edit', compact('bill'));
    }

    public function print(Bill $bill): RedirectResponse
    {
        return redirect()->route('bills.pdf', [
            'bill' => $bill,
            'type' => request()->query('type', 'lv-line'),
        ]);
    }

    public function pdf(Bill $bill): Response
    {
        $printType = BillDocumentData::normalizePrintType(request()->query('type'));
        $data = BillDocumentData::forBill($bill, $printType);
        $filename = BillDocumentData::downloadFilename($bill, $printType);

        return Pdf::loadView('bills.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->stream($filename);
    }

    public function lookup(Bill $bill): RedirectResponse
    {
        $term = trim((string) (request()->query('item_no') ?: request()->query('description')));

        if ($term === '') {
            return redirect()->route('bills.edit', $bill);
        }

        $item = \App\Models\ItemDescription::query()
            ->where('item_no', $term)
            ->first();

        if (! $item) {
            $item = \App\Models\ItemDescription::query()
                ->where('item_no', 'like', '%'.$term.'%')
                ->orWhere('description', 'like', '%'.$term.'%')
                ->orderBy('item_no')
                ->first();
        }

        if (! $item) {
            return redirect()
                ->route('bills.edit', $bill)
                ->with('error', 'No catalog item found for that description or item number.');
        }

        return redirect()->route('bills.edit', [
            'bill' => $bill,
            'item_no' => $item->item_no,
            'description' => $item->description,
            'unit' => $item->unit,
            'rate_per_unit' => $item->rate_per_unit,
        ]);
    }
}