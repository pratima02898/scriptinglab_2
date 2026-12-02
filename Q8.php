<?php
// Q8: Same number of characters?
function sameLength(string $a, string $b): bool {
    return strlen($a) === strlen($b);
}

// ---------- Demo output ----------
echo "<pre>";

var_dump(sameLength("hello", "world"));   // true
var_dump(sameLength("hi", "there"));      // false

echo "</pre>";
?>