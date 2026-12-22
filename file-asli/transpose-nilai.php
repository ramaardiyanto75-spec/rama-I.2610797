<?php
// nilai: 3 mahasiswa x 4 mapel
$A = [[85,70,90,75], [60,80,65,88], [92,78,84,70]];
$AT = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $AT[$k][$b] = $A[$b][$k];
    }
}

// hasil: 4 mapel x 3 mahasiswa
foreach ($AT as $baris) {
    echo implode("\t", $baris) . "\n";
}
