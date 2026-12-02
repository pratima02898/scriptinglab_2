<?php
// 20. Add first 3 characters to front and back of a string
function addFirstThree($str) {
    $part = substr($str, 0, 3);
    return $part . $str . $part;
}

echo addFirstThree("Python") . "\n";
echo addFirstThree("JS") . "\n";
echo addFirstThree("Code") . "\n";