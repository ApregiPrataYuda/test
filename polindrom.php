<?php 

function isPolindrom($nomor) {
    return $nomor == strrev($nomor);
}

$mak = 0;

for ($i = 100; $i < 1000; $i++) {
    for ($j = $i; $j < 1000; $j++) { // mulai dari $i biar ga dobel
        $hasil = $i * $j;

        if ($hasil > $mak && isPolindrom($hasil)) {
            $mak = $hasil;
        }
    }
}

echo "Palindrome terbesar: " . $mak;

?>