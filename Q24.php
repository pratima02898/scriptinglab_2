<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Ledger</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid gray;
            padding: 4px;
            text-align: left;
        }

        th {
            background-color: lightgray;
        }

        .pass {
            background-color: #00ff99;
        }

        .fail {
            background-color: #ff2222;
        }
    </style>
</head>

<body>

<h2>Mark Ledger</h2>

<?php

// Multidimensional array
$students = array(
    array(1, "Rajesh", 25, 56, 89, 57, 64, 98),
    array(2, "Hari",    3, 56, 89, 57, 64, 98),
    array(3, "Shyam",   6, 54, 79, 57, 69, 98),
    array(4, "Rita",   10, 16, 89, 56, 64, 98),
    array(5, "Gita",    4, 56, 89, 57, 69, 93),
    array(6, "Sita",   24, 55, 99, 57, 24, 98),
    array(7, "Sita",   24, 56, 99, 57, 24, 98),
    array(8, "Sita",   24, 56, 99, 57, 24, 98)
);

echo "<table>";

echo "<tr>
        <th>SN</th>
        <th>Name</th>
        <th>Roll</th>
        <th>Web Tech II</th>
        <th>DBMS</th>
        <th>Economics</th>
        <th>DSA</th>
        <th>Account</th>
        <th>Total</th>
        <th>Result</th>
      </tr>";

foreach ($students as $student) {

    $total = $student[3] + $student[4] + $student[5]
           + $student[6] + $student[7];

    // Pass only if every subject mark is 40 or above
    if ($student[3] >= 40 && $student[4] >= 40 &&
        $student[5] >= 40 && $student[6] >= 40 &&
        $student[7] >= 40) {
        $result = "Pass";
        $class = "pass";
    } else {
        $result = "Fail";
        $class = "fail";
    }

    echo "<tr class='$class'>";
    echo "<td>" . $student[0] . "</td>";
    echo "<td>" . $student[1] . "</td>";
    echo "<td>" . $student[2] . "</td>";
    echo "<td>" . $student[3] . "</td>";
    echo "<td>" . $student[4] . "</td>";
    echo "<td>" . $student[5] . "</td>";
    echo "<td>" . $student[6] . "</td>";
    echo "<td>" . $student[7] . "</td>";
    echo "<td>" . $total . "</td>";
    echo "<td>" . $result . "</td>";
    echo "</tr>";
}

echo "</table>";

?>

</body>
</html>