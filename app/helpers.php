<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float $n, bool $short = false): string
    {
        if ($short && $n >= 1_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($n / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
        }

        return 'Rp '.number_format($n, 0, ',', '.');
    }
}
