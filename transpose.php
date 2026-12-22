<?php
// Nilai: 3 mahasiswa x 4 mapel
$A = [[85,70,90,75], [60,80,65,88], [92,78,84,70]];
$AT = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $AT[$k][$b] = $A[$b][$k];
    }
}

// Hasil transpose: 4 mapel x 3 mahasiswa
foreach ($AT as $k => $baris) {
    $rata = array_sum($baris) / count($baris);
    echo "Mapel " . ($k + 1) . ": " . implode("\t", $baris)
        . " | Rata-rata = " . number_format($rata, 2, ',', '.') . "\n";
}
