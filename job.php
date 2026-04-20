<?php

function jobSequencing($jobs) {
    // urutkan profit besar ke kecil
    usort($jobs, function($a, $b) {
        return $b['profit'] - $a['profit'];
    });

    // cari max deadline
    $maxDeadline = 0;
    foreach ($jobs as $job) {
        $maxDeadline = max($maxDeadline, $job['deadline']);
    }

    $slot = array_fill(1, $maxDeadline, null);
    $result = [];

    foreach ($jobs as $job) {
        for ($t = $job['deadline']; $t >= 1; $t--) {
            if ($slot[$t] === null) {
                $slot[$t] = $job['job'];
                $result[] = $job['job'];
                break;
            }
        }
    }

    return $result;
}

// CASE 1
$jobs1 = [
    ['job' => 'A', 'deadline' => 4, 'profit' => 20],
    ['job' => 'B', 'deadline' => 1, 'profit' => 10],
    ['job' => 'C', 'deadline' => 1, 'profit' => 40],
    ['job' => 'D', 'deadline' => 1, 'profit' => 30],
];

print_r(jobSequencing($jobs1));

?>