<?php
// Q11: Area of triangle / parallelogram
function calculateArea(float $base, float $height, string $shape) {
    switch (strtolower(trim($shape))) {
        case "triangle":
            return 0.5 * $base * $height;
        case "parallelogram":
            return $base * $height;
        default:
            return null;                       // unknown shape
    }
}
echo "<pre>";

echo "Triangle (10, 5): "      . calculateArea(10, 5, "triangle") . "\n";
echo "Parallelogram (10, 5): " . calculateArea(10, 5, "parallelogram") . "\n";
echo "<pre>";
?>