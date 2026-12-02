<?php

// Q15: Sum; triple the sum if both values are the same
function sumOrTriple(int $a, int $b): int {
    $sum = $a + $b;
    return ($a === $b) ? $sum * 3 : $sum;
}
echo "<pre>";

echo "sumOrTriple(1, 2) = " . sumOrTriple(1, 2) . "\n";   // 3
echo "sumOrTriple(3, 2) = " . sumOrTriple(3, 2) . "\n";   // 5
echo "sumOrTriple(2, 2) = " . sumOrTriple(2, 2) . "\n";   // 12
echo "<pre>";
?>