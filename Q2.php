<?php
// Q2: Area of a circle with PI defined as a constant
define("PI", 3.14159);

$area = null;
$error = "";
$radius = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $radius = trim($_POST["radius"] ?? "");
    if ($radius === "" || !is_numeric($radius) || $radius < 0) {
        $error = "Please enter a valid non-negative number for radius.";
    } else {
        $area = PI * $radius * $radius;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Area of Circle</title></head>
<body>
<h2>Area of a Circle</h2>
<form method="post">
    Radius: <input type="text" name="radius" value="<?= htmlspecialchars($radius) ?>">
    <input type="submit" value="Calculate">
</form>
<?php
if ($error) {
    echo "<p style='color:red'>$error</p>";
} elseif ($area !== null) {
    echo "<p>PI = " . PI . "</p>";
    echo "<p>Area of circle with radius " . htmlspecialchars($radius) . " = <b>" . round($area, 2) . "</b></p>";
}
?>
</body>
</html>