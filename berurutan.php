<?php

function longestConsecutive($arr) {
    $set = array_flip(array_unique($arr));
    $longest = [];
    
    foreach ($set as $num => $val) {
        // cek apakah ini awal sequence
        if (!isset($set[$num - 1])) {
            $current = [];
            $start = $num;

            while (isset($set[$start])) {
                $current[] = $start;
                $start++;
            }

            if (count($current) > count($longest)) {
                $longest = $current;
            }
        }
    }

    return $longest;
}

$input = [100, 4, 200, 1, 3, 2, 2, 5, 6];

$result = longestConsecutive($input);

print_r($result);

?>