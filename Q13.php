<?php
// Q13: Value at a given index (null if index does not exist)
function getValueAt(int $index, array $arr) {
    return array_key_exists($index, $arr) ? $arr[$index] : null;
}

$fruits = ["apple", "banana", "mango"];  // define the array first

echo "<pre>";
echo "\nQ13:\n";
echo "Value at index 1: " . getValueAt(1, $fruits) . "\n";
echo "</pre>";
?>