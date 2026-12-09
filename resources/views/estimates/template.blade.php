@php
    $isArasuvel = ($estimate->company ?? 'Amudha Decors') === 'Arasuvel Roofings';
    $companyUpper = $isArasuvel ? 'ARASUVEL ROOFINGS' : 'AMUDHA DECORS';
    $companyGstin = $isArasuvel ? '33AJAPJ6193N1ZX' : '33AANPS2720G1ZS';
    $subtotal = $estimate->subtotal ?? $estimate->items->sum('value');
    $estDateFormatted = $estimate->estimate_date
        ? \Carbon\Carbon::parse($estimate->estimate_date)->format('d M Y')
        : '—';
@endphp

@if($isArasuvel)
    {{-- ========================================================== --}}
    {{-- ARASUVEL ROOFINGS WEB TEMPLATE                             --}}
    {{-- Fonts: Poppins, Montserrat, Open Sans, Roboto              --}}
    {{-- ========================================================== --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans:wght@400;600;700&family=Poppins:wght@600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        .ar-estimate-wrapper {
            max-width: 860px;
            margin: 0 auto;
            background: #ffffff;
            color: #1e293b;
            font-family: 'Open Sans', sans-serif;
            border: 1px solid #e2e8f0;
            box-shadow: 0 12px 35px rgba(11, 61, 117, 0.08);
            overflow: hidden;
        }
        .ar-letterhead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 28px 14px 0;
            background: #ffffff;
            gap: 16px;
        }
        .ar-logo-col {
            width: 31%;
            padding-right: 14px;
            border-right: 1.5px solid #0b3d75;
            text-align: center;
        }
        .ar-logo-col img {
            width: 100%;
            max-width: 245px;
            height: auto;
            display: block;
        }
        .ar-info-col {
            width: 47%;
        }
        .ar-company-heading {
            font-family: 'Poppins', sans-serif;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.1;
            margin: 0 0 4px 0;
            letter-spacing: 0.4px;
        }
        .ar-navy { color: #0b3d75; }
        .ar-amber { color: #f59e0b; }
        .ar-tagline {
            font-family: 'Montserrat', sans-serif;
            font-size: 8.5px;
            font-weight: 600;
            letter-spacing: 0.9px;
            color: #475569;
            text-transform: uppercase;
            line-height: 1.45;
            margin-bottom: 10px;
        }
        .ar-contact-row {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 4px;
            font-family: 'Open Sans', sans-serif;
            font-size: 11px;
            color: #334155;
            line-height: 1.35;
        }
        .ar-icon-circle {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #0b3d75;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .ar-gstin-col {
            width: 22%;
            display: flex;
            justify-content: flex-end;
        }
        .ar-gstin-box {
            background: #f8fafc;
            border: 1px solid #dbe2ea;
            border-radius: 6px;
            padding: 10px 16px;
            text-align: center;
            width: 100%;
        }
        .ar-gstin-label {
            font-family: 'Montserrat', sans-serif;
            font-size: 8.5px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .ar-gstin-val {
            font-family: 'Roboto', sans-serif;
            font-size: 11.5px;
            font-weight: 700;
            color: #0b3d75;
        }
        .ar-split-bar {
            display: flex;
            height: 6px;
            width: 100%;
        }
        .ar-split-navy { width: 76%; background: #0b3d75; }
        .ar-split-amber { width: 24%; background: #f59e0b; }
        .ar-body {
            padding: 20px 30px 28px;
        }
        .ar-doc-pill {
            background: #0b3d75;
            color: #ffffff;
            text-align: center;
            font-family: 'Montserrat', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            letter-spacing: 3.5px;
            padding: 9px 0;
            border-radius: 6px;
            margin-bottom: 16px;
            text-transform: uppercase;
        }
        .ar-meta-box {
            background: #f8fafc;
            border: 1px solid #dbe2ea;
            border-radius: 6px;
            display: flex;
            margin-bottom: 16px;
            overflow: hidden;
        }
        .ar-meta-left {
            width: 50%;
            padding: 14px 18px;
            border-right: 1px solid #dbe2ea;
        }
        .ar-meta-right {
            width: 50%;
            padding: 14px 18px;
        }
        .ar-micro-label {
            font-family: 'Montserrat', sans-serif;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .ar-client-name {
            font-family: 'Open Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2px;
        }
        .ar-body-text {
            font-family: 'Open Sans', sans-serif;
            font-size: 12.5px;
            color: #334155;
            line-height: 1.5;
        }
        .ar-meta-num {
            font-family: 'Roboto', sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }
        .ar-items-wrap {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            margin: 12px 0 14px;
        }
        .ar-items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ar-items-table thead th {
            background: #0b3d75;
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            padding: 10px 14px;
            border: none;
        }
        .ar-items-table tbody td {
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #334155;
            vertical-align: middle;
        }
        .ar-items-table tbody tr:first-child td { border-top: none; }
        .ar-items-table tbody tr:last-child td { border-bottom: none; }
        .ar-items-table tbody td:first-child { border-left: none; }
        .ar-items-table tbody td:last-child { border-right: none; }
        .ar-num {
            font-family: 'Roboto', sans-serif;
        }
        .ar-totals-wrap {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px;
        }
        .ar-totals-box {
            width: 42%;
            min-width: 280px;
        }
        .ar-totals-mini {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .ar-totals-mini td {
            border: none;
            padding: 3px 6px;
            font-size: 12px;
            color: #475569;
        }
        .ar-total-banner {
            background: #0b3d75;
            border-bottom: 4px solid #f59e0b;
            border-radius: 6px;
            padding: 12px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #ffffff;
        }
        .ar-total-banner-lbl {
            font-family: 'Montserrat', sans-serif;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #e2e8f0;
        }
        .ar-total-banner-val {
            font-family: 'Roboto', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
        }
        .ar-notes-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #0b3d75;
            border-radius: 4px;
            padding: 14px 18px;
            margin-bottom: 18px;
        }
        .ar-notes-list {
            margin: 0;
            padding-left: 18px;
            font-family: 'Open Sans', sans-serif;
            font-size: 12px;
            line-height: 1.65;
            color: #1e293b;
        }
        .ar-notes-list li.ar-red-note {
            color: #b91c1c;
            font-weight: 600;
        }
        .ar-sec-heading {
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #0b3d75;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .ar-sign-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin: 28px 0 24px;
        }
        .ar-sign-col {
            width: 35%;
            text-align: center;
        }
        .ar-sign-company {
            font-family: 'Montserrat', sans-serif;
            font-size: 9.5px;
            font-weight: 600;
            color: #0b3d75;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 26px;
        }
        .ar-sign-line {
            border-top: 1px solid #94a3b8;
            padding-top: 5px;
            font-family: 'Open Sans', sans-serif;
            font-size: 11px;
            color: #64748b;
        }
        .ar-account-box {
            width: 46%;
            min-width: 280px;
            background: #f8fafc;
            border: 1px solid #dbe2ea;
            border-radius: 6px;
            padding: 14px 18px;
        }
        .ar-account-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ar-account-table td {
            border: none;
            padding: 2.5px 0;
            font-size: 11.5px;
        }
        .ar-account-key {
            width: 90px;
            font-family: 'Open Sans', sans-serif;
            color: #64748b;
        }
        .ar-account-val {
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            color: #1e293b;
        }
        @media (max-width: 720px) {
            .ar-letterhead, .ar-meta-box, .ar-sign-row { flex-direction: column; align-items: stretch; }
            .ar-logo-col, .ar-info-col, .ar-gstin-col, .ar-meta-left, .ar-meta-right, .ar-sign-col, .ar-account-box, .ar-totals-box {
                width: 100%;
                border-right: none;
            }
            .ar-meta-left { border-bottom: 1px solid #dbe2ea; }
        }
    </style>

    <div class="ar-estimate-wrapper">
        {{-- Letterhead --}}
        <div class="ar-letterhead">
            <div class="ar-logo-col">
                <img src="{{ asset('images/arasuvel_logo.jpg') }}" alt="Arasuvel Roofings Logo">
            </div>
            <div class="ar-info-col">
                <h2 class="ar-company-heading">
                    <span class="ar-navy">ARASUVEL</span> <span class="ar-amber">ROOFINGS</span>
                </h2>
                <div class="ar-tagline">
                    TENSILE STRUCTURES &nbsp;|&nbsp; PEB STEEL STRUCTURES<br>
                    PUFF / METAL ROOFINGS &nbsp;|&nbsp; AWNINGS &amp; CANOPY
                </div>
                <div class="ar-contact-row">
                    <span class="ar-icon-circle"><i class="bi bi-geo-alt-fill"></i></span>
                    <span>108/1B, Ground Floor, Mount Poonamallee High Road,<br>Porur, Chennai - 600116</span>
                </div>
                <div class="ar-contact-row">
                    <span class="ar-icon-circle"><i class="bi bi-telephone-fill"></i></span>
                    <span class="ar-num">9841911186, 7339411186</span>
                </div>
                <div class="ar-contact-row">
                    <span class="ar-icon-circle"><i class="bi bi-globe"></i></span>
                    <span>www.arasuvelroofings.com</span>
                </div>
                <div class="ar-contact-row mb-0">
                    <span class="ar-icon-circle"><i class="bi bi-envelope-fill"></i></span>
                    <span>arasuvelroofings@gmail.com</span>
                </div>
            </div>
            <div class="ar-gstin-col">
                <div class="ar-gstin-box">
                    <div class="ar-gstin-label">GSTIN</div>
                    <div class="ar-gstin-val">33AJAPJ6193N1ZX</div>
                </div>
            </div>
        </div>

        <div class="ar-split-bar">
            <div class="ar-split-navy"></div>
            <div class="ar-split-amber"></div>
        </div>

        <div class="ar-body">
            {{-- ESTIMATE Banner --}}
            <div class="ar-doc-pill">E S T I M A T E</div>

            {{-- Meta Box --}}
            <div class="ar-meta-box">
                <div class="ar-meta-left">
                    <div class="ar-micro-label">ESTIMATE FOR</div>
                    <div class="ar-client-name">{{ $estimate->customer_name }}</div>
                    <div class="ar-body-text">{{ $estimate->customer_address }}</div>
                    <div class="ar-body-text">Mobile: <span class="ar-num">{{ $estimate->mobile }}</span></div>
                </div>
                <div class="ar-meta-right">
                    <div class="ar-micro-label">ESTIMATE NO.</div>
                    <div class="ar-meta-num mb-2">{{ $estimate->estimate_no }}</div>
                    <div class="ar-micro-label">DATE</div>
                    <div class="ar-meta-num">{{ $estimate->estimate_date ? \Carbon\Carbon::parse($estimate->estimate_date)->format('Y-m-d') : '—' }}</div>
                </div>
            </div>

            {{-- Description --}}
            @if($estimate->description)
                <div class="ar-body-text mb-2">{!! nl2br(e($estimate->description)) !!}</div>
            @endif

            {{-- Items Table --}}
            <div class="ar-items-wrap">
                <table class="ar-items-table">
                    <thead>
                        <tr>
                            <th style="text-align:left; width:40%;">LOCATION</th>
                            <th style="text-align:center; width:20%;">AREA</th>
                            <th style="text-align:center; width:20%;">RATE</th>
                            <th style="text-align:right; width:20%;">VALUE (₹)</th>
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
                                        <div class="text-muted small fw-normal mt-1">{!! nl2br(e($item->description)) !!}</div>
                                    @endif
                                </td>
                                <td class="ar-num" style="text-align:center;">{{ $fmtArea }} {{ strtoupper($item->unit) }}</td>
                                <td class="ar-num" style="text-align:center;">₹{{ format_inr($item->rate) }} / {{ strtoupper($item->unit) }}</td>
                                <td class="ar-num" style="text-align:right; font-weight:700; color:#1e293b;">{{ format_inr($item->value) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Totals --}}
            <div class="ar-totals-wrap">
                <div class="ar-totals-box">
                    <table class="ar-totals-mini">
                        @if(($estimate->discount ?? 0) > 0 || ($estimate->transport_charges ?? 0) > 0)
                            <tr>
                                <td style="text-align:right;">Subtotal</td>
                                <td class="ar-num" style="text-align:right; width:130px;">{{ format_inr($subtotal) }}</td>
                            </tr>
                        @endif
                        @if(($estimate->discount ?? 0) > 0)
                            <tr>
                                <td style="text-align:right; color:#b91c1c;">Discount</td>
                                <td class="ar-num" style="text-align:right; color:#b91c1c;">- {{ format_inr($estimate->discount) }}</td>
                            </tr>
                        @endif
                        @if(($estimate->transport_charges ?? 0) > 0)
                            <tr>
                                <td style="text-align:right;">Transportation Charges</td>
                                <td class="ar-num" style="text-align:right;">{{ format_inr($estimate->transport_charges) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td style="text-align:right;">GST {{ (int) $estimate->gst_percent }}%</td>
                            <td class="ar-num" style="text-align:right; width:130px;">{{ format_inr($estimate->gst_amount) }}</td>
                        </tr>
                    </table>
                    <div class="ar-total-banner">
                        <span class="ar-total-banner-lbl">TOTAL</span>
                        <span class="ar-total-banner-val">₹ {{ format_inr($estimate->net_total) }}</span>
                    </div>
                </div>
            </div>

            {{-- Notes Callout --}}
            <div class="ar-notes-card">
                <ul class="ar-notes-list">
                    <li><strong>Total Value:</strong> <span class="ar-num">₹ {{ format_inr($estimate->net_total) }}/-</span></li>
                    <li>(Rupees: {{ $amountWords }})</li>
                    <li class="ar-red-note">FINISHED AREA WILL BE TAKEN FOR FINAL MEASUREMENT.</li>
                    <li class="ar-red-note">TRANSPORTATION CHARGES WILL BE EXTRA.</li>
                    <li class="ar-red-note">CIVIL WORK OR SCAFFOLDING, IF REQUIRED, WILL BE UNDER CLIENT'S SCOPE.</li>
                    @if($estimate->notes && $estimate->notes->count())
                        @foreach($estimate->notes as $note)
                            <li>{{ $note->note }}</li>
                        @endforeach
                    @endif
                </ul>
            </div>

            {{-- Payment Terms --}}
            <div class="ar-sec-heading">PAYMENT TERMS</div>
            <ul class="ar-notes-list mb-4">
                <li>60% Advance</li>
                <li>30% on Progress</li>
                <li>10% on Completion</li>
            </ul>

            {{-- Signatures --}}
            <div class="ar-sign-row">
                <div class="ar-sign-col">
                    <div class="ar-sign-company">FOR ARASUVEL ROOFINGS</div>
                    @if(!empty($estimate->estimatedby))
                        <div class="small fw-semibold text-dark mb-1">{{ $estimate->estimatedby }}</div>
                    @endif
                    <div class="ar-sign-line">Authorized Signatory</div>
                </div>
                <div class="ar-sign-col">
                    <div class="ar-sign-line">Customer Signature</div>
                </div>
            </div>

            {{-- Account Details --}}
            <div class="ar-account-box">
                <div class="ar-sec-heading mb-2">ACCOUNT DETAILS</div>
                <table class="ar-account-table">
                    <tr>
                        <td class="ar-account-key">Name</td>
                        <td class="ar-account-val" style="font-weight:700;">ARASUVEL ROOFINGS</td>
                    </tr>
                    <tr>
                        <td class="ar-account-key">A/C No.</td>
                        <td class="ar-account-val">610 930 7000 2821</td>
                    </tr>
                    <tr>
                        <td class="ar-account-key">Bank</td>
                        <td class="ar-account-val">Canara Bank</td>
                    </tr>
                    <tr>
                        <td class="ar-account-key">Branch</td>
                        <td class="ar-account-val">Porur</td>
                    </tr>
                    <tr>
                        <td class="ar-account-key">IFSC Code</td>
                        <td class="ar-account-val">CNRB0002950</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
@else
    {{-- ========================================================== --}}
    {{-- AMUDHA DECORS EXECUTIVE TEMPLATE (NEW DESIGN)              --}}
    {{-- Fonts: Playfair Display, Cinzel, Montserrat, Lato          --}}
    {{-- ========================================================== --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Lato:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        .ad-estimate-wrapper {
            max-width: 860px;
            margin: 0 auto;
            background: #ffffff;
            color: #1e293b;
            font-family: 'Lato', sans-serif;
            border: 1px solid #e5e0d8;
            box-shadow: 0 12px 35px rgba(16, 40, 84, 0.08);
            overflow: hidden;
        }
        .ad-top-bar {
            display: flex;
            height: 8px;
            width: 100%;
        }
        .ad-top-bar-navy {
            width: 74%;
            background: #102854;
        }
        .ad-top-bar-maroon {
            width: 26%;
            background: #7a181c;
        }
        .ad-letterhead {
            background: #fcfaf6;
            padding: 22px 36px 20px;
            border-bottom: 3px solid #102854;
            position: relative;
        }
        .ad-letterhead::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: -3px;
            width: 26%;
            height: 3px;
            background: #7a181c;
        }
        .ad-letterhead-grid {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .ad-logo-col {
            width: 31%;
            text-align: center;
            padding-right: 18px;
            border-right: 1px solid #d4b98c;
        }
        .ad-logo-col img {
            max-width: 195px;
            width: 100%;
            height: auto;
        }
        .ad-company-col {
            width: 69%;
        }
        .ad-company-name {
            font-family: 'Cinzel', serif;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 1.5px;
            line-height: 1.1;
            margin: 0 0 3px 0;
        }
        .ad-company-name .ad-navy { color: #102854; }
        .ad-company-name .ad-maroon { color: #7a181c; }
        .ad-tagline {
            font-family: 'Montserrat', sans-serif;
            font-size: 8.5px;
            font-weight: 600;
            letter-spacing: 2.2px;
            color: #9a7b4f;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .ad-contact-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ad-contact-table td {
            border: none;
            padding: 2px 0;
            vertical-align: top;
            font-size: 11.5px;
            line-height: 1.45;
            color: #334155;
        }
        .ad-contact-label {
            width: 82px;
            font-family: 'Montserrat', sans-serif;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #8b7355;
            text-transform: uppercase;
            padding-top: 3px !important;
        }
        .ad-body {
            padding: 26px 36px 28px;
        }
        .ad-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 18px;
        }
        .ad-main-title {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 600;
            color: #102854;
            line-height: 1;
            margin: 0;
        }
        .ad-meta-group {
            display: flex;
            gap: 28px;
            text-align: right;
        }
        .ad-meta-label {
            font-family: 'Montserrat', sans-serif;
            font-size: 8.5px;
            font-weight: 600;
            letter-spacing: 1.4px;
            color: #8b7d6b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .ad-meta-val {
            font-family: 'Lato', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
        }
        .ad-client-card {
            background: #fbfaf7;
            border: 1px solid #e5dfd5;
            border-radius: 6px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 22px;
        }
        .ad-client-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            color: #102854;
            margin: 2px 0 4px 0;
        }
        .ad-client-addr {
            font-family: 'Lato', sans-serif;
            font-size: 12.5px;
            color: #475569;
        }
        .ad-client-phone {
            font-family: 'Lato', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            color: #102854;
            margin-top: 3px;
        }
        .ad-section-label {
            font-family: 'Montserrat', sans-serif;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 1.6px;
            color: #7a181c;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .ad-scope-text {
            font-family: 'Lato', sans-serif;
            font-size: 13px;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 20px;
        }
        .ad-items-wrap {
            border: 1px solid #e2ddd3;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 18px;
        }
        .ad-items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ad-items-table thead th {
            background: #102854;
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            padding: 11px 14px;
            border: none;
        }
        .ad-items-table tbody td {
            padding: 14px 14px;
            border: none;
            border-bottom: 1px solid #efece6;
            font-family: 'Lato', sans-serif;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
        }
        .ad-items-table tbody tr:last-child td {
            border-bottom: none;
        }
        .ad-item-title {
            font-weight: 700;
            color: #102854;
            font-size: 13.5px;
        }
        .ad-totals-row {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 24px;
        }
        .ad-totals-box {
            width: 46%;
            min-width: 280px;
        }
        .ad-totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ad-totals-table td {
            border: none;
            padding: 4px 0;
            font-family: 'Lato', sans-serif;
            font-size: 12.5px;
            color: #475569;
        }
        .ad-totals-divider td {
            border-top: 1.5px solid #d4b98c;
            padding-top: 10px !important;
        }
        .ad-total-label {
            font-family: 'Montserrat', sans-serif !important;
            font-size: 10.5px !important;
            font-weight: 700;
            letter-spacing: 2px;
            color: #8b7d6b !important;
            text-transform: uppercase;
            vertical-align: middle;
        }
        .ad-total-figure {
            font-family: 'Playfair Display', 'DejaVu Sans', serif !important;
            font-size: 25px !important;
            font-weight: 700;
            color: #102854 !important;
            text-align: right;
            line-height: 1.1;
        }
        .ad-words-line {
            font-family: 'Lato', sans-serif;
            font-style: italic;
            font-size: 11px;
            color: #64748b;
            text-align: right;
            margin-top: 4px;
        }
        .ad-terms-payment-grid {
            display: flex;
            gap: 28px;
            margin-bottom: 26px;
        }
        .ad-terms-col {
            width: 53%;
        }
        .ad-payment-col {
            width: 47%;
        }
        .ad-terms-list {
            margin: 0;
            padding-left: 16px;
            font-family: 'Lato', sans-serif;
            font-size: 12px;
            line-height: 1.65;
            color: #334155;
        }
        .ad-terms-list li {
            margin-bottom: 3px;
        }
        .ad-milestones-grid {
            display: flex;
            gap: 10px;
            margin-top: 6px;
        }
        .ad-milestone-card {
            flex: 1;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 12px 6px;
            text-align: center;
            background: #ffffff;
        }
        .ad-milestone-card.ad-milestone-maroon {
            border-color: #9f3a3e;
        }
        .ad-milestone-pct {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 600;
            color: #102854;
            line-height: 1.1;
            margin-bottom: 4px;
        }
        .ad-milestone-maroon .ad-milestone-pct {
            color: #7a181c;
        }
        .ad-milestone-txt {
            font-family: 'Montserrat', sans-serif;
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 0.9px;
            color: #64748b;
            text-transform: uppercase;
        }
        .ad-sign-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 22px;
            padding-top: 6px;
        }
        .ad-sign-box {
            width: 40%;
        }
        .ad-sign-for {
            font-family: 'Lato', sans-serif;
            font-size: 11px;
            color: #64748b;
            margin-bottom: 6px;
        }
        .ad-sign-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            color: #7a181c;
            margin-bottom: 6px;
        }
        .ad-sign-line {
            border-top: 1px solid #94a3b8;
            padding-top: 5px;
            font-family: 'Lato', sans-serif;
            font-size: 11px;
            color: #64748b;
        }
        .ad-rtgs-card {
            background: #fbfaf7;
            border: 1px solid #e5dfd5;
            border-radius: 6px;
            padding: 12px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .ad-rtgs-label {
            font-family: 'Montserrat', sans-serif;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: #7a181c;
            text-transform: uppercase;
        }
        .ad-rtgs-key {
            font-family: 'Lato', sans-serif;
            font-size: 10.5px;
            color: #8b7d6b;
        }
        .ad-rtgs-val {
            font-family: 'Lato', sans-serif;
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
        }
        .ad-footer-bar {
            background: #7a181c;
            color: #ffffff;
            text-align: center;
            padding: 10px 16px;
            font-family: 'Montserrat', sans-serif;
            font-size: 8.5px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        @media (max-width: 720px) {
            .ad-letterhead-grid, .ad-title-row, .ad-client-card, .ad-terms-payment-grid, .ad-sign-row, .ad-rtgs-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            .ad-logo-col, .ad-company-col, .ad-terms-col, .ad-payment-col, .ad-sign-box, .ad-totals-box {
                width: 100%;
                border-right: none;
                padding-right: 0;
            }
            .ad-meta-group { text-align: left; }
        }
    </style>

    <div class="ad-estimate-wrapper">
        {{-- Top Dual-Color Accent Strip --}}
        <div class="ad-top-bar">
            <div class="ad-top-bar-navy"></div>
            <div class="ad-top-bar-maroon"></div>
        </div>

        {{-- Letterhead --}}
        <div class="ad-letterhead">
            <div class="ad-letterhead-grid">
                <div class="ad-logo-col">
                    <img src="{{ asset('images/Logo-removebg-preview.png') }}" alt="Amudha Decors Logo">
                </div>
                <div class="ad-company-col">
                    <h2 class="ad-company-name">
                        <span class="ad-navy">AMUDHA</span> <span class="ad-maroon">DECORS</span>
                    </h2>
                    <div class="ad-tagline">BUILD ON STEEL, DRIVEN BY QUALITY</div>

                    <table class="ad-contact-table">
                        <tr>
                            <td class="ad-contact-label">GSTIN</td>
                            <td><strong style="color:#102854;">33AANPS2720G1ZS</strong></td>
                        </tr>
                        <tr>
                            <td class="ad-contact-label">ADDRESS</td>
                            <td>
                                &bull; 108/1, Mount Poonamallee High Road, Porur, Chennai – 600116<br>
                                &bull; 2/27, Krishna Industrial Estate, 4th Cross Street, Porur Gardens Phase-2, Vanagaram, Chennai – 600095
                            </td>
                        </tr>
                        <tr>
                            <td class="ad-contact-label">PHONE</td>
                            <td>+91 98410 11186 &middot; 98419 11186 &middot; 98415 11186</td>
                        </tr>
                        <tr>
                            <td class="ad-contact-label">EMAIL</td>
                            <td>sales@amudhadecors.com &middot; admin@amudhadecors.com</td>
                        </tr>
                        <tr>
                            <td class="ad-contact-label">WEB</td>
                            <td>www.amudhadecors.com</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Main Body --}}
        <div class="ad-body">
            {{-- Estimate Title & Meta --}}
            <div class="ad-title-row">
                <h1 class="ad-main-title">Estimate</h1>
                <div class="ad-meta-group">
                    <div>
                        <div class="ad-meta-label">ESTIMATE NO.</div>
                        <div class="ad-meta-val">{{ $estimate->estimate_no }}</div>
                    </div>
                    <div>
                        <div class="ad-meta-label">DATE</div>
                        <div class="ad-meta-val">{{ $estDateFormatted }}</div>
                    </div>
                </div>
            </div>

            {{-- Prepared For Card --}}
            <div class="ad-client-card">
                <div>
                    <div class="ad-meta-label">PREPARED FOR</div>
                    <div class="ad-client-name">{{ $estimate->customer_name }}</div>
                    <div class="ad-client-addr">{{ $estimate->customer_address }}</div>
                </div>
                <div style="text-align: right;">
                    <div class="ad-meta-label">CONTACT</div>
                    <div class="ad-client-phone">{{ $estimate->mobile }}</div>
                </div>
            </div>

            {{-- Scope of Work --}}
            @if($estimate->description)
                <div class="ad-section-label">SCOPE OF WORK</div>
                <div class="ad-scope-text">
                    {!! nl2br(e($estimate->description)) !!}
                </div>
            @endif

            {{-- Items Table --}}
            <div class="ad-items-wrap">
                <table class="ad-items-table">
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
                                    <div class="ad-item-title">{{ $item->location }}</div>
                                    @if(!empty($item->description))
                                        <div class="text-muted small mt-1">{!! nl2br(e($item->description)) !!}</div>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    {{ rtrim(rtrim(number_format($item->area, 2), '0'), '.') }} {{ strtolower($item->unit) }}
                                </td>
                                <td style="text-align:right;">
                                    ₹ {{ format_inr($item->rate) }} / {{ strtolower($item->unit) }}
                                </td>
                                <td style="text-align:right; font-weight:700; color:#102854;">
                                    {{ format_inr($item->value) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Totals --}}
            <div class="ad-totals-row">
                <div class="ad-totals-box">
                    <table class="ad-totals-table">
                        <tr>
                            <td>Subtotal</td>
                            <td style="text-align:right; font-weight:600; color:#1e293b;">₹ {{ format_inr($subtotal) }}</td>
                        </tr>
                        @if(($estimate->discount ?? 0) > 0)
                            <tr>
                                <td style="color:#7a181c;">Discount</td>
                                <td style="text-align:right; font-weight:600; color:#7a181c;">- ₹ {{ format_inr($estimate->discount) }}</td>
                            </tr>
                        @endif
                        @if(($estimate->transport_charges ?? 0) > 0)
                            <tr>
                                <td>Transportation Charges</td>
                                <td style="text-align:right; font-weight:600; color:#1e293b;">₹ {{ format_inr($estimate->transport_charges) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td>GST @ {{ (int) $estimate->gst_percent }}%</td>
                            <td style="text-align:right; font-weight:600; color:#1e293b;">₹ {{ format_inr($estimate->gst_amount) }}</td>
                        </tr>
                        <tr class="ad-totals-divider">
                            <td class="ad-total-label">TOTAL</td>
                            <td class="ad-total-figure">₹ {{ format_inr($estimate->net_total) }}</td>
                        </tr>
                    </table>
                    <div class="ad-words-line">
                        Rupees {{ str_replace(' Rupees ', ' ', $amountWords) }}
                    </div>
                </div>
            </div>

            {{-- Terms & Payment Schedule --}}
            <div class="ad-terms-payment-grid">
                <div class="ad-terms-col">
                    <div class="ad-section-label">TERMS &amp; CONDITIONS</div>
                    <ul class="ad-terms-list">
                        <li>The final bill will be based on the actual finished area, as measured on completion.</li>
                        <li>Transportation charges are extra.</li>
                        <li>Scaffolding work, if needed, is under client's scope.</li>
                        <li>Civil work, if needed, is under client's scope.</li>
                        <li>This estimate is valid for 30 days from the date of issue.</li>
                        @if($estimate->notes && $estimate->notes->count())
                            @foreach($estimate->notes as $note)
                                <li>{{ $note->note }}</li>
                            @endforeach
                        @endif
                    </ul>
                </div>
                <div class="ad-payment-col">
                    <div class="ad-section-label">PAYMENT SCHEDULE</div>
                    <div class="ad-milestones-grid">
                        <div class="ad-milestone-card">
                            <div class="ad-milestone-pct">60%</div>
                            <div class="ad-milestone-txt">ADVANCE</div>
                        </div>
                        <div class="ad-milestone-card">
                            <div class="ad-milestone-pct">30%</div>
                            <div class="ad-milestone-txt">PROGRESS</div>
                        </div>
                        <div class="ad-milestone-card ad-milestone-maroon">
                            <div class="ad-milestone-pct">10%</div>
                            <div class="ad-milestone-txt">COMPLETION</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Authorised Signature --}}
            <div class="ad-sign-row">
                <div class="ad-sign-box">
                    <div class="ad-sign-for">For Amudha Decors</div>
                    <div class="ad-sign-name">{{ $estimate->estimatedby }}</div>
                    <div class="ad-sign-line">Authorised Signatory</div>
                </div>
                <div class="ad-sign-box" style="text-align:right;">
                    <div class="ad-sign-line">Customer Seal &amp; Signature</div>
                </div>
            </div>

            {{-- RTGS Card --}}
            <div class="ad-rtgs-card">
                <div class="ad-rtgs-label">RTGS DETAILS</div>
                <div>
                    <div class="ad-rtgs-key">Name</div>
                    <div class="ad-rtgs-val">Amudha Decors</div>
                </div>
                <div>
                    <div class="ad-rtgs-key">A/C No.</div>
                    <div class="ad-rtgs-val">610 930 7000 1293</div>
                </div>
                <div>
                    <div class="ad-rtgs-key">Bank / Branch</div>
                    <div class="ad-rtgs-val">Canara Bank, Porur</div>
                </div>
                <div>
                    <div class="ad-rtgs-key">IFSC</div>
                    <div class="ad-rtgs-val">CNRB0002950</div>
                </div>
            </div>
        </div>

        {{-- Footer Strip --}}
        <div class="ad-footer-bar">
            PEB STRUCTURES &nbsp;&bull;&nbsp; TENSILE ROOFINGS &nbsp;&bull;&nbsp; CANOPY &amp; AWNINGS &nbsp;&bull;&nbsp; MS GLASS STRUCTURES
        </div>
    </div>
@endif
