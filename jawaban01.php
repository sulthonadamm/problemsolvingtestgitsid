<?php

function generateA000124($n) {
    $result = [];
    
    for ($i = 1; $i <= $n; $i++) {
        $value = ($i * ($i - 1)) / 2 + 1;
        $result[] = $value;
    }
    
    return implode("-", $result);
}

// Contoh penggunaan
$input = 7;
echo generateA000124($input);

?>