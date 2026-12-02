<?php
// Q1: Variables with different data types
$name    = "Ram";                          // string
$age     = 21;                             // integer
$height  = 5.9;                            // float
$isStudent = true;                         // boolean
$fruits  = array("Apple", "Banana", "Mango"); // array
$nothing = null;                           // NULL

// a. echo and print
echo "<h3>a. Using echo and print</h3>";
echo "Name: " . $name . "<br>";
print "Age: " . $age . "<br>";
echo "Height: " . $height . "<br>";
print "Is Student: " . ($isStudent ? "true" : "false") . "<br>";
echo "Fruits (by index): " . $fruits[0] . ", " . $fruits[1] . ", " . $fruits[2] . "<br>";
print "Null value: " . $nothing . "(empty)<br>";

// b. print_r and var_dump for the array
echo "<h3>b. Array using print_r and var_dump</h3>";
echo "<pre>";
echo "print_r output:\n";
print_r($fruits);
echo "\nvar_dump output:\n";
var_dump($fruits);
echo "</pre>";

// c. Checking data types
echo "<h3>c. Data type checking</h3>";
echo "<pre>";
echo '$name    : ' . gettype($name)    . " | is_string: "  . var_export(is_string($name), true)   . "\n";
echo '$age     : ' . gettype($age)     . " | is_int: "     . var_export(is_int($age), true)       . "\n";
echo '$height  : ' . gettype($height)  . " | is_float: "   . var_export(is_float($height), true)  . "\n";
echo '$isStudent: ' . gettype($isStudent) . " | is_bool: " . var_export(is_bool($isStudent), true) . "\n";
echo '$fruits  : ' . gettype($fruits)  . " | is_array: "   . var_export(is_array($fruits), true)  . "\n";
echo '$nothing : ' . gettype($nothing) . " | is_null: "    . var_export(is_null($nothing), true)  . "\n";
echo "\nvar_dump of each variable:\n";
var_dump($name, $age, $height, $isStudent, $nothing);
echo "</pre>";
?>