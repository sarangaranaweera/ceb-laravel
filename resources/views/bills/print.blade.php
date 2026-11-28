@php
    $lineCount = $bill->lineItems->count();
    if ($lineCount > 38) {
        $tableSize = '6.5pt';
        $cellPadding = '0.6px 2px';
        $metaSize = '8.5pt';
        $titleSize = '11pt';
        $subTitleSize = '8.5pt';
        $footerSize = '7pt';
    } elseif ($lineCount > 28) {
        $tableSize = '7.5pt';
        $cellPadding = '1px 2px';
        $metaSize = '9pt';
        $titleSize = '12pt';
        $subTitleSize = '9pt';
        $footerSize = '7.5pt';
    } else {
        $tableSize = '8.5pt';
        $cellPadding = '1.5px 3px';
        $metaSize = '9.5pt';
        $titleSize = '13pt';
        $subTitleSize = '9.5pt';
        $footerSize = '8pt';
    }

    $completedYear = $bill->complete_date->format('Y');
    $receivedFmt = $bill->date->format('Y / m / d');
    $completedFmt = $bill->complete_date->format('Y / m / d');
    $totalAmount = $bill->totalAmount();

    $splitRsCents = static function (float $amount): array {
        $amount = round($amount, 2);
        $rupees = (int) floor($amount);
        $cents = (int) round(($amount - $rupees) * 100);

        if ($cents === 100) {
            $rupees++;
            $cents = 0;
        }

        return [number_format($rupees, 0, '.', ','), str_pad((string) $cents, 2, '0', STR_PAD_LEFT)];
    };

    [$totalRs, $totalCents] = $splitRsCents($totalAmount);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>LV Line Bill #{{ $bill->id }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 7mm 8mm;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            background: #fff;
        }

        .sheet {
            width: 194mm;
            min-height: 281mm;
            max-height: 281mm;
            margin: 0 auto;
            padding: 0;
            overflow: hidden;
            page-break-inside: avoid;
            page-break-after: avoid;
        }

        .header-top {
            display: table;
            width: 100%;
            margin-bottom: 2mm;
        }

        .header-top .logo {
            display: table-cell;
            width: 22mm;
            vertical-align: top;
        }

        .header-top .logo img {
            width: 20mm;
            height: auto;
        }

        .header-top .titles {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            padding-right: 22mm;
        }

        .title-main {
            font-size: {{ $titleSize }};
            font-weight: bold;
            letter-spacing: 0.02em;
            margin: 0 0 1mm;
        }

        .title-sub {
            font-size: {{ $subTitleSize }};
            font-weight: bold;
            margin: 0;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2mm;
            font-size: {{ $metaSize }};
            line-height: 1.35;
        }

        .meta td {
            padding: 0.6mm 1mm;
            vertical-align: top;
        }

        .meta .label {
            white-space: nowrap;
            width: 52%;
        }

        .meta .value {
            font-weight: bold;
        }

        .meta .dates-row td {
            padding-top: 1mm;
        }

        .meta .date-right {
            text-align: right;
            white-space: nowrap;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: {{ $tableSize }};
        }

        .items th,
        .items td {
            border: 1px solid #000;
            padding: {{ $cellPadding }};
            vertical-align: middle;
        }

        .items th {
            font-weight: bold;
            text-align: center;
            line-height: 1.2;
        }

        .items th.amount-rs-header {
            border-bottom: 1px solid #000;
        }

        .items td.claim-cent,
        .items th.col-cert-cent {
            border-left: 1px solid #000;
        }

        .col-sn { width: 5%; }
        .col-item { width: 7%; }
        .col-desc { width: 26%; }
        .col-rate { width: 9%; }
        .col-qty { width: 6%; }
        .col-claim-rs { width: 8%; }
        .col-claim-cent { width: 4%; }
        .col-cert-qty { width: 7%; }
        .col-cert-rs { width: 8%; }
        .col-cert-cent { width: 4%; }

        .items td.desc {
            text-align: left;
        }

        .items td.num {
            text-align: right;
        }

        .items td.center {
            text-align: center;
        }

        .items tr.total td {
            font-weight: bold;
            text-align: center;
        }

        .items tr.total .total-label {
            text-align: center;
            letter-spacing: 0.05em;
        }

        .items tr.total .total-amount {
            text-align: right;
        }

        .signatures {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3mm;
            font-size: {{ $footerSize }};
        }

        .signatures td {
            width: 20%;
            vertical-align: top;
            text-align: center;
            padding: 0 1mm;
        }

        .signatures .role {
            font-weight: bold;
            margin-bottom: 7mm;
        }

        .signatures .line {
            border-bottom: 1px dotted #000;
            height: 6mm;
            margin-bottom: 1mm;
        }

        .signatures .title {
            font-weight: bold;
            min-height: 4mm;
        }

        .signatures .date {
            margin-top: 1mm;
            white-space: nowrap;
        }

        @media print {
            html, body {
                width: 210mm;
                height: 297mm;
            }

            .sheet {
                margin: 0;
            }
        }

        @media screen {
            body {
                background: #e5e5e5;
                padding: 8px;
            }

            .sheet {
                background: #fff;
                box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="sheet">
        <div class="header-top">
            <div class="logo">
                <img src="{{ asset('images/ceb.jpg') }}" alt="EDL" onerror="this.style.display='none'">
            </div>
            <div class="titles">
                <p class="title-main">LV LINE MAINTENANCE/AUGMENTATION BILL</p>
                <p class="title-sub">Electricity Distribution Lanka (Private) – Area Chief Electrical Engineers Office - Matara</p>
            </div>
        </div>

        <table class="meta">
            <tr>
                <td class="label">Consumer Service Center Name</td>
                <td class="value">: {{ $user->service_center ?? '…………………………' }}</td>
            </tr>
            <tr>
                <td class="label">Contractor Name</td>
                <td class="value">: {{ $user->name }}</td>
            </tr>
            <tr>
                <td class="label">Contractor Address</td>
                <td class="value">: {{ $user->address ?? '…………………………………………………………' }}</td>
            </tr>
            <tr>
                <td class="label">Consumer Name &amp; Address</td>
                <td class="value">: {{ $bill->place ?: '………………………………………………………………………………' }}</td>
            </tr>
            <tr>
                <td class="label">Job Number</td>
                <td class="value">: {{ $bill->job_no }}@if($bill->issue_no) / {{ $bill->issue_no }}@endif</td>
            </tr>
            <tr class="dates-row">
                <td class="label">Job Received Date</td>
                <td>
                    <table style="width:100%; border-collapse:collapse; font-size:inherit;">
                        <tr>
                            <td class="value" style="padding:0;">: {{ $receivedFmt }}</td>
                            <td class="date-right">
                                <span style="font-weight:normal;">Job Completed Date</span>
                                <span class="value">: {{ $completedFmt }}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th rowspan="2" class="col-sn">S/N</th>
                    <th rowspan="2" class="col-item">Item No</th>
                    <th rowspan="2" class="col-desc">Description of Work</th>
                    <th rowspan="2" class="col-rate">2025 Rate<br>From<br>(2025.08.01)</th>
                    <th colspan="3">Contractor's Claim</th>
                    <th rowspan="2" class="col-cert-qty">Certified<br>Qty</th>
                    <th colspan="2">Amount (Rs)</th>
                </tr>
                <tr>
                    <th class="col-qty">Qty</th>
                    <th colspan="2" class="amount-rs-header">Amount<br>Rs.</th>
                    <th class="col-cert-rs"></th>
                    <th class="col-cert-cent"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bill->lineItems as $index => $line)
                    @php
                        $hasAmount = (float) $line->amount != 0;
                        $desc = $line->description;
                        if ($line->unit && ! str_contains(strtolower($desc), strtolower($line->unit))) {
                            $desc .= ' … '.$line->unit;
                        }
                        [$claimRs, $claimCents] = $splitRsCents((float) $line->amount);
                    @endphp
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td class="center">{{ $line->item_no }}</td>
                        <td class="desc">{{ $desc }}</td>
                        @if ($hasAmount)
                            <td class="num">{{ number_format($line->rate_per_unit, 2, '.', ',') }}</td>
                            <td class="center">{{ $line->qty }}</td>
                            <td class="num claim-rs">{{ $claimRs }}</td>
                            <td class="center claim-cent">{{ $claimCents }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        @else
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        @endif
                    </tr>
                @endforeach
                <tr class="total">
                    <td></td>
                    <td></td>
                    <td colspan="3" class="total-label">TOTAL</td>
                    <td class="total-amount claim-rs">{{ $totalRs }}</td>
                    <td class="center claim-cent">{{ $totalCents }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <table class="signatures">
            <tr>
                <td>
                    <div class="role">Prepared by</div>
                    <div class="line"></div>
                    <div class="title">Contractor</div>
                    <div class="date">{{ $completedYear }} / &nbsp;&nbsp; / &nbsp;&nbsp;</div>
                </td>
                <td>
                    <div class="role">Supervised by</div>
                    <div class="line"></div>
                    <div class="title">Linesmen</div>
                    <div class="date">{{ $completedYear }} / &nbsp;&nbsp; / &nbsp;&nbsp;</div>
                </td>
                <td>
                    <div class="role">Recommended by</div>
                    <div class="line"></div>
                    <div class="title">E.S (C.S.C)</div>
                    <div class="date">{{ $completedYear }} / &nbsp;&nbsp; / &nbsp;&nbsp;</div>
                </td>
                <td>
                    <div class="role">Check by</div>
                    <div class="line"></div>
                    <div class="title">E.S (office)</div>
                    <div class="date">{{ $completedYear }} / &nbsp;&nbsp; / &nbsp;&nbsp;</div>
                </td>
                <td>
                    <div class="role">Payment Approved by</div>
                    <div class="line"></div>
                    <div class="title">C.E (Matara)</div>
                    <div class="date">{{ $completedYear }} / &nbsp;&nbsp; / &nbsp;&nbsp;</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>