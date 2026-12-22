<?php
// penjualan 3 produk x 4 minggu
$A = [[10,12,8,15], [5,7,6,9], [20,18,22,25]];
$B = [[8,9,11,10], [6,4,7,5], [15,20,17,19]];
$C = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $C[$b][$k] = $A[$b][$k] + $B[$b][$k];
    }
}

foreach ($C as $baris) {
    echo implode("\t", $baris) . "\n";
}
