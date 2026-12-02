<?php

$map = 'roygbvroygbv';
$instructions = file_get_contents("input.txt");
$pointer = $travel = 0;
$prevStop = 0;

## Loop over every instruction on the input
for ($pointer = 0; $pointer < strlen($instructions); $pointer++) {
    ## Get the next stop and calculate the distance to it
    $nextStop = substr($instructions, $pointer, 1);
    $distance = strpos($map, $nextStop, $prevStop + 1) - $prevStop;

    $travel += $distance;
    $prevStop = strpos($map, $nextStop);
}

echo "Total: " . $travel . "\n";