<?php
// 22. Convert last 3 characters to uppercase (or whole string if length < 3)
function upperLastThree($str) {
    if (strlen($str) < 3) {
        return strtoupper($str);
    }
    $start = substr($str, 0, -3);
    $end = strtoupper(substr($str, -3));
    return $start . $end;
}

echo upperLastThree("Nepal") . "\n";
echo upperLastThree("Npl") . "\n";
echo upperLastThree("Bca") . "\n";
echo upperLastThree("Bachelor") . "\n";