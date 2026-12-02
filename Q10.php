<?php
// Q10: Recursive string length (without strlen)
function stringLength(string $s): int {
    if ($s === "") {
        return 0;                              // base case
    }
    return 1 + stringLength(substr($s, 1));    // recursive case
}
echo "<pre>";

echo 'stringLength("recursion") = ' . stringLength("recursion") . "\n";
echo "<pre>";
?>
