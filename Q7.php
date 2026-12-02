<?php
// Q7: Football team points calculator

function calculatePoints(int $wins, int $draws, int $losses): int {
    return ($wins * 3) + ($draws * 1) + ($losses * 0);
}

$errors = [];
$wins = $draws = $losses = "";
$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $wins   = trim($_POST["wins"]   ?? "");
    $draws  = trim($_POST["draws"]  ?? "");
    $losses = trim($_POST["losses"] ?? "");

    $fields = ["Wins" => $wins, "Draws" => $draws, "Losses" => $losses];

    foreach ($fields as $label => $value) {
        if ($value === "") {
            $errors[] = "$label is required.";
        } elseif (filter_var($value, FILTER_VALIDATE_INT) === false) {
            $errors[] = "$label must be a whole number.";
        } elseif ((int)$value < 0) {
            $errors[] = "$label cannot be negative.";
        }
    }

    if (empty($errors)) {
        $w = (int)$wins;
        $d = (int)$draws;
        $l = (int)$losses;
        $result = [
            "games"  => $w + $d + $l,
            "points" => calculatePoints($w, $d, $l),
        ];
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Football Team Points</title></head>
<body>
<h2>Football Team Points Calculator</h2>
<form method="post" action="">
    <p>Wins:   <input type="number" name="wins"   min="0" value="<?= htmlspecialchars($wins) ?>" required></p>
    <p>Draws:  <input type="number" name="draws"  min="0" value="<?= htmlspecialchars($draws) ?>" required></p>
    <p>Losses: <input type="number" name="losses" min="0" value="<?= htmlspecialchars($losses) ?>" required></p>
    <input type="submit" value="Calculate">
</form>

<?php if (!empty($errors)): ?>
    <ul style="color:red">
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($result): ?>
    <h3>Result</h3>
    <p>Total games played: <b><?= $result["games"] ?></b></p>
    <p>Total points obtained: <b><?= $result["points"] ?></b></p>
<?php endif; ?>
</body>
</html>