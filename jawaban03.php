<?php

// Meningkatkan batas rekursi jaga-jaga inputnya panjang
ini_set('xdebug.max_nesting_level', 20000); 

function getMinChanges($chars, $l, $r) {
    // Base case: jika pointer bertemu atau melewati
    if ($l >= $r) {
        return 0;
    }

    // Jika beda cost 1, jika sama cost 0
    $cost = ($chars[$l] != $chars[$r]) ? 1 : 0;

    // Rekursif ke dalam
    return $cost + getMinChanges($chars, $l + 1, $r - 1);
}

function solveRecursive(&$chars, $l, $r, $k) {
    // Base case: pointer sudah melewati batas
    if ($l > $r) {
        return;
    }

    // Base case: pointer tepat di tengah (panjang ganjil)
    if ($l == $r) {
        if ($k > 0) {
            $chars[$l] = '9';
        }
        return;
    }

    // Cek kebutuhan perbaikan di masa depan (inner substring)
    $minOpsRemaining = getMinChanges($chars, $l + 1, $r - 1);

    // KASUS 1: Karakter Kiri dan Kanan SAMA
    if ($chars[$l] == $chars[$r]) {
        // Kita cek, apakah sisa k cukup untuk upgrade jadi '9'?
        // Biaya upgrade kalau sudah sama tapi bukan '9' adalah 2.
        // Syarat: k - 2 >= sisa masalah di dalam.
        if ($k - 2 >= $minOpsRemaining && $chars[$l] != '9') {
            $chars[$l] = '9';
            $chars[$r] = '9';
            solveRecursive($chars, $l + 1, $r - 1, $k - 2);
        } else {
            // Kalau gak cukup k, ya biarkan saja, lanjut ke dalam
            solveRecursive($chars, $l + 1, $r - 1, $k);
        }
    } 
    // KASUS 2: Karakter Kiri dan Kanan BEDA
    else {
        // Kita WAJIB keluar biaya setidaknya 1.
        // Cek apakah sekalian bisa upgrade jadi '9'?
        
        $costToMake9 = 0;
        if ($chars[$l] != '9') $costToMake9++;
        if ($chars[$r] != '9') $costToMake9++;

        if ($k - $costToMake9 >= $minOpsRemaining) {
            $chars[$l] = '9';
            $chars[$r] = '9';
            solveRecursive($chars, $l + 1, $r - 1, $k - $costToMake9);
        } else {
            // Tidak cukup k buat jadi '9', ambil angka terbesar dari keduanya
            // Kita lakukan manual max tanpa fungsi max() bawaan
            $val = ($chars[$r] > $chars[$l]) ? $chars[$r] : $chars[$l];
            
            $chars[$l] = $val;
            $chars[$r] = $val;
            // Biaya hanya 1 karena hanya menyamakan
            solveRecursive($chars, $l + 1, $r - 1, $k - 1);
        }
    }
}

function highestPalindrome($s, $k) {
    // Konversi string ke array agar bisa diubah per index
    $chars = str_split($s);
    $n = count($chars);

    // 1. Cek validitas: Apakah k cukup untuk sekadar membuat palindrome?
    if (getMinChanges($chars, 0, $n - 1) > $k) {
        return "-1";
    }

    // 2. Jalankan rekursif utama
    // Perhatikan &$chars di fungsi definisi, jadi array berubah langsung
    solveRecursive($chars, 0, $n - 1, $k);

    // 3. Kembalikan ke bentuk string
    return implode("", $chars);
}

// --- PENGUJIAN ---

echo "Sampel 1:\n";
echo "Input: 3943, k: 1\n";
echo "Output: " . highestPalindrome("3943", 1) . "\n\n";

echo "Sampel 2:\n";
echo "Input: 932239, k: 2\n";
echo "Output: " . highestPalindrome("932239", 2) . "\n";

?>