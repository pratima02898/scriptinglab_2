<?php
// Q14: Cars needed (5 people per car: 1 driver + 4 passengers)
function carsNeeded(int $people): int {
    return (int) ceil($people / 5);
}
echo "<pre>";

echo "12 people need " . carsNeeded(12) . " cars\n";
echo "5 people need "  . carsNeeded(5)  . " car\n";
echo "<pre>";

?>