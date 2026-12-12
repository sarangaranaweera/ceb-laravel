@php
$printRowCount = 40;
$printLines = $bill->lineItems->values();

$fontPlusPx = static fn (string $size): string => "calc({$size} + 1px)";

$tableSize = 'calc(6pt + 2px)';
$tableTotalSize = 'calc(6pt + 3px)';
$cellPadding = '0.25mm 1px';
$dataRowHeight = '4.45mm';
$totalRowHeight = (1.5 * (float) str_replace('mm', '', $dataRowHeight)).'mm';
$metaSize = $fontPlusPx('8pt');
$titleSize = $fontPlusPx('10.5pt');
$subTitleSize = $fontPlusPx('7.5pt');
$footerSize = $fontPlusPx('6.5pt');

$signatureYear = now()->format('Y');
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

$signatureSlots = [
['Prepared by', 'Contractor'],
['Supervised by', 'Linesmen'],
['Recommended by', 'E.S (C.S.C)'],
['Check by', 'E.S (office)'],
['Payment Approved by', 'C.E (Matara)'],
];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $printTitle }} #{{ $bill->id }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 7mm 8mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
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
            height: 281mm;
            margin: 0 auto;
            padding: 0;
            display: flex;
            flex-direction: column;
            page-break-inside: avoid;
            page-break-after: avoid;
        }

        .print-fill {
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        .print-fill .items {
            flex: 0 0 auto;
        }

        .table-signature-break {
            flex: 0 0 auto;
            width: 100%;
            height: 7mm;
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
            font-size: {
                    {
                    $titleSize
                }
            }

            ;
            font-weight: bold;
            letter-spacing: 0.02em;
            margin: 0 0 1mm;
        }

        .title-sub {
            font-size: {
                    {
                    $subTitleSize
                }
            }

            ;
            font-weight: bold;
            margin: 0;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5mm;

            font-size: {
                    {
                    $metaSize
                }
            }

            ;
            line-height: 1.2;
        }

        .meta td {
            padding: 0.35mm 0;
            vertical-align: top;
            text-align: left;
        }

        .meta .meta-label {
            width: 1%;
            white-space: nowrap;
            padding-right: 1.5mm;
        }

        .meta .meta-colon {
            width: 1%;
            padding-right: 1.5mm;
        }

        .meta .meta-value {
            font-weight: bold;
            text-align: left;
        }

        .meta .meta-date-completed {
            white-space: nowrap;
            text-align: right;
            font-weight: bold;
        }

        .meta .meta-date-completed .meta-date-label {
            font-weight: normal;
        }

        .meta .meta-job-number {
            white-space: nowrap;
            text-align: right;
            font-weight: bold;
            width: 38%;
        }

        .meta .meta-job-number .meta-inline-label {
            font-weight: normal;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;

            font-size: {
                    {
                    $tableSize
                }
            }

            ;
        }

        .items th,
        .items td {
            border: 1px solid #000;

            padding: {
                    {
                    $cellPadding
                }
            }

            ;
            vertical-align: middle;
        }

        .items th {
            font-weight: bold;
            text-align: center;
            line-height: 1.2;
        }

        .items th.cert-amount-header {
            vertical-align: middle;
        }

        .items td.claim-rs {
            width: 8%;
            border-right: none;
            padding-right: 0.5mm;
        }

        .items td.cert-rs {
            width: 8%;
            border-right: none;
            padding-right: 0.5mm;
        }

        .items th.claim-amount-header {
            border-right: none;
        }

        .items td.claim-cent,
        .items td.cert-cent {
            width: 3.4mm;
            max-width: 3.6mm;
            min-width: 3.2mm;
            border-left: none;
            padding: 0.1mm 0;
            text-align: left;
            white-space: nowrap;
        }

        .items td.cert-qty {
            width: 6%;
        }

        .col-sn {
            width: 5%;
        }

        .col-item {
            width: 7%;
        }

        .col-desc {
            width: 27%;
        }

        .col-rate {
            width: 9%;
        }

        .col-qty {
            width: 4%;
        }

        .col-claim-rs {
            width: 8%;
        }

        .col-claim-cent {
            width: 1.1%;
        }

        .col-cert-qty {
            width: 8%;
        }

        .col-cert-rs {
            width: 8%;
        }

        .col-cert-cent {
            width: 1.1%;
        }

        .items th.cert-qty-header {
            font-size: 6.5pt;
            line-height: 1.05;
        }

        .items td.desc {
            text-align: left;
        }

        .items td.num {
            text-align: right;
        }

        .items td.center {
            text-align: center;
        }

        .items tr.data-row td {
            height: {
                    {
                    $dataRowHeight
                }
            }

            ;
            line-height: 1.1;
            overflow: hidden;
        }

        .items tr.data-row td.desc {
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .items tr.total td {
            height: {
                    {
                    $totalRowHeight
                }
            }

            ;

            font-size: {
                    {
                    $tableTotalSize
                }
            }

            ;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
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
            margin-top: auto;
            flex: 0 0 auto;
            flex-shrink: 0;
            padding-top: 1mm;
            padding-bottom: 1mm;

            font-size: {
                    {
                    $footerSize
                }
            }

            ;
        }

        .signatures td {
            width: 20%;
            vertical-align: top;
            text-align: center;
            padding: 0 2.5mm;
        }

        .signatures .role {
            font-weight: bold;
            margin-bottom: 2.5mm;
        }

        .signatures .sig-space {
            height: 5mm;
            margin: 0 auto 0.5mm;
            max-width: 32mm;
        }

        .signatures .title {
            font-weight: bold;
            min-height: 3mm;
        }

        .signatures .date {
            margin-top: 1mm;
            white-space: nowrap;
            font-weight: bold;
        }

        @media print {

            html,
            body {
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
                <img src="{{ asset(config('ceb.logo_path')) }}" alt="EDL">
            </div>
            <div class="titles">
                <p class="title-main">{{ $printTitle }}</p>
                <p class="title-sub">Electricity Distribution Lanka (Private) – Area Chief Electrical Engineers Office - Matara</p>
            </div>
        </div>

        <table class="meta">
            <tr>
                <td class="meta-label">Consumer Service Center Name</td>
                <td class="meta-colon">:</td>
                <td class="meta-value">{{ $user->service_center ?? '…………………………' }}</td>
                <td class="meta-job-number">
                    <span class="meta-inline-label">Job Number</span> : {{ $bill->job_no }}@if($bill->issue_no) / {{ $bill->issue_no }}@endif
                </td>
            </tr>
            <tr>
                <td class="meta-label">Contractor Name</td>
                <td class="meta-colon">:</td>
                <td class="meta-value" colspan="2">{{ $user->name }}</td>
            </tr>
            <tr>
                <td class="meta-label">Contractor Address</td>
                <td class="meta-colon">:</td>
                <td class="meta-value" colspan="2">{{ $user->address ?? '…………………………………………………………' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Consumer Name &amp; Address</td>
                <td class="meta-colon">:</td>
                <td class="meta-value" colspan="2">{{ $bill->place ?: '………………………………………………………………………………' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Job Received Date</td>
                <td class="meta-colon">:</td>
                <td class="meta-value">{{ $receivedFmt }}</td>
                <td class="meta-date-completed">
                    <span class="meta-date-label">Job Completed Date</span> : {{ $completedFmt }}
                </td>
            </tr>
        </table>

        <div class="print-fill">
            <table class="items">
                <colgroup>
                    <col class="col-sn">
                    <col class="col-item">
                    <col class="col-desc">
                    <col class="col-rate">
                    <col class="col-qty">
                    <col class="col-claim-rs">
                    <col class="col-claim-cent">
                    <col class="col-cert-qty">
                    <col class="col-cert-rs">
                    <col class="col-cert-cent">
                </colgroup>
                <thead>
                    <tr>
                        <th rowspan="2" class="col-sn">S/N</th>
                        <th rowspan="2" class="col-item">Item No</th>
                        <th rowspan="2" class="col-desc">Description of Work</th>
                        <th rowspan="2" class="col-rate">Rate</th>
                        <th colspan="3">Contractor's Claim</th>
                        <th rowspan="2" class="col-cert-qty cert-qty-header">Certified<br>Qty</th>
                        <th rowspan="2" colspan="2" class="cert-amount-header">Amount<br>(Rs)</th>
                    </tr>
                    <tr>
                        <th class="col-qty">Qty</th>
                        <th colspan="2" class="amount-rs-header claim-amount-header">Amount<br>Rs.</th>
                    </tr>
                </thead>
                <tbody>
                    @for ($sn = 1; $sn <= $printRowCount; $sn++)
                        @php
                        $line=$printLines->get($sn - 1);
                        @endphp
                        <tr class="data-row">
                            <td class="center">{{ $sn }}</td>
                            @if ($line)
                            @php
                            $hasAmount = (float) $line->amount != 0;
                            [$claimRs, $claimCents] = $splitRsCents((float) $line->amount);
                            @endphp
                            <td class="center">{{ $line->item_no }}</td>
                            <td class="desc">{{ $line->description }}</td>
                            @if ($hasAmount)
                            <td class="num">{{ number_format($line->rate_per_unit, 2, '.', ',') }}</td>
                            <td class="center">{{ $line->qty }}</td>
                            <td class="num claim-rs">{{ $claimRs }}</td>
                            <td class="center claim-cent">{{ $claimCents }}</td>
                            @else
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            @endif
                            @else
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            @endif
                            <td class="center cert-qty">&nbsp;</td>
                            <td class="num cert-rs">&nbsp;</td>
                            <td class="center cert-cent">&nbsp;</td>
                        </tr>
                        @endfor
                        <tr class="total">
                            <td></td>
                            <td></td>
                            <td colspan="3" class="total-label">TOTAL</td>
                            <td class="total-amount claim-rs">{{ $totalRs }}</td>
                            <td class="center claim-cent">{{ $totalCents }}</td>
                            <td class="center cert-qty">&nbsp;</td>
                            <td class="num cert-rs">&nbsp;</td>
                            <td class="center cert-cent">&nbsp;</td>
                        </tr>
                </tbody>
            </table>
            <div class="table-signature-break" role="presentation"></div>

            <table class="signatures">
                <tr>
                    @foreach ($signatureSlots as [$role, $title])
                    <td>
                        <div class="role">{{ $role }}</div>
                        <div class="sig-space" aria-hidden="true"></div>
                        <div class="title">{{ $title }}</div>
                        <div class="date">{{ $signatureYear }} / &nbsp;&nbsp; / &nbsp;&nbsp;</div>
                    </td>
                    @endforeach
                </tr>
            </table>
        </div>
    </div>
</body>

</html>