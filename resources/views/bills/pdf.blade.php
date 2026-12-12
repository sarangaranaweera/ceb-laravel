<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $printTitle }} #{{ $bill->id }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin-top: 5mm;
            margin-right: 5mm;
            margin-bottom: 5mm;
            margin-left: 25.4mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 8pt;
            color: #000;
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
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 0.02em;
            margin: 0 0 1mm;
        }

        .title-sub {
            font-size: 8pt;
            font-weight: bold;
            margin: 0;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
            margin-bottom: 1.5mm;
            font-size: 9pt;
            line-height: 1.15;
        }

        .meta td {
            padding: 0.15mm 0;
            vertical-align: top;
        }

        .meta .meta-label {
            width: 1%;
            white-space: nowrap;
            padding-right: 1mm;
        }

        .meta .meta-colon {
            width: 1%;
            white-space: nowrap;
            padding: 0 0.6mm;
        }

        .meta .meta-value {
            font-weight: bold;
            text-align: left;
            padding-left: 0;
        }

        .meta .meta-split {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .meta .meta-split .meta-value {
            width: 1%;
            white-space: nowrap;
            vertical-align: top;
            padding-right: 2mm;
        }

        .meta .meta-rail {
            width: 99%;
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
            vertical-align: top;
        }

        .meta .meta-rail .meta-muted {
            font-weight: normal;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 7.5pt;
        }

        .items th,
        .items td {
            border: 1px solid #000;
            padding: 0.25mm 1px;
            vertical-align: middle;
        }

        .items th {
            font-weight: bold;
            text-align: center;
            line-height: 1.1;
        }

        .items tr.data-row td {
            height: {{ $dataRowHeight }};
            line-height: 1.08;
        }

        .items tr.data-row td.desc {
            text-align: left;
            vertical-align: top;
            white-space: normal;
            word-wrap: break-word;
            word-break: break-word;
            overflow: hidden;
            font-size: 7pt;
            padding: 0.3mm 1px;
        }

        .items tr.total td {
            height: {{ $totalRowHeight }};
            font-size: 8.5pt;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }

        .items tr.total .total-amount-rs {
            text-align: right;
        }

        .items td.num {
            text-align: right;
        }

        .items td.center {
            text-align: center;
        }

        .col-sn { width: 4.5%; }
        .col-item { width: 6.5%; }
        .col-desc { width: 26%; }
        .col-rate { width: 8%; }
        .col-qty { width: 4%; }
        .col-claim-rs { width: 9%; }
        .col-claim-cent { width: 1%; }
        .col-cert-qty { width: 7.5%; }
        .col-cert-rs { width: 8.5%; }
        .col-cert-cent { width: 1%; }

        .items th.cert-qty-header {
            font-size: 6.5pt;
            line-height: 1.05;
            padding: 0.2mm 1px;
        }

        .items th.cent-subhead {
            font-size: 6pt;
            padding: 0;
            line-height: 1;
        }

        .items td.claim-rs,
        .items td.cert-rs,
        .items th.col-claim-rs,
        .items th.col-cert-rs {
            text-align: right;
            padding-right: 0.5mm;
            border-right: 1px solid #000;
        }

        .items td.claim-cent,
        .items td.cert-cent,
        .items th.col-claim-cent,
        .items th.col-cert-cent {
            width: 3.2mm;
            max-width: 3.4mm;
            padding-left: 0;
            padding-right: 0;
            border-left: 1px solid #000;
            text-align: center;
            white-space: nowrap;
            font-size: 7pt;
        }

        .table-signature-break {
            height: 5mm;
            width: 100%;
        }

        .signatures {
            width: 100%;
            border-collapse: collapse;
            font-size: 7pt;
            page-break-inside: avoid;
        }

        .signatures td {
            width: 20%;
            vertical-align: top;
            text-align: center;
            padding: 0 2mm;
        }

        .signatures .role {
            font-weight: bold;
            margin-bottom: 1.5mm;
        }

        .signatures .sig-space {
            height: 4mm;
        }

        .signatures .title {
            font-weight: bold;
            margin-top: 0.5mm;
        }

        .signatures .date {
            margin-top: 1mm;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header-top">
        <div class="logo">
            @if ($logoFile)
                <img src="{{ $logoFile }}" alt="EDL">
            @endif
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
            <td>
                <table class="meta-split">
                    <tr>
                        <td class="meta-value">{{ $user->service_center ?? '…………………………' }}</td>
                        <td class="meta-rail">
                            <span class="meta-muted">Job Number</span> : {{ $bill->job_no }}@if($bill->issue_no) / {{ $bill->issue_no }}@endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="meta-label">Contractor Name</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $user->name }}</td>
        </tr>
        <tr>
            <td class="meta-label">Contractor Address</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $user->address ?? '…………………………………………………………' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Consumer Name &amp; Address</td>
            <td class="meta-colon">:</td>
            <td class="meta-value">{{ $bill->place ?: '………………………………………………………………………………' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Job Received Date</td>
            <td class="meta-colon">:</td>
            <td>
                <table class="meta-split">
                    <tr>
                        <td class="meta-value">{{ $receivedFmt }}</td>
                        <td class="meta-rail">
                            <span class="meta-muted">Job Completed Date</span> : {{ $completedFmt }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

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
                <th colspan="2">Amount<br>(Rs)</th>
            </tr>
            <tr>
                <th class="col-qty">Qty</th>
                <th class="col-claim-rs">Amount<br>(Rs)</th>
                <th class="col-claim-cent cent-subhead">&nbsp;</th>
                <th class="col-cert-rs">Amount<br>(Rs)</th>
                <th class="col-cert-cent cent-subhead">&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            @for ($sn = 1; $sn <= $printRowCount; $sn++)
                @php
                    $line = $printLines->get($sn - 1);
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
                            <td class="claim-rs"></td>
                            <td class="claim-cent"></td>
                        @endif
                    @else
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="claim-rs"></td>
                        <td class="claim-cent"></td>
                    @endif
                    <td class="center cert-qty">&nbsp;</td>
                    <td class="num cert-rs">&nbsp;</td>
                    <td class="center cert-cent">&nbsp;</td>
                </tr>
            @endfor
            <tr class="total">
                <td></td>
                <td></td>
                <td colspan="3">TOTAL</td>
                <td class="total-amount-rs claim-rs">{{ $totalRs }}</td>
                <td class="center claim-cent">{{ $totalCents }}</td>
                <td class="center cert-qty">&nbsp;</td>
                <td class="num cert-rs">&nbsp;</td>
                <td class="center cert-cent">&nbsp;</td>
            </tr>
        </tbody>
    </table>

    <div class="table-signature-break"></div>

    <table class="signatures">
        <tr>
            @foreach ($signatureSlots as [$role, $title])
                <td>
                    <div class="role">{{ $role }}</div>
                    <div class="sig-space"></div>
                    <div class="title">{{ $title }}</div>
                    <div class="date">{{ $signatureYear }} / &nbsp;&nbsp; / &nbsp;&nbsp;</div>
                </td>
            @endforeach
        </tr>
    </table>
</body>
</html>