<?php

function groupAnagrams($words) {
    $map = [];

    foreach ($words as $word) {
        $chars = str_split($word);
        sort($chars);
        $key = implode('', $chars);

        if (!isset($map[$key])) {
            $map[$key] = [];
        }

        $map[$key][] = $word;
    }

    return array_values($map);
}

$input = ["bat", "tab", "tap", "pat", "cat"];

print_r(groupAnagrams($input));

?>