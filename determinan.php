<?php
// Fungsi determinan matriks 2 x 2
function determinan2x2($M) {
    $a = $M[0][0];
    $b = $M[0][1];
    $c = $M[1][0];
    $d = $M[1][1];
    return ($a * $d) - ($b * $c);
}

// Contoh matriks 2 x 2
$M = [[2,1], [1,3]];
$D = determinan2x2($M);

echo "Determinan = $D\n";
echo ($D != 0) ? "Jawaban tunggal\n" : "Tidak ada jawaban tunggal\n";
