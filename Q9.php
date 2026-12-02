<?php
// Q9: Divisible by 5?
function isDivisibleBy5(int $n): bool {
    return $n % 5 === 0;
}
echo "<pre>";

var_dump(isDivisibleBy5(25));             // true
var_dump(isDivisibleBy5(12));             // false
echo "<pre>";
?>