<?php

function findCombinations($arr, $target, $start = 0, $current = []) {
    $sum = array_sum($current);

    if ($sum == $target) {
        print_r($current);
        return;
    }

    if ($sum > $target) return;

    for ($i = $start; $i < count($arr); $i++) {
        $new = $current;
        $new[] = $arr[$i];

        findCombinations($arr, $target, $i + 1, $new);
    }
}

$arr = [5, 6, 14, 15, 18, 20, 10, 4, 3, 9, 13];
findCombinations($arr, 40);

?>