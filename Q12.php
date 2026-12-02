<?php

// Q12: Index of a string in an array (-1 if not found)
function findIndex(array $arr, string $str): int {
    $index = array_search($str, $arr, true);
    return $index === false ? -1 : $index;
}

echo "<pre>";

$fruits = ["apple", "banana", "mango"];
echo 'Index of "mango": ' . findIndex($fruits, "mango") . "\n";
echo 'Index of "grape": ' . findIndex($fruits, "grape") . "\n";
echo "<pre>";
?>