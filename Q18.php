<?php

// Q18: 4 copies of the first 2 characters (original string if length < 2)
function fourCopies(string $s): string {
    if (strlen($s) < 2) {
        return $s;
    }
    return str_repeat(substr($s, 0, 2), 4);
}
echo "<pre>";

foreach (["C Sharp", "JS", "a"] as $s) {
    echo fourCopies($s) . "\n";
}
echo "<pre>";
?>