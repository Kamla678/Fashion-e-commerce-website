<?php
if (!function_exists('money')) {
    /** Format an amount with the store currency, e.g. "3,900 EGP" / "3,900 ج.م". */
    function money(float|int|string|null $amount, int $decimals = 2): string
    {
        return number_format((float) $amount, $decimals).' '.__(config('shop.currency_symbol'));
    }
}
