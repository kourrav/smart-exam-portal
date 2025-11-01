<?php

if (! function_exists('format_price')) {
    /**
     * Format a decimal price with 2 decimals and thousand separators and show the global currency symbol.
     *
     * @param  float|int|null  $value
     * @param  bool  $withSymbol  true to include global currency symbol, false for raw number
     * @return string
     */
    function format_price($value, $withSymbol = true)
    {
        $val = $value === null ? 0 : (float) $value;
        $formatted = number_format($val, 2, '.', ',');

        if ($withSymbol) {
            $symbol = config('currency.symbol', '₹');
            return $symbol . $formatted;
        }

        return $formatted;
    }
}