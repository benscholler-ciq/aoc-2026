<?php
$ids = [];

foreach (file("input.txt", FILE_IGNORE_NEW_LINES) as $line) {
    (!array_key_exists($line, $ids)) ? $ids[$line] = 0 : null;
    $ids[$line] += 1;
}

arsort($ids, SORT_NUMERIC);

$first = key($ids);
next($ids);
$second = key($ids);
next($ids);
$third = key($ids);

echo $first * $second * $third;