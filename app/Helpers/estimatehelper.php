<?php

use App\Models\estimate;

if (!function_exists('generateEstimateNumber')) {
    function generateEstimateNumber($company = 'Amudha Decors')
    {
        $currentYear = date('Y');
        $currentMonth = date('n');

        if ($currentMonth >= 4) {
            $fyStart = $currentYear;
            $fyEnd = $currentYear + 1;
        } else {
            $fyStart = $currentYear - 1;
            $fyEnd = $currentYear;
        }

        $financialYear = $fyStart . '-' . substr($fyEnd, -2);
        $prefix = ($company === 'Arasuvel Roofings') ? 'AR' : 'AD';

        $lastEstimate = estimate::where('estimate_no', 'like', '%/' . $prefix . '/' . $financialYear)
            ->orderByDesc('id')
            ->first();

        if ($lastEstimate) {
            $parts = explode('/', $lastEstimate->estimate_no);
            $nextNumber = ((int) $parts[0]) + 1;
        } else {
            $nextNumber = 1;
        }

        return $nextNumber . '/' . $prefix . '/' . $financialYear;
    }
}

if (!function_exists('format_inr')) {
    function format_inr($amount)
    {
        $amount = (float) ($amount ?? 0);
        $negative = $amount < 0;
        $amount = abs($amount);

        $formatted = number_format($amount, 2, '.', '');
        [$intPart, $decPart] = explode('.', $formatted);

        if (strlen($intPart) > 3) {
            $lastThree = substr($intPart, -3);
            $restUnits = substr($intPart, 0, -3);
            $restUnits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $restUnits);
            $intFormatted = $restUnits . ',' . $lastThree;
        } else {
            $intFormatted = $intPart;
        }

        return ($negative ? '-' : '') . $intFormatted . '.' . $decPart;
    }
}
