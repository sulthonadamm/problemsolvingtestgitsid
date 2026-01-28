<?php
ini_set('xdebug.max_nesting_level', 20000); 

function getMinChanges($chars, $l, $r) {
    if ($l >= $r) {
        return 0;
    }
    $cost = ($chars[$l] != $chars[$r]) ? 1 : 0;
    return $cost + getMinChanges($chars, $l + 1, $r - 1);
}

function solveRecursive(&$chars, $l, $r, $k) {
    if ($l > $r) {
        return;
    }
    if ($l == $r) {
        if ($k > 0) {
            $chars[$l] = '9';
        }
        return;
    }
    $minOpsRemaining = getMinChanges($chars, $l + 1, $r - 1);
    if ($chars[$l] == $chars[$r]) {
        if ($k - 2 >= $minOpsRemaining && $chars[$l] != '9') {
            $chars[$l] = '9';
            $chars[$r] = '9';
            solveRecursive($chars, $l + 1, $r - 1, $k - 2);
        } else {
            solveRecursive($chars, $l + 1, $r - 1, $k);
        }
    } 
    else {
        $costToMake9 = 0;
        if ($chars[$l] != '9') $costToMake9++;
        if ($chars[$r] != '9') $costToMake9++;

        if ($k - $costToMake9 >= $minOpsRemaining) {
            $chars[$l] = '9';
            $chars[$r] = '9';
            solveRecursive($chars, $l + 1, $r - 1, $k - $costToMake9);
        } else {
            $val = ($chars[$r] > $chars[$l]) ? $chars[$r] : $chars[$l];
            
            $chars[$l] = $val;
            $chars[$r] = $val;
            solveRecursive($chars, $l + 1, $r - 1, $k - 1);
        }
    }
}

function highestPalindrome($s, $k) {
    $chars = str_split($s);
    $n = count($chars);
    if (getMinChanges($chars, 0, $n - 1) > $k) {
        return "-1";
    }
    solveRecursive($chars, 0, $n - 1, $k);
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