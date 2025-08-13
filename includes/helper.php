<?php
function formatRupiah($number) {
    // Jika null atau empty, return 0
    if ($number === null || $number === '') {
        return 'Rp 0,00';
    }
    return 'Rp ' . number_format((float)$number, 2, ',', '.');
}
?>