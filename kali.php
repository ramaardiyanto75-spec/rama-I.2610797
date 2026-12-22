<?php
// Penjualan: 3 toko x 3 produk
$penjualan = [[10,5,8], [7,9,4], [12,3,6]];
$harga = [[5000], [8000], [3000]];
$pendapatan = [];
$toko = ['A', 'B', 'C'];

for ($i = 0; $i < 3; $i++) {
    $pendapatan[$i][0] = 0;
    for ($k = 0; $k < 3; $k++) {
        $pendapatan[$i][0] += $penjualan[$i][$k] * $harga[$k][0];
    }
    echo "Toko " . $toko[$i] . ": Rp" .
        number_format($pendapatan[$i][0], 0, ',', '.') . "\n";
}
