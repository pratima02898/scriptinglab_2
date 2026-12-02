<?php
// Q16: Absolute difference from 51; triple if n > 51
function diffFrom51(int $n): int {
    $diff = abs($n - 51);
    return ($n > 51) ? $diff * 3 : $diff;
}
echo "<pre>";

echo "diffFrom51(53) = " . diffFrom51(53) . "\n";   // 6
echo "diffFrom51(30) = " . diffFrom51(30) . "\n";   // 21
echo "diffFrom51(51) = " . diffFrom51(51) . "\n";   // 0
echo "<pre>";

?>