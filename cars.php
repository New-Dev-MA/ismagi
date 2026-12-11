<?php
$cars = array(
    array("Volvo", 22, 18),
    array("BMW", 15, 13),
    array("Saab", 5, 2),
    array("Land Rover", 17, 15)
);

echo "<table border='1' cellpadding='10'>";

echo "<tr>
        <th>Nom</th>
        <th>Stock</th>
        <th>Vendu</th>
      </tr>";

for ($i = 0; $i < count($cars); $i++) {
    echo "<tr>";

    for ($j = 0; $j < count($cars[$i]); $j++) {
        echo "<td>" . $cars[$i][$j] . "</td>";
    }

    echo "</tr>";
}

echo "</table>";

foreach ($cars as $row => $car) {
    echo "<p><b>Ligne $row</b></p>";
    echo "<ul>";

    foreach ($car as $value) {
        echo "<li>$value</li>";
    }

    echo "</ul>";
}
?>