<?php

$map = 'roygbvroygbv';
$instructions = file_get_contents("input.txt");
$pointer = $travel = 0;
$prevStop = 0;
$optimalMap = ['r', 'v', 'b', 'g', 'y', 'o'];

## Rearrange letters to max length
$setup = count_chars($instructions, 1);
$newInstructions = '';
foreach ($optimalMap as $i => $char) {
    $newInstructions .= str_repeat($char, $setup[ord($char)] ?? 0);
}

## Loop over every instruction on the input
for ($pointer = 0; $pointer < strlen($newInstructions); $pointer++) {
    ## Get the next stop and calculate the distance to it
    $nextStop = substr($newInstructions, $pointer, 1);
    $distance = strpos($map, $nextStop, $prevStop + 1) - $prevStop;

    $travel += $distance;
    $prevStop = strpos($map, $nextStop);
}

echo "Total: " . $travel . "\n";