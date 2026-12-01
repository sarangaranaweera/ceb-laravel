@extends('layouts.ceb')

@section('title', 'Bill #' . $bill->id)

@section('content')
@php
    $prefill = [
        'item_no' => request('item_no', ''),
        'description' => request('description', ''),
        'unit' => request('unit', ''),
        'rate_per_unit' => request('rate_per_unit', ''),
    ];
    $billTotal = $bill->totalAmount();
@endphp

<div class="bill-edit-page space-y-5 text-base font-semibold text-slate-900">
    {{-- Bill header (compact, same position as original) --}}
    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900">
                    Bill #{{ $bill->id }} — {{ $bill->job_no }} / {{ $bill->place }}
                </h1>
                <p class="mt-1 text-base font-bold text-slate-700">
                    Issue: {{ $bill->issue_no }} · Date: {{ $bill->date->format('Y-m-d') }}
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#025893]/10 px-3 py-1.5 text-xs font-semibold text-[#025893]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                LV bill editor
            </span>
        </div>
    </div>

    {{-- Catalog search: one bar --}}
    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
        <div id="catalog-search-bar">
            <div class="min-w-0 grow" id="catalog-search-wrap">
                <label class="bill-label mb-1 block" for="item-autocomplete">Find catalog item</label>
                <div class="relative w-full max-w-3xl">
                    <input
                        type="search"
                        id="item-autocomplete"
                        autocomplete="off"
                        placeholder="Item no or description — click or Enter to add"
                        class="bill-input bill-input-bar w-full py-2 px-3"
                    >
                    <div id="catalog-suggestions" class="catalog-suggestions hidden" role="listbox" aria-label="Catalog items"></div>
                </div>
            </div>
        </div>
        <div id="catalog-loaded-hint" class="mt-2 hidden rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-base font-bold text-emerald-800"></div>
    </div>

    {{-- Line entry: one bar (auto) --}}
    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <p id="entry-mode-label" class="text-sm font-bold text-slate-600">Catalog mode — rates from item master</p>
            <div class="inline-flex rounded-lg bg-slate-100 p-0.5" role="tablist">
                <button type="button" id="mode-tab-auto" class="rounded-md bg-white px-3 py-1.5 text-sm font-bold text-[#025893] shadow-sm">Auto</button>
                <button type="button" id="mode-tab-manual" class="rounded-md px-3 py-1.5 text-sm font-bold text-slate-600">Manual</button>
            </div>
        </div>

        <div class="overflow-x-auto">
        <form id="auto-form" method="POST" action="{{ route('bills.lines.store', $bill) }}" class="bill-line-grid min-w-[52rem] border-b border-slate-100 pb-4">
            @csrf
            <input type="hidden" name="mode" value="auto">
            <div class="field-item">
                <label class="bill-label mb-0.5">Item</label>
                <input name="item_no" value="{{ $prefill['item_no'] }}" class="bill-input bill-input-bar w-full font-mono font-bold text-[#025893]" placeholder="No">
            </div>
            <div class="field-desc">
                <label class="bill-label mb-0.5">Description</label>
                <input name="description" value="{{ $prefill['description'] }}" required class="bill-input bill-input-bar w-full font-bold">
            </div>
            <div class="field-narrow">
                <label class="bill-label mb-0.5">Unit</label>
                <input name="unit" value="{{ $prefill['unit'] }}" class="bill-input bill-input-bar bill-input-narrow w-full text-center font-bold">
            </div>
            <div class="field-money">
                <label class="bill-label mb-0.5">Rate</label>
                <input name="rate_per_unit" id="auto-rate" type="number" step="0.01" value="{{ $prefill['rate_per_unit'] }}" class="bill-input bill-input-bar bill-input-money w-full text-right font-bold tabular-nums">
            </div>
            <div class="field-narrow">
                <label class="bill-label mb-0.5">Qty</label>
                <input name="qty" id="auto-qty" type="number" value="1" required class="bill-input bill-input-bar bill-input-narrow w-full text-center font-bold tabular-nums">
            </div>
            <div class="field-money">
                <label class="bill-label mb-0.5">Amount</label>
                <input name="amount" id="auto-amount" type="number" step="0.01" required class="bill-input bill-input-bar bill-input-money w-full text-right font-bold tabular-nums">
            </div>
            <div class="field-save flex items-end">
                <button type="submit" class="inline-flex items-center justify-center gap-1 rounded-xl bg-emerald-600 px-4 py-2.5 text-base font-bold text-white shadow-sm hover:bg-emerald-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save
                </button>
            </div>
        </form>

        <form id="manual-form" method="POST" action="{{ route('bills.lines.store', $bill) }}" class="bill-line-grid mt-4 hidden min-w-[52rem] rounded-xl border border-rose-200 bg-rose-50/60 p-2">
            @csrf
            <input type="hidden" name="mode" value="manual">
            <div class="field-item">
                <input name="item_no" class="bill-input bill-input-bar bill-input-manual w-full font-bold" placeholder="Item">
            </div>
            <div class="field-desc">
                <input name="description" required class="bill-input bill-input-bar bill-input-manual w-full font-bold" placeholder="Description">
            </div>
            <div class="field-narrow">
                <input name="unit" class="bill-input bill-input-bar bill-input-manual bill-input-narrow w-full text-center font-bold">
            </div>
            <div class="field-money">
                <input name="rate_per_unit" id="manual-rate" type="number" step="0.01" class="bill-input bill-input-bar bill-input-manual bill-input-money w-full text-right font-bold tabular-nums">
            </div>
            <div class="field-narrow">
                <input name="qty" id="manual-qty" type="number" value="1" required class="bill-input bill-input-bar bill-input-manual bill-input-narrow w-full text-center font-bold tabular-nums">
            </div>
            <div class="field-money">
                <input name="amount" id="manual-amount" type="number" step="0.01" required class="bill-input bill-input-bar bill-input-manual bill-input-money w-full text-right font-bold tabular-nums">
            </div>
            <div class="field-save flex items-end">
                <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2.5 text-base font-bold text-white hover:bg-rose-700">Manual</button>
            </div>
        </form>
        </div>
    </div>

    {{-- Line items table (original flow, modern touch) --}}
    <div class="overflow-x-auto rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
        <table class="bill-lines-table w-full text-left">
            <thead>
                <tr class="border-b border-slate-200 text-sm font-extrabold uppercase tracking-wide text-slate-700">
                    <th class="p-2">Item No</th>
                    <th class="p-2">Description</th>
                    <th class="w-14 p-2">Unit</th>
                    <th class="min-w-[5.5rem] p-2 text-right">Rate</th>
                    <th class="w-14 p-2 text-center">Qty</th>
                    <th class="min-w-[6.5rem] p-2 text-right">Amount</th>
                    <th class="p-2 w-10"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bill->lineItems as $line)
                    <tr class="border-b border-slate-100 bg-sky-50/90 transition hover:bg-sky-100/80">
                        <td class="w-16 p-2.5 font-mono text-sm font-extrabold text-[#025893]">{{ $line->item_no }}</td>
                        <td class="p-2.5 font-bold text-slate-900">{{ $line->description }}</td>
                        <td class="w-14 p-2.5 text-center text-sm font-bold text-slate-700">{{ $line->unit }}</td>
                        <td class="min-w-[5.5rem] p-2.5 text-right font-bold tabular-nums">
                            @if((float) $line->amount == 0)
                            @else
                                {{ number_format($line->rate_per_unit, 2) }}
                            @endif
                        </td>
                        <td class="w-14 p-2.5 text-center font-bold tabular-nums">
                            @if((float) $line->amount != 0)
                                {{ $line->qty }}
                            @endif
                        </td>
                        <td class="min-w-[6.5rem] p-2.5 text-right font-extrabold tabular-nums">
                            @if((float) $line->amount != 0)
                                {{ number_format($line->amount, 2) }}
                            @endif
                        </td>
                        <td class="p-2">
                            <form method="POST" action="{{ route('bills.lines.destroy', [$bill, $line]) }}" onsubmit="return confirm('Delete this line?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded p-1 text-red-500 hover:bg-red-50" title="Delete">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr class="bg-gradient-to-r from-emerald-100 to-green-100 text-lg font-extrabold text-emerald-900">
                    <td colspan="5" class="p-3.5 text-right">TOTAL (Rs.)</td>
                    <td class="p-3.5 text-right tabular-nums">{{ number_format($billTotal, 2) }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>

  {{-- Footer actions (original position) --}}
    <div class="flex flex-wrap items-center gap-4 pb-2">
        <a href="{{ route('bills.print', [$bill, 'type' => 'lv-line']) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-[#025893] px-4 py-2.5 text-base font-bold text-white shadow-sm transition hover:bg-[#014a78]">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            LV LINE PRINT
        </a>
        <a href="{{ route('bills.print', [$bill, 'type' => 'new-service']) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-[#059669] px-4 py-2.5 text-base font-bold text-white shadow-sm transition hover:bg-[#047857]">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            NEW SERVICE PRINT
        </a>
        <a href="{{ route('bills.create') }}" class="rounded-xl border border-[#025893] px-4 py-2.5 text-base font-bold text-[#025893] transition hover:bg-[#025893]/5">Create New Bill</a>
        <a href="{{ route('dashboard') }}" class="text-base font-bold text-slate-700 underline-offset-2 hover:text-[#025893] hover:underline">Main menu</a>
    </div>
</div>

@push('styles')
<style>
    .bill-edit-page .bill-label {
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
    }
    .bill-edit-page .bill-input {
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
        font-size: 1.0625rem;
        font-weight: 700;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .bill-edit-page .bill-input-bar {
        padding: 0.5rem 0.625rem;
    }
    .bill-edit-page .bill-line-grid:not(.hidden) {
        display: grid;
        grid-template-columns:
            minmax(4.25rem, 0.7fr)
            minmax(7rem, 2.4fr)
            3.25rem
            minmax(6.25rem, 1.15fr)
            3.25rem
            minmax(7rem, 1.2fr)
            auto;
        gap: 0.5rem;
        align-items: end;
    }
    .bill-edit-page .bill-line-grid.hidden {
        display: none !important;
    }
    .bill-edit-page .bill-input-narrow {
        padding-left: 0.3rem;
        padding-right: 0.3rem;
        min-width: 0;
    }
    .bill-edit-page .bill-input-money {
        min-width: 6.25rem;
    }
    .bill-edit-page .field-save {
        justify-self: start;
    }
    .bill-edit-page .bill-lines-table {
        font-size: 1.0625rem;
    }
    .bill-edit-page #item-autocomplete {
        font-weight: 700;
    }
    .bill-input:focus {
        outline: none;
        border-color: #025893;
        box-shadow: 0 0 0 2px rgba(2, 88, 147, 0.15);
    }
    .bill-input-manual {
        border-color: #fecdd3;
        background: #fff;
    }
    .catalog-suggestions {
        position: absolute;
        left: 0;
        top: 100%;
        z-index: 40;
        box-sizing: border-box;
        width: 100%;
        margin-top: 4px;
        max-height: 18rem;
        overflow-x: hidden;
        overflow-y: auto;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
        background: #fff;
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.12);
    }
    .catalog-suggestions.is-open { display: block; }
    .catalog-suggestion {
        display: grid;
        grid-template-columns: minmax(4.5rem, auto) 1fr auto;
        gap: 0.5rem 0.75rem;
        align-items: start;
        padding: 0.625rem 0.75rem;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        border-left: 3px solid transparent;
        text-align: left;
        transition: background-color 0.12s ease, border-color 0.12s ease, color 0.12s ease;
    }
    .catalog-suggestion:last-child { border-bottom: 0; }
    .catalog-suggestion:hover {
        background: #c5dff0;
        border-left-color: #025893;
    }
    .catalog-suggestion.is-active {
        background: #025893;
        border-left-color: #013a5f;
        box-shadow: inset 0 0 0 1px #024577;
    }
    .bill-edit-page .catalog-suggestion:hover .catalog-suggestion-code {
        color: #013a5f;
    }
    .bill-edit-page .catalog-suggestion:hover .catalog-suggestion-desc {
        color: #0f172a;
    }
    .bill-edit-page .catalog-suggestion:hover .catalog-suggestion-meta {
        color: #334155;
    }
    .bill-edit-page .catalog-suggestion.is-active .catalog-suggestion-code,
    .bill-edit-page .catalog-suggestion.is-active .catalog-suggestion-desc,
    .bill-edit-page .catalog-suggestion.is-active .catalog-suggestion-meta {
        color: #fff;
    }
    .bill-edit-page .catalog-suggestion.is-active .catalog-suggestion-meta strong {
        color: #bfdbfe;
    }
    .bill-edit-page .catalog-suggestion-code {
        font-family: ui-monospace, monospace;
        font-size: 0.875rem;
        font-weight: 800;
        color: #025893;
    }
    .bill-edit-page .catalog-suggestion-desc {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.35;
    }
    .bill-edit-page .catalog-suggestion-meta {
        font-size: 0.8125rem;
        font-weight: 700;
        color: #64748b;
        white-space: nowrap;
        text-align: right;
    }
    .bill-edit-page .catalog-suggestions-empty {
        padding: 1rem;
        text-align: center;
        font-size: 0.9375rem;
        font-weight: 700;
        color: #64748b;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const autoUrl = @json(route('item-descriptions.autocomplete'));
    const input = document.getElementById('item-autocomplete');
    const panel = document.getElementById('catalog-suggestions');
    const wrap = document.getElementById('catalog-search-wrap');
    const loadedHint = document.getElementById('catalog-loaded-hint');
    const autoForm = document.getElementById('auto-form');
    const manualForm = document.getElementById('manual-form');
    const tabAuto = document.getElementById('mode-tab-auto');
    const tabManual = document.getElementById('mode-tab-manual');
    const modeLabel = document.getElementById('entry-mode-label');
    let timer;
    let items = [];
    let activeIndex = -1;

    function setEntryMode(mode) {
        const isManual = mode === 'manual';
        autoForm?.classList.toggle('hidden', isManual);
        manualForm?.classList.toggle('hidden', !isManual);
        tabAuto?.classList.toggle('bg-white', !isManual);
        tabAuto?.classList.toggle('shadow-sm', !isManual);
        tabAuto?.classList.toggle('font-semibold', !isManual);
        tabAuto?.classList.toggle('text-[#025893]', !isManual);
        tabAuto?.classList.toggle('text-slate-600', isManual);
        tabManual?.classList.toggle('bg-white', isManual);
        tabManual?.classList.toggle('shadow-sm', isManual);
        tabManual?.classList.toggle('font-semibold', isManual);
        tabManual?.classList.toggle('text-rose-700', isManual);
        tabManual?.classList.toggle('text-slate-600', !isManual);
        if (modeLabel) {
            modeLabel.textContent = isManual
                ? 'Manual mode — enter item details yourself'
                : 'Catalog mode — rates from item master';
        }
    }

    tabAuto?.addEventListener('click', () => setEntryMode('auto'));
    tabManual?.addEventListener('click', () => setEntryMode('manual'));

    function escapeHtml(text) {
        const d = document.createElement('div');
        d.textContent = text;
        return d.innerHTML;
    }

    function openPanel() {
        panel.classList.remove('hidden');
        panel.classList.add('is-open');
    }

    function closePanel() {
        panel.classList.add('hidden');
        panel.classList.remove('is-open');
        activeIndex = -1;
    }

    function showHint(html) {
        loadedHint.innerHTML = html;
        loadedHint.classList.remove('hidden');
    }

    function hideHint() {
        loadedHint.classList.add('hidden');
    }

    function renderSuggestions(rows) {
        items = rows;
        activeIndex = -1;
        if (!rows.length) {
            panel.innerHTML = '<div class="catalog-suggestions-empty">No catalog items match your search.</div>';
            openPanel();
            return;
        }
        panel.innerHTML = rows.map((row, i) => (
            '<button type="button" class="catalog-suggestion w-full" role="option" data-index="' + i + '">' +
                '<span class="catalog-suggestion-code">' + escapeHtml(row.item_no) + '</span>' +
                '<span class="catalog-suggestion-desc">' + escapeHtml(row.description) + '</span>' +
                '<span class="catalog-suggestion-meta">' + escapeHtml(row.unit || '—') +
                    '<br><strong>Rs ' + escapeHtml(row.rate_per_unit) + '</strong></span>' +
            '</button>'
        )).join('');
        openPanel();
    }

    function setActive(index) {
        panel.querySelectorAll('.catalog-suggestion').forEach((btn, i) => btn.classList.toggle('is-active', i === index));
        activeIndex = index;
        panel.querySelectorAll('.catalog-suggestion')[index]?.scrollIntoView({ block: 'nearest' });
    }

    function fillLineForm(item) {
        const target = manualForm && !manualForm.classList.contains('hidden') ? manualForm : autoForm;
        target.querySelector('[name="item_no"]').value = item.item_no;
        target.querySelector('[name="description"]').value = item.description;
        target.querySelector('[name="unit"]').value = item.unit || '';
        target.querySelector('[name="rate_per_unit"]').value = item.rate_per_unit;
        input.value = item.item_no + ' — ' + item.description;
        closePanel();
        showHint('<strong>✓ Loaded</strong> ' + escapeHtml(item.item_no) + ' — adjust qty and save.');
        autoForm?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        const qty = document.getElementById('auto-qty');
        if (qty && manualForm?.classList.contains('hidden')) {
            qty.focus();
            qty.select();
        }
        document.getElementById('auto-qty')?.dispatchEvent(new Event('input'));
    }

    function fetchSuggestions(term) {
        fetch(autoUrl + '?term=' + encodeURIComponent(term), { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(renderSuggestions)
            .catch(() => {
                panel.innerHTML = '<div class="catalog-suggestions-empty">Could not load catalog. Try again.</div>';
                openPanel();
            });
    }

    if (input && panel) {
        input.addEventListener('input', function () {
            clearTimeout(timer);
            hideHint();
            timer = setTimeout(() => fetchSuggestions(this.value.trim()), 220);
        });

        input.addEventListener('focus', function () {
            if (!panel.classList.contains('is-open')) {
                fetchSuggestions(this.value.trim());
            }
        });

        input.addEventListener('keydown', function (e) {
            if (!panel.classList.contains('is-open') || !items.length) {
                return;
            }
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                setActive(activeIndex < 0 ? 0 : Math.min(activeIndex + 1, items.length - 1));
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                setActive(activeIndex <= 0 ? 0 : activeIndex - 1);
            } else if (e.key === 'Enter' && items.length) {
                e.preventDefault();
                fillLineForm(activeIndex >= 0 ? items[activeIndex] : items[0]);
            } else if (e.key === 'Escape') {
                closePanel();
            }
        });

        panel.addEventListener('mouseover', function (e) {
            const btn = e.target.closest('.catalog-suggestion');
            if (!btn) return;
            const idx = parseInt(btn.dataset.index, 10);
            if (!Number.isNaN(idx)) {
                setActive(idx);
            }
        });

        panel.addEventListener('click', function (e) {
            const btn = e.target.closest('.catalog-suggestion');
            if (!btn) return;
            const idx = parseInt(btn.dataset.index, 10);
            if (!Number.isNaN(idx) && items[idx]) {
                fillLineForm(items[idx]);
            }
        });

        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) {
                closePanel();
            }
        });
    }

    function bindAmount(qtyId, rateId, amountId) {
        const qty = document.getElementById(qtyId);
        const rate = document.getElementById(rateId);
        const amount = document.getElementById(amountId);
        if (!qty || !rate || !amount) return;
        const calc = () => {
            amount.value = (parseFloat(qty.value) * parseFloat(rate.value) || 0).toFixed(2);
        };
        qty.addEventListener('input', calc);
        rate.addEventListener('input', calc);
        amount.addEventListener('focus', calc);
    }
    bindAmount('auto-qty', 'auto-rate', 'auto-amount');
    bindAmount('manual-qty', 'manual-rate', 'manual-amount');

    setEntryMode('auto');
});
</script>
@endpush
@endsection