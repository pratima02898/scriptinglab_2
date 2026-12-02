<?php
// 19. Add last character to front and back of a string
function addLastChar($str) {
    $last = substr($str, -1);
    return $last . $str . $last;
}

echo addLastChar("Red") . "\n";
echo addLastChar("Green") . "\n";
echo addLastChar("1") . "\n";