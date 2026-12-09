@php
    $isArasuvel = ($estimate->company ?? 'Amudha Decors') === 'Arasuvel Roofings';
    $headerPath = $isArasuvel ? public_path('images/arasuvel_header.jpg') : public_path('images/header_2.jpg');
    $companyUpper = $isArasuvel ? 'ARASUVEL ROOFINGS' : 'AMUDHA DECORS';
    $companyGstin = $isArasuvel ? '33AJAPJ6193N1ZX' : '33AANPS2720G1ZS';
@endphp
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }

        .header {
            text-align: center;
            line-height: 1.5;
        }

        .header h2 {
            margin: 0;
            color: maroon;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        .no-border td {
            border: none;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .red {
            color: red;
        }

    </style>
</head>

<body>

    <!-- HEADER -->
    <table class="no-border">
        <tr>
            <td width="100%">
                <img src="{{ $headerPath }}" width="100%">
            </td>
        </tr>
    </table>
    <hr>
    <h6 class="text-center">ESTIMATE</h6>
    <!-- TO DETAILS -->
    <table class="no-border">
        <tr>
            <td width="60%">
                <b>TO:</b><br>
                {{ $estimate->customer_name }}<br>
                {{ $estimate->customer_address }}<br>
                MOBILE NO: {{ $estimate->mobile }}
            </td>
            <td width="40%">
                <b>EST NO:</b> {{ $estimate->estimate_no }}<br>
                <b>DATE:</b> {{ $estimate->estimate_date }}<br>
                <b>GSTIN:</b> {{ $companyGstin }}
            </td>
        </tr>
    </table>

    <br>

    <!-- DESCRIPTION -->
    <p>
        {!! nl2br(e($estimate->description)) !!}
    </p>

    <!-- ITEMS TABLE -->
    <table>

        <tr>
            <th>Location</th>
            <th>Area</th>
            <th>Rate </th>
            <th>Value (Rs)</th>
        </tr>


        @foreach($estimate->items as $item)
        <tr class="text-center">
            <td>{{ $item->location }}</td>
            <td>{{ rtrim(rtrim(number_format($item->area, 2), '0'), '.') }} {{ $item->unit }}</td>
            <!-- <td>{{ $item->area }} Sq.ft</td> -->
            <td class="text-right">{{ number_format($item->rate,2) }}/- (Per {{ $item->unit }})</td>
            <td class="text-right">{{ number_format($item->value,2) }}</td>
        </tr>
        @endforeach

        <tr>
            <td colspan="3" class="text-right">
                GST {{ (int) $estimate->gst_percent }}%
            </td>
            <td class="text-right">
                {{ number_format($estimate->gst_amount,2) }}
            </td>
        </tr>

        @if($estimate->transport_charges > 0)

        <tr>
            <td colspan="3" class="text-right">
                Transportation Charges
            </td>
            <td class="text-right">
                {{ number_format($estimate->transport_charges,2) }}
            </td>
        </tr>

        @endif

        <tr>
            <td colspan="3" class="text-right">
                <b>Total</b>
            </td>
            <td class="text-right">
                <b>{{ number_format($estimate->net_total,2) }}</b>
            </td>
        </tr>
    </table>

    <br>

    <!-- NOTES -->
    <ul>
        <li><b>Total Value:</b> Rs. {{ number_format($estimate->net_total,2) }}/-</li>
        <li>(Rupees: {{ $amountWords }})</li>
        <li class="red">FINISHED AREA WILL BE TAKEN FOR FINAL MEASUREMENT.</li>
        <li class="red">Transportation charges will be extra.</li>
        <li><b>NOTE:</b> NO CIVIL WORK & SCAFFOLDING WILL BE EXTRA</li>
    </ul>

    <!-- PAYMENT TERMS -->
    <b>PAYMENT TERMS</b>
    <ul>
        <li>50% ADVANCE</li>
        <li>40% ON PROGRESS</li>
        <li>10% ON COMPLETION</li>
    </ul>

    <br><br>

    <table class="no-border">
        <tr>
            <td>
                FOR {{ $companyUpper }}<br>
                <h5>{{$estimate->estimatedby}}</h5>
                <b>AUTHORISED SIGNATORY</b>
            </td>
            <td class="text-right">
                CUSTOMER<br>
                SEAL & SIGNATURE
            </td>
        </tr>
    </table>
    <br>
    <table class="no-border mt-20">
        <tr>
            <td><b>RTGS DETAILS</b></td>
        </tr>
        <tr>
            <td>NAME: {{ $isArasuvel ? 'ARASUVEL ROOFINGS' : 'AMUDHA DECORS' }}</td>
        </tr>
        <tr>
            <td>A/C NO: {{ $isArasuvel ? '610 930 7000 2821' : '610 930 7000 1293' }}</td>
        </tr>
        <tr>
            <td>BANK: CANARA BANK</td>
        </tr>
        <tr>
            <td>BRANCH: PORUR</td>
        </tr>
        <tr>
            <td>IFSC CODE: CNRB0002950</td>
        </tr>
    </table>

</body>
</html>
