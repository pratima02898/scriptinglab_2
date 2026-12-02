<?php
// 21. Largest of three integers
function findLargest($a, $b, $c) {
    $largest = $a;
    if ($b > $largest) {
        $largest = $b;
    }
    if ($c > $largest) {
        $largest = $c;
    }
    return $largest;
}

echo "Largest number is: " . findLargest(12, 45, 30) . "\n";