<?php

if (! function_exists('hitung_diskon')) {
    
    function hitung_diskon($harga_asli, $diskon)
    {
        
        if ($diskon > 0) {
            $potongan = $harga_asli * ($diskon / 100);
            return $harga_asli - $potongan;
        }
        return $harga_asli;
    }
}

if (! function_exists('hitung_biaya_jasa')) {
    function hitung_biaya_jasa($total_harga)
    {
        if ($total_harga <= 10000000) {
            return $total_harga * 0.01;
        } else {
            return $total_harga * 0.02;
        }
    }
}

if (! function_exists('hitung_diskon_voucher')) {
    function hitung_diskon_voucher($total_harga, $voucher_code)
    {
        $diskon = 0;
        $kode = $voucher_code ?? ''; 
        
        if ($kode === 'PROMO2025') {
            $diskon = 0.10; 
        } elseif ($kode === 'PROMO2026') {
            $diskon = 0.15; 
        } elseif ($kode === 'AKHIRTAHUN') {
            $diskon = 0.25; 
        }
        
        return $total_harga * $diskon;
    }
}

if (! function_exists('hitung_free_mouse')) {
    function hitung_free_mouse($total_harga)
    {
        if ($total_harga > 15000000) {
            return 150000;
        }
        return 0;
    }
}