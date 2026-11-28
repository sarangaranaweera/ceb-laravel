<?php

namespace App\Console\Commands;

use App\Models\Bill;
use App\Models\BillLineItem;
use App\Models\ItemDescription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImportLegacyCebData extends Command
{
    protected $signature = 'ceb:import-legacy
                            {--skip-bills : Only import item catalog}
                            {--user-id= : User ID to assign imported bills to}';

    protected $description = 'Import data from the legacy cebnew MySQL database';

    public function handle(): int
    {
        try {
            DB::connection('legacy')->getPdo();
        } catch (\Throwable $e) {
            $this->error('Cannot connect to legacy database: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->importItemDescriptions();

        if (! $this->option('skip-bills')) {
            $this->importBills();
        }

        $this->info('Legacy import finished.');

        return self::SUCCESS;
    }

    protected function importItemDescriptions(): void
    {
        if (! Schema::connection('legacy')->hasTable('item_description')) {
            $this->warn('Legacy table item_description not found.');

            return;
        }

        $rows = DB::connection('legacy')->table('item_description')->get();
        $count = 0;

        foreach ($rows as $row) {
            ItemDescription::updateOrCreate(
                ['item_no' => $row->ITEM_NO],
                [
                    'description' => $row->DESCRIPTION,
                    'unit' => $row->UNIT ?: 'No',
                    'rate_per_unit' => $row->RATE_PER_UNIT,
                ]
            );
            $count++;
        }

        $this->info("Imported {$count} item descriptions.");
    }

    protected function importBills(): void
    {
        if (! Schema::connection('legacy')->hasTable('master_bill_info')) {
            $this->warn('Legacy table master_bill_info not found.');

            return;
        }

        $userId = $this->option('user-id') ?? DB::table('users')->orderBy('id')->value('id');

        if (! $userId) {
            $this->error('No user exists to assign bills to. Create a user or pass --user-id=');

            return;
        }

        $bills = DB::connection('legacy')->table('master_bill_info')->get();
        $billCount = 0;
        $lineCount = 0;

        foreach ($bills as $legacyBill) {
            $bill = Bill::withoutGlobalScope('ownedByUser')->create([
                'user_id' => $userId,
                'job_no' => $legacyBill->job_no,
                'place' => $legacyBill->place,
                'bill_no' => $legacyBill->bill_no ?: null,
                'issue_no' => $legacyBill->issue_no,
                'date' => $this->normalizeDate($legacyBill->date),
                'complete_date' => $this->normalizeDate($legacyBill->complete_date),
            ]);
            $billCount++;

            $lines = DB::connection('legacy')
                ->table('item_list')
                ->where('id', $legacyBill->id)
                ->get();

            foreach ($lines as $line) {
                BillLineItem::withoutGlobalScope('ownedByUser')->create([
                    'bill_id' => $bill->id,
                    'item_no' => $line->item_no,
                    'description' => $line->description,
                    'unit' => $line->unit,
                    'rate_per_unit' => $line->rate_per_unit,
                    'qty' => $line->qty,
                    'amount' => $line->amount,
                ]);
                $lineCount++;
            }
        }

        $this->info("Imported {$billCount} bills and {$lineCount} line items.");
    }

    protected function normalizeDate(?string $value): string
    {
        if (! $value || $value === '0000-00-00') {
            return now()->toDateString();
        }

        return $value;
    }
}