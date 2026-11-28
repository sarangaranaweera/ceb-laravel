<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemDescriptionRequest;
use App\Models\ItemDescription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemDescriptionController extends Controller
{
    public function index(): View
    {
        return view('item-descriptions.index');
    }

    public function data(): JsonResponse
    {
        $items = ItemDescription::query()
            ->orderBy('item_no')
            ->get()
            ->map(fn (ItemDescription $item) => [
                'ITEM_NO' => $item->item_no,
                'DESCRIPTION' => $item->description,
                'UNIT' => $item->unit,
                'RATE_PER_UNIT' => number_format((float) $item->rate_per_unit, 2, '.', ''),
            ]);

        return response()->json(['data' => $items]);
    }

    public function autocomplete(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('term', ''));

        $query = ItemDescription::query()->orderBy('item_no');

        if ($term !== '') {
            $query->where(function ($builder) use ($term) {
                $builder
                    ->where('item_no', 'like', '%'.$term.'%')
                    ->orWhere('description', 'like', '%'.$term.'%');
            });
        }

        $limit = $term === '' ? 30 : 25;

        $results = $query
            ->limit($limit)
            ->get()
            ->map(fn (ItemDescription $item) => [
                'item_no' => $item->item_no,
                'description' => $item->description,
                'unit' => $item->unit,
                'rate_per_unit' => number_format((float) $item->rate_per_unit, 2, '.', ''),
            ]);

        return response()->json($results);
    }

    public function create(): View
    {
        return view('item-descriptions.create');
    }

    public function store(StoreItemDescriptionRequest $request): RedirectResponse
    {
        ItemDescription::create([
            'item_no' => $request->input('item_no'),
            'description' => $request->input('description'),
            'unit' => $request->input('unit', 'No'),
            'rate_per_unit' => $request->input('rate_per_unit'),
        ]);

        return redirect()
            ->route('item-descriptions.index')
            ->with('success', 'Item added to catalog.');
    }

    public function edit(string $itemNo): View
    {
        $item = ItemDescription::findOrFail($itemNo);

        return view('item-descriptions.edit', compact('item'));
    }

    public function update(StoreItemDescriptionRequest $request, string $itemNo): RedirectResponse
    {
        $item = ItemDescription::findOrFail($itemNo);

        $item->update([
            'description' => $request->input('description'),
            'unit' => $request->input('unit', 'No'),
            'rate_per_unit' => $request->input('rate_per_unit'),
        ]);

        return redirect()
            ->route('item-descriptions.index')
            ->with('success', 'Item updated.');
    }
}