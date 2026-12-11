@php
$isArasuvel = ($estimate->company ?? 'Amudha Decors') === 'Arasuvel Roofings';
$brandColor = $isArasuvel ? '#0b3d75' : '#7a181c';
$headerPath = $isArasuvel ? public_path('images/arasuvel_header.jpg') : public_path('images/header_2.jpg');
$companyTitle = $isArasuvel ? 'Arasuvel Roofings' : 'Amudha Decors';
$fontDir = str_replace('\\', '/', public_path('fonts'));
$subtotal = $estimate->subtotal ?? $estimate->items->sum('value');
$estDateFormatted = $estimate->estimate_date
? \Carbon\Carbon::parse($estimate->estimate_date)->format('d M Y')
: '—';
@endphp
@if($isArasuvel)
{{-- ========================================================== --}}
{{-- ARASUVEL ROOFINGS EXECUTIVE PDF TEMPLATE                   --}}
{{-- Fonts: Poppins, Montserrat, Open Sans, Roboto              --}}
{{-- ========================================================== --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Estimate {{ $estimate->estimate_no }}</title>
    <style>
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            src: url("{{ $fontDir }}/Poppins-SemiBold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/Poppins-Bold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Montserrat';
            font-style: normal;
            font-weight: 500;
            src: url("{{ $fontDir }}/Montserrat-Medium.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Montserrat';
            font-style: normal;
            font-weight: 600;
            src: url("{{ $fontDir }}/Montserrat-SemiBold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Montserrat';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/Montserrat-Bold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Open Sans';
            font-style: normal;
            font-weight: 400;
            src: url("{{ $fontDir }}/OpenSans-Regular.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Open Sans';
            font-style: normal;
            font-weight: 600;
            src: url("{{ $fontDir }}/OpenSans-SemiBold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Open Sans';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/OpenSans-Bold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Roboto';
            font-style: normal;
            font-weight: 400;
            src: url("{{ $fontDir }}/Roboto-Regular.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Roboto';
            font-style: normal;
            font-weight: 500;
            src: url("{{ $fontDir }}/Roboto-Medium.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Roboto';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/Roboto-Bold.ttf") format("truetype");
        }

        * {
            box-sizing: border-box;
        }

        @page {
            margin: 10px 18px;
        }

        body {
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .rs-sym {
            font-family: 'DejaVu Sans', sans-serif;
            font-weight: normal;
        }

        .rs-sym-bold {
            font-family: 'DejaVu Sans', sans-serif;
            font-weight: bold;
        }

        .header-wrap {
            width: 100%;
            border-collapse: collapse;
        }

        .header-wrap td {
            border: none;
            vertical-align: middle;
            padding: 0;
        }

        .logo-cell {
            width: 30%;
            padding: 2px 10px 2px 0 !important;
            border-right: 1.5px solid #0b3d75 !important;
        }

        .info-cell {
            width: 50%;
            padding: 2px 12px !important;
        }

        .gstin-cell {
            width: 20%;
            padding: 2px 0 2px 6px !important;
        }

        .company-poppins {
            font-family: 'Poppins', 'DejaVu Sans', sans-serif;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.1;
            margin: 0 0 3px 0;
            white-space: nowrap;
        }

        .navy {
            color: #0b3d75;
        }

        .amber {
            color: #f59e0b;
        }

        .tagline {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 6.5px;
            font-weight: 600;
            letter-spacing: 0.7px;
            color: #475569;
            text-transform: uppercase;
            line-height: 1.4;
            margin-bottom: 6px;
        }

        .contact-tbl {
            width: 100%;
            border-collapse: collapse;
        }

        .contact-tbl td {
            border: none;
            padding: 1.5px 0;
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            font-size: 8px;
            color: #334155;
            line-height: 1.3;
            vertical-align: top;
        }

        .badge-dot {
            display: inline-block;
            width: 13px;
            height: 13px;
            background: #0b3d75;
            color: #ffffff;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 7.5px;
            text-align: center;
            line-height: 13px;
            border-radius: 6px;
        }

        .gstin-box {
            background: #f8fafc;
            border: 1px solid #dbe2ea;
            border-radius: 5px;
            padding: 8px 10px;
            text-align: center;
        }

        .gstin-lbl {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7px;
            font-weight: 600;
            letter-spacing: 0.9px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .gstin-val {
            font-family: 'Roboto', 'DejaVu Sans', sans-serif;
            font-size: 9px;
            font-weight: 700;
            color: #0b3d75;
        }

        .split-bar {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0 9px 0;
        }

        .split-bar td {
            border: none;
            padding: 0;
            height: 4px;
            font-size: 1px;
            line-height: 1px;
        }

        .doc-pill {
            background: #0b3d75;
            color: #ffffff;
            text-align: center;
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 3px;
            padding: 6px 0;
            border-radius: 4px;
            margin-bottom: 9px;
        }

        .meta-box {
            width: 100%;
            border-collapse: collapse;
            background: #f8fafc;
            border: 1px solid #dbe2ea;
            margin-bottom: 9px;
        }

        .meta-box td {
            border: none;
            padding: 8px 12px;
            vertical-align: top;
        }

        .meta-box td.meta-left {
            width: 50%;
            border-right: 1px solid #dbe2ea !important;
        }

        .meta-box td.meta-right {
            width: 50%;
        }

        .micro-lbl {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7px;
            font-weight: 600;
            letter-spacing: 0.9px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .client-name {
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .meta-num {
            font-family: 'Roboto', 'DejaVu Sans', sans-serif;
            font-size: 10px;
            font-weight: 700;
            color: #1e293b;
        }

        .description {
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #334155;
            line-height: 1.45;
            margin: 0 0 10px 0;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border: 1px solid #cbd5e1;
        }

        table.items thead th {
            background: #0b3d75;
            color: #ffffff;
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7.5px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 7px 10px;
            border: 1px solid #0b3d75;
        }

        table.items tbody td {
            border: 1px solid #e2e8f0;
            padding: 8px 10px;
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #334155;
            vertical-align: middle;
        }

        .num-font {
            font-family: 'Roboto', 'DejaVu Sans', sans-serif;
        }

        .totals-outer {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .totals-outer td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .totals-mini {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        .totals-mini td {
            border: none;
            padding: 1.5px 4px;
            font-size: 9px;
            color: #475569;
        }

        .total-banner {
            width: 100%;
            border-collapse: collapse;
            background: #0b3d75;
            border-bottom: 3.5px solid #f59e0b;
        }

        .total-banner td {
            border: none;
            padding: 7px 12px;
            color: #ffffff;
            vertical-align: middle;
        }

        .total-lbl {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 8.5px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #e2e8f0;
        }

        .total-val {
            font-family: 'Roboto', 'DejaVu Sans', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            text-align: right;
        }

        .notes-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3.5px solid #0b3d75;
            padding: 8px 12px;
            margin-bottom: 10px;
        }

        .notes-ul {
            margin: 0;
            padding-left: 14px;
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            font-size: 8.5px;
            line-height: 1.45;
            color: #1e293b;
        }

        .notes-ul li {
            margin-bottom: 1.5px;
        }

        .red-note {
            color: #b91c1c;
            font-weight: 600;
        }

        .sec-heading {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 0.9px;
            color: #0b3d75;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 12px 0;
            page-break-inside: avoid;
        }

        .sign-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
            text-align: center;
        }

        .sign-company {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7.5px;
            font-weight: 600;
            color: #0b3d75;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .sign-line {
            border-top: 1px solid #94a3b8;
            width: 75%;
            margin: 0 auto;
            padding-top: 3px;
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            font-size: 8px;
            color: #64748b;
        }

        .account-box {
            width: 48%;
            background: #f8fafc;
            border: 1px solid #dbe2ea;
            padding: 8px 12px;
            page-break-inside: avoid;
        }

        .account-tbl {
            width: 100%;
            border-collapse: collapse;
        }

        .account-tbl td {
            border: none;
            padding: 1.5px 0;
            font-size: 8.5px;
        }

        .acc-key {
            width: 70px;
            font-family: 'Open Sans', 'DejaVu Sans', sans-serif;
            color: #64748b;
        }

        .acc-val {
            font-family: 'Roboto', 'DejaVu Sans', sans-serif;
            font-weight: 500;
            color: #1e293b;
        }

    </style>
</head>
<body>
    {{-- Letterhead --}}
    <table class="header-wrap">
        <tr>
            <td class="logo-cell">
                <img src="{{ public_path('images/arasuvel_logo.jpg') }}" style="width:170px; height:auto;">
            </td>
            <td class="info-cell">
                <div class="company-poppins">
                    <span class="navy">ARASUVEL</span> <span class="amber">ROOFINGS</span>
                </div>
                <div class="tagline">
                    TENSILE STRUCTURES &nbsp;|&nbsp; PEB STEEL STRUCTURES<br>
                    PUFF / METAL ROOFINGS &nbsp;|&nbsp; AWNINGS &amp; CANOPY
                </div>
                <table class="contact-tbl">
                    <tr>
                        <td style="width:18px;"><span class="badge-dot">&#9679;</span></td>
                        <td>108/1B, Ground Floor, Mount Poonamallee High Road,<br>Porur, Chennai - 600116</td>
                    </tr>
                    <tr>
                        <td><span class="badge-dot">&#9990;</span></td>
                        <td class="num-font">9841911186, 7339411186</td>
                    </tr>
                    <tr>
                        <td><span class="badge-dot">W</span></td>
                        <td>www.arasuvelroofings.com</td>
                    </tr>
                    <tr>
                        <td><span class="badge-dot">&#9993;</span></td>
                        <td>arasuvelroofings@gmail.com</td>
                    </tr>
                </table>
            </td>
            <td class="gstin-cell">
                <div class="gstin-box">
                    <div class="gstin-lbl">GSTIN</div>
                    <div class="gstin-val">33AJAPJ6193N1ZX</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="split-bar">
        <tr>
            <td style="width:76%; background:#0b3d75;"></td>
            <td style="width:24%; background:#f59e0b;"></td>
        </tr>
    </table>

    <div class="doc-pill">E S T I M A T E</div>

    {{-- Meta Box --}}
    <table class="meta-box">
        <tr>
            <td class="meta-left">
                <div class="micro-lbl">ESTIMATE FOR</div>
                <div class="client-name">{{ $estimate->customer_name }}</div>
                <div style="font-size:9.5px; color:#334155;">{{ $estimate->customer_address }}</div>
                <div style="font-size:9.5px; color:#334155;">Mobile: <span class="num-font">{{ $estimate->mobile }}</span></div>
            </td>
            <td class="meta-right">
                <div class="micro-lbl">ESTIMATE NO.</div>
                <div class="meta-num" style="margin-bottom:6px;">{{ $estimate->estimate_no }}</div>
                <div class="micro-lbl">DATE</div>
                <div class="meta-num">{{ $estimate->estimate_date ? \Carbon\Carbon::parse($estimate->estimate_date)->format('Y-m-d') : '—' }}</div>
            </td>
        </tr>
    </table>

    @if($estimate->description)
    <p class="description">{!! nl2br(e($estimate->description)) !!}</p>
    @endif

    {{-- Items Table --}}
    <table class="items">
        <thead>
            <tr>
                <th style="text-align:left; width:40%;">LOCATION</th>
                <th style="text-align:center; width:20%;">AREA</th>
                <th style="text-align:center; width:20%;">RATE</th>
                <th style="text-align:right; width:20%;">VALUE (<span class="rs-sym">&#8377;</span>)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estimate->items as $item)
            @php
            $fmtArea = fmod((float)$item->area, 1) == 0
            ? number_format((float)$item->area, 0)
            : rtrim(rtrim(number_format((float)$item->area, 2), '0'), '.');
            @endphp
            <tr>
                <td style="font-weight:600; color:#1e293b;">
                    {{ $item->location }}
                    @if(!empty($item->description))
                    <div style="font-size:8px; color:#64748b; font-weight:normal; margin-top:2px;">{!! nl2br(e($item->description)) !!}</div>
                    @endif
                </td>
                <td class="num-font" style="text-align:center;">{{ $fmtArea }} {{ strtoupper($item->unit) }}</td>
                <td class="num-font" style="text-align:center;"><span class="rs-sym">&#8377;</span>{{ format_inr($item->rate) }} / {{ strtoupper($item->unit) }}</td>
                <td class="num-font" style="text-align:right; font-weight:700; color:#1e293b;">{{ format_inr($item->value) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    <table class="totals-outer">
        <tr>
            <td style="width:56%;"></td>
            <td style="width:44%;">
                <table class="totals-mini">
                    @if(($estimate->discount ?? 0) > 0 || ($estimate->transport_charges ?? 0) > 0)
                    <tr>
                        <td style="text-align:right;">Subtotal</td>
                        <td class="num-font" style="text-align:right; width:100px;">{{ format_inr($subtotal) }}</td>
                    </tr>
                    @endif
                    @if(($estimate->discount ?? 0) > 0)
                    <tr>
                        <td style="text-align:right; color:#b91c1c;">Discount</td>
                        <td class="num-font" style="text-align:right; color:#b91c1c;">- {{ format_inr($estimate->discount) }}</td>
                    </tr>
                    @endif
                    @if(($estimate->transport_charges ?? 0) > 0)
                    <tr>
                        <td style="text-align:right;">Transportation Charges</td>
                        <td class="num-font" style="text-align:right;">{{ format_inr($estimate->transport_charges) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="text-align:right;">GST {{ (int) $estimate->gst_percent }}%</td>
                        <td class="num-font" style="text-align:right; width:100px;">{{ format_inr($estimate->gst_amount) }}</td>
                    </tr>
                </table>
                <table class="total-banner">
                    <tr>
                        <td class="total-lbl">TOTAL</td>
                        <td class="total-val"><span class="rs-sym-bold">&#8377;</span> {{ format_inr($estimate->net_total) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Notes --}}
    <div class="notes-card">
        <ul class="notes-ul">
            <li><b>Total Value:</b> <span class="num-font"><span class="rs-sym-bold">&#8377;</span> {{ format_inr($estimate->net_total) }}/-</span></li>
            <li>(Rupees: {{ $amountWords }})</li>
            <li class="red-note">FINISHED AREA WILL BE TAKEN FOR FINAL MEASUREMENT.</li>
            <li class="red-note">TRANSPORTATION CHARGES WILL BE EXTRA.</li>
            <li class="red-note">CIVIL WORK OR SCAFFOLDING, IF REQUIRED, WILL BE UNDER CLIENT'S SCOPE.</li>
            @if($estimate->notes && $estimate->notes->count())
            @foreach($estimate->notes as $note)
            <li>{{ $note->note }}</li>
            @endforeach
            @endif
        </ul>
    </div>

    {{-- Payment Terms --}}
    <div class="sec-heading">PAYMENT TERMS</div>
    <ul class="notes-ul" style="margin-bottom:10px;">
        <li>60% Advance</li>
        <li>30% on Progress</li>
        <li>10% on Completion</li>
    </ul>

    {{-- Signatures --}}
    <table class="sign-table">
        <tr>
            <td style="width:45%;">
                <div class="sign-company">FOR ARASUVEL ROOFINGS</div>
                @if(!empty($estimate->estimatedby))
                <div style="font-size:9px; font-weight:600; color:#1e293b; margin-bottom:2px;">{{ $estimate->estimatedby }}</div>
                @endif
                <div class="sign-line">Authorized Signatory</div>
            </td>
            <td style="width:10%;"></td>
            <td style="width:45%;">
                <div class="sign-line">Customer Signature</div>
            </td>
        </tr>
    </table>

    {{-- Account Details --}}
    <div class="account-box">
        <div class="sec-heading" style="margin-bottom:5px;">ACCOUNT DETAILS</div>
        <table class="account-tbl">
            <tr>
                <td class="acc-key">Name</td>
                <td class="acc-val" style="font-weight:700;">ARASUVEL ROOFINGS</td>
            </tr>
            <tr>
                <td class="acc-key">A/C No.</td>
                <td class="acc-val">610 930 7000 2821</td>
            </tr>
            <tr>
                <td class="acc-key">Bank</td>
                <td class="acc-val">Canara Bank</td>
            </tr>
            <tr>
                <td class="acc-key">Branch</td>
                <td class="acc-val">Porur</td>
            </tr>
            <tr>
                <td class="acc-key">IFSC Code</td>
                <td class="acc-val">CNRB0002950</td>
            </tr>
        </table>
    </div>
</body>
</html>
@else
{{-- ========================================================== --}}
{{-- AMUDHA DECORS EXECUTIVE PDF TEMPLATE                       --}}
{{-- Fonts: Playfair Display, Cinzel, Montserrat, Lato          --}}
{{-- ========================================================== --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Estimate {{ $estimate->estimate_no }}</title>
    <style>
        @font-face {
            font-family: 'Playfair Display';
            font-style: normal;
            font-weight: 500;
            src: url("{{ $fontDir }}/PlayfairDisplay-Medium.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Playfair Display';
            font-style: normal;
            font-weight: 600;
            src: url("{{ $fontDir }}/PlayfairDisplay-SemiBold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Playfair Display';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/PlayfairDisplay-Bold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Cinzel';
            font-style: normal;
            font-weight: 600;
            src: url("{{ $fontDir }}/Cinzel-SemiBold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Cinzel';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/Cinzel-Bold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Montserrat';
            font-style: normal;
            font-weight: 500;
            src: url("{{ $fontDir }}/Montserrat-Medium.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Montserrat';
            font-style: normal;
            font-weight: 600;
            src: url("{{ $fontDir }}/Montserrat-SemiBold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Montserrat';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/Montserrat-Bold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Lato';
            font-style: normal;
            font-weight: 400;
            src: url("{{ $fontDir }}/Lato-Regular.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Lato';
            font-style: normal;
            font-weight: 700;
            src: url("{{ $fontDir }}/Lato-Bold.ttf") format("truetype");
        }

        @font-face {
            font-family: 'Lato';
            font-style: italic;
            font-weight: 400;
            src: url("{{ $fontDir }}/Lato-Italic.ttf") format("truetype");
        }

        * {
            box-sizing: border-box;
        }

        @page {
            margin: 10px 18px 10px 18px;
        }

        body {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .top-strip {
            width: 100%;
            border-collapse: collapse;
        }

        .top-strip td {
            border: none;
            padding: 0;
            height: 6px;
            font-size: 1px;
            line-height: 1px;
        }

        .letterhead-box {
            width: 100%;
            border-collapse: collapse;
            background: #fcfaf6;
        }

        .letterhead-box td {
            border: none;
            vertical-align: middle;
        }

        .logo-cell {
            width: 32%;
            text-align: center;
            padding: 14px 14px 12px 14px;
            border-right: 1px solid #d4b98c !important;
        }

        .info-cell {
            width: 68%;
            padding: 12px 18px 12px 18px;
        }

        .company-cinzel {
            font-family: 'Cinzel', 'DejaVu Sans', serif;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 0 0 2px 0;
            line-height: 1.1;
        }

        .navy {
            color: #102854;
        }

        .maroon {
            color: #7a181c;
        }

        .tagline {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7px;
            font-weight: 600;
            letter-spacing: 2px;
            color: #9a7b4f;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .contact-mini {
            width: 100%;
            border-collapse: collapse;
        }

        .contact-mini td {
            border: none;
            padding: 1.5px 0;
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 9px;
            line-height: 1.35;
            color: #334155;
            vertical-align: top;
        }

        .contact-mini .ckey {
            width: 62px;
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7px;
            font-weight: 600;
            letter-spacing: 0.9px;
            color: #8b7355;
            text-transform: uppercase;
            padding-top: 2.5px;
        }

        .divider-strip {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .divider-strip td {
            border: none;
            padding: 0;
            height: 2.5px;
            font-size: 1px;
            line-height: 1px;
        }

        .content-wrap {
            padding: 0 12px;
        }

        .title-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .title-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
        }

        .main-estimate-heading {
            font-family: 'Playfair Display', 'DejaVu Sans', serif;
            font-size: 28px;
            font-weight: 600;
            color: #102854;
            line-height: 1;
        }

        .meta-label {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7px;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: #8b7d6b;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .meta-val {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .client-box {
            width: 100%;
            border-collapse: collapse;
            background: #fbfaf7;
            border: 1px solid #e5dfd5;
            margin-bottom: 14px;
        }

        .client-box td {
            border: none;
            padding: 10px 14px;
            vertical-align: top;
        }

        .client-name {
            font-family: 'Playfair Display', 'DejaVu Sans', serif;
            font-size: 15px;
            font-weight: 600;
            color: #102854;
            margin: 2px 0;
        }

        .client-addr {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #475569;
            line-height: 1.35;
        }

        .section-heading {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #7a181c;
            text-transform: uppercase;
            margin: 0 0 5px 0;
        }

        .scope-text {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #334155;
            margin: 0 0 14px 0;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            border: 1px solid #e2ddd3;
        }

        table.items thead th {
            background: #102854;
            color: #ffffff;
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7.5px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 8px 10px;
            border: none;
        }

        table.items tbody td {
            padding: 9px 10px;
            border: none;
            border-bottom: 1px solid #efece6;
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #334155;
            vertical-align: middle;
        }

        .item-title {
            font-weight: 700;
            color: #102854;
            font-size: 10.5px;
        }

        .totals-outer {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .totals-outer td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .totals-inner {
            width: 100%;
            border-collapse: collapse;
        }

        .totals-inner td {
            border: none;
            padding: 3px 0;
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #475569;
        }

        .totals-divider td {
            border-top: 1px solid #d4b98c !important;
            padding-top: 7px !important;
        }

        .total-label {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif !important;
            font-size: 8.5px !important;
            font-weight: 700;
            letter-spacing: 1.6px;
            color: #8b7d6b !important;
            text-transform: uppercase;
            vertical-align: middle;
        }

        .total-amount {
            font-family: 'Playfair Display', 'DejaVu Sans', serif !important;
            font-size: 19px !important;
            font-weight: 700;
            color: #102854 !important;
            text-align: right;
            line-height: 1.1;
        }

        .words-line {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-style: italic;
            font-size: 8.5px;
            color: #64748b;
            text-align: right;
            margin-top: 3px;
        }

        .terms-payment-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .terms-payment-table td.tp-left {
            width: 53%;
            padding-right: 16px;
            border: none;
            vertical-align: top;
        }

        .terms-payment-table td.tp-right {
            width: 47%;
            border: none;
            vertical-align: top;
        }

        .terms-ul {
            margin: 0;
            padding-left: 12px;
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 9px;
            line-height: 1.5;
            color: #334155;
        }

        .terms-ul li {
            margin-bottom: 2px;
        }

        .milestones-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin-left: -6px;
        }

        .milestone-cell {
            width: 33.33%;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 8px 4px;
            text-align: center;
            background: #ffffff;
        }

        .milestone-cell-maroon {
            border-color: #9f3a3e !important;
        }

        .m-pct {
            font-family: 'Playfair Display', 'DejaVu Sans', serif;
            font-size: 16px;
            font-weight: 600;
            color: #102854;
            line-height: 1.1;
            margin-bottom: 3px;
        }

        .milestone-cell-maroon .m-pct {
            color: #7a181c;
        }

        .m-lbl {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 6.5px;
            font-weight: 600;
            letter-spacing: 0.7px;
            color: #64748b;
            text-transform: uppercase;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .sign-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
        }

        .sign-for {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 9px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .sign-name {
            font-family: 'Playfair Display', 'DejaVu Sans', serif;
            font-size: 15px;
            font-weight: 600;
            color: #7a181c;
            margin-bottom: 4px;
        }

        .sign-line {
            border-top: 1px solid #94a3b8;
            padding-top: 4px;
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 9px;
            color: #64748b;
            width: 75%;
        }

        .rtgs-box {
            width: 100%;
            border-collapse: collapse;
            background: #fbfaf7;
            border: 1px solid #e5dfd5;
            margin-bottom: 12px;
        }

        .rtgs-box td {
            border: none;
            padding: 9px 10px;
            vertical-align: middle;
        }

        .rtgs-title {
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #7a181c;
            text-transform: uppercase;
        }

        .rtgs-key {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 8px;
            color: #8b7d6b;
        }

        .rtgs-val {
            font-family: 'Lato', 'DejaVu Sans', sans-serif;
            font-size: 9px;
            font-weight: 700;
            color: #1e293b;
        }

        .rs-sym {
            font-family: 'DejaVu Sans', sans-serif;
            font-weight: normal;
        }

        .footer-strip {
            background: #7a181c;
            color: #ffffff;
            text-align: center;
            padding: 7px 10px;
            font-family: 'Montserrat', 'DejaVu Sans', sans-serif;
            font-size: 7px;
            font-weight: 600;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

    </style>
</head>
<body>
    {{-- Top Dual Bar --}}
    <table class="top-strip">
        <tr>
            <td style="width:74%; background:#102854;"></td>
            <td style="width:26%; background:#7a181c;"></td>
        </tr>
    </table>

    {{-- Letterhead --}}
    <table class="letterhead-box">
        <tr>
            <td class="logo-cell">
                <img src="{{ public_path('images/amudha_logo_pdf.jpg') }}" style="width:155px; height:auto;">
            </td>
            <td class="info-cell">
                <div class="company-cinzel">
                    <span class="navy">AMUDHA</span> <span class="maroon">DECORS</span>
                </div>
                <div class="tagline">BUILD ON STEEL, DRIVEN BY QUALITY</div>
                <table class="contact-mini">
                    <tr>
                        <td class="ckey">GSTIN</td>
                        <td><strong style="color:#102854;">33AANPS2720G1ZS</strong></td>
                    </tr>
                    <tr>
                        <td class="ckey">ADDRESS</td>
                        <td>
                            &bull; 108/1, Mount Poonamallee High Road, Porur, Chennai – 600116<br>
                            &bull; 2/27, Krishna Industrial Estate, 4th Cross Street, Porur Gardens Phase-2, Vanagaram, Chennai – 600095
                        </td>
                    </tr>
                    <tr>
                        <td class="ckey">PHONE</td>
                        <td>+91 98410 11186 &middot; 98419 11186 &middot; 98415 11186</td>
                    </tr>
                    <tr>
                        <td class="ckey">EMAIL</td>
                        <td>sales@amudhadecors.com &middot; admin@amudhadecors.com</td>
                    </tr>
                    <tr>
                        <td class="ckey">WEB</td>
                        <td>www.amudhadecors.com</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="divider-strip">
        <tr>
            <td style="width:74%; background:#102854;"></td>
            <td style="width:26%; background:#7a181c;"></td>
        </tr>
    </table>

    <div class="content-wrap">
        {{-- Estimate Heading & Meta --}}
        <table class="title-table">
            <tr>
                <td style="width:52%;">
                    <div class="main-estimate-heading">Estimate</div>
                </td>
                <td style="width:26%; text-align:right; padding-right:18px;">
                    <div class="meta-label">ESTIMATE NO.</div>
                    <div class="meta-val">{{ $estimate->estimate_no }}</div>
                </td>
                <td style="width:22%; text-align:right;">
                    <div class="meta-label">DATE</div>
                    <div class="meta-val">{{ $estDateFormatted }}</div>
                </td>
            </tr>
        </table>

        {{-- Prepared For Card --}}
        <table class="client-box">
            <tr>
                <td style="width:65%;">
                    <div class="meta-label">PREPARED FOR</div>
                    <div class="client-name">{{ $estimate->customer_name }}</div>
                    <div class="client-addr">{{ $estimate->customer_address }}</div>
                </td>
                <td style="width:35%; text-align:right;">
                    <div class="meta-label">CONTACT</div>
                    <div class="meta-val" style="color:#102854; font-size:11px; margin-top:2px;">{{ $estimate->mobile }}</div>
                </td>
            </tr>
        </table>

        {{-- Scope of Work --}}
        @if($estimate->description)
        <div class="section-heading">SCOPE OF WORK</div>
        <div class="scope-text">{!! nl2br(e($estimate->description)) !!}</div>
        @endif

        {{-- Items Table --}}
        <table class="items">
            <thead>
                <tr>
                    <th style="text-align:left; width:46%;">DESCRIPTION</th>
                    <th style="text-align:right; width:16%;">AREA</th>
                    <th style="text-align:right; width:20%;">RATE</th>
                    <th style="text-align:right; width:18%;">AMOUNT (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($estimate->items as $item)
                <tr>
                    <td>
                        <div class="item-title">{{ $item->location }}</div>
                        @if(!empty($item->description))
                        <div style="font-size:8.5px; color:#64748b; margin-top:2px;">{!! nl2br(e($item->description)) !!}</div>
                        @endif
                    </td>
                    <td style="text-align:right;">{{ rtrim(rtrim(number_format($item->area, 2), '0'), '.') }} {{ strtolower($item->unit) }}</td>
                    <td style="text-align:right;"><span class="rs-sym">&#8377;</span> {{ format_inr($item->rate) }} / {{ strtolower($item->unit) }}</td>
                    <td style="text-align:right; font-weight:700; color:#102854;">{{ format_inr($item->value) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <table class="totals-outer">
            <tr>
                <td style="width:52%;"></td>
                <td style="width:48%;">
                    <table class="totals-inner">
                        <tr>
                            <td>Subtotal</td>
                            <td style="text-align:right; font-weight:700; color:#1e293b;"><span class="rs-sym">&#8377;</span> {{ format_inr($subtotal) }}</td>
                        </tr>
                        @if(($estimate->discount ?? 0) > 0)
                        <tr>
                            <td style="color:#7a181c;">Discount</td>
                            <td style="text-align:right; font-weight:700; color:#7a181c;">- <span class="rs-sym">&#8377;</span> {{ format_inr($estimate->discount) }}</td>
                        </tr>
                        @endif
                        @if(($estimate->transport_charges ?? 0) > 0)
                        <tr>
                            <td>Transportation Charges</td>
                            <td style="text-align:right; font-weight:700; color:#1e293b;"><span class="rs-sym">&#8377;</span> {{ format_inr($estimate->transport_charges) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td>GST @ {{ (int) $estimate->gst_percent }}%</td>
                            <td style="text-align:right; font-weight:700; color:#1e293b;"><span class="rs-sym">&#8377;</span> {{ format_inr($estimate->gst_amount) }}</td>
                        </tr>
                        <tr class="totals-divider">
                            <td class="total-label">TOTAL</td>
                            <td class="total-amount"><span style="font-family:'DejaVu Sans', sans-serif; font-weight:bold;">&#8377;</span> {{ format_inr($estimate->net_total) }}</td>
                        </tr>
                    </table>
                    <div class="words-line">
                        Rupees {{ str_replace(' Rupees ', ' ', $amountWords) }}
                    </div>
                </td>
            </tr>
        </table>

        {{-- Terms & Payment Schedule --}}
        <table class="terms-payment-table">
            <tr>
                <td class="tp-left">
                    <div class="section-heading">TERMS &amp; CONDITIONS</div>
                    <ul class="terms-ul">
                        <li>The final bill will be based on the actual finished area, as measured on completion.</li>
                        <li>Transportation charges are extra.</li>
                        <li>Scaffolding work, if needed, is under client's scope.</li>
                        <li>Civil work, if needed, is under client's scope.</li>
                        <li>This estimate is valid for 15 days from the date of issue.</li>
                        <li>Any rework or modification in fabrication requested after approval of the drawings shall be charged additionally.</li>
                        @if($estimate->notes && $estimate->notes->count())
                        @foreach($estimate->notes as $note)
                        <li>{{ $note->note }}</li>
                        @endforeach
                        @endif
                    </ul>
                </td>
                <td class="tp-right">
                    <div class="section-heading">PAYMENT SCHEDULE</div>
                    <table class="milestones-table">
                        <tr>
                            <td class="milestone-cell">
                                <div class="m-pct">60%</div>
                                <div class="m-lbl">ADVANCE</div>
                            </td>
                            <td class="milestone-cell">
                                <div class="m-pct">30%</div>
                                <div class="m-lbl">PROGRESS</div>
                            </td>
                            <td class="milestone-cell milestone-cell-maroon">
                                <div class="m-pct">10%</div>
                                <div class="m-lbl">COMPLETION</div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Signature Row --}}
        <table class="sign-table">
            <tr>
                <td style="width:50%;">
                    <div class="sign-for">For Amudha Decors</div>
                    <div class="sign-name">{{ $estimate->estimatedby }}</div>
                    <div class="sign-line">Authorised Signatory</div>
                </td>
                <td style="width:50%; text-align:right;">
                    <div class="sign-line" style="margin-left:auto; text-align:right;">Customer Seal &amp; Signature</div>
                </td>
            </tr>
        </table>

        {{-- RTGS Details --}}
        <table class="rtgs-box">
            <tr>
                <td style="width:18%;">
                    <div class="rtgs-title">RTGS DETAILS</div>
                </td>
                <td style="width:20%;">
                    <div class="rtgs-key">Name</div>
                    <div class="rtgs-val">Amudha Decors</div>
                </td>
                <td style="width:22%;">
                    <div class="rtgs-key">A/C No.</div>
                    <div class="rtgs-val">610 930 7000 1293</div>
                </td>
                <td style="width:22%;">
                    <div class="rtgs-key">Bank / Branch</div>
                    <div class="rtgs-val">Canara Bank, Porur</div>
                </td>
                <td style="width:18%;">
                    <div class="rtgs-key">IFSC</div>
                    <div class="rtgs-val">CNRB0002950</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Footer Strip --}}
    <div class="footer-strip">
        PEB STRUCTURES &nbsp;&bull;&nbsp; TENSILE ROOFINGS &nbsp;&bull;&nbsp; CANOPY &amp; AWNINGS &nbsp;&bull;&nbsp; MS GLASS STRUCTURES
    </div>
</body>
</html>
@endif
