<?php
// 23. Display associative array as an HTML table
$info = [
    'name'    => 'Ram Bahadur',
    'address' => 'Lalitpur',
    'email'   => 'info@ram.com',
    'phone'   => 98454545,
    'website' => 'www.ram.com'
];

echo "<table border='1' cellpadding='8' cellspacing='0'>\n";
foreach ($info as $key => $value) {
    echo "  <tr>\n";
    echo "    <td><strong>" . ucfirst($key) . "</strong></td>\n";
    echo "    <td>" . $value . "</td>\n";
    echo "  </tr>\n";
}
echo "</table>\n";