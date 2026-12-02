<?php

// Q17: Add 'if' to the front unless it already starts with 'if'
function addIf(string $s): string {
    return (substr($s, 0, 2) === "if") ? $s : "if " . $s;
}
echo "<pre>";

foreach (["if else", "else", "if"] as $s) {
    echo addIf($s) . "\n";
}
echo "<pre>";
?>