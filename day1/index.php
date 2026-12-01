<?php
$input = array_count_values(file('input.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
asort($input, SORT_NUMERIC);
foreach ($input as $line => $count) {
    echo "$line: $count\n";
}
