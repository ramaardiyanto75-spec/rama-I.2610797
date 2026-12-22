<?php
// Penjualan 3 produk x 4 minggu dari tiga toko
$A = [[10,12,8,15], [5,7,6,9], [20,18,22,25]];
$B = [[8,9,11,10], [6,4,7,5], [15,20,17,19]];
// Data contoh Toko C (tidak ditentukan dalam soal)
$C = [[7,10,9,12], [4,5,8,6], [13,16,18,20]];
$total = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $total[$b][$k] = $A[$b][$k] + $B[$b][$k] + $C[$b][$k];
    }
}

echo "Total penjualan Toko A + B + C:\n";
foreach ($total as $baris) {
    echo implode("\t", $baris) . "\n";
}
