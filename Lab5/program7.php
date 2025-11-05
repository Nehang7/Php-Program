<?php
echo "<h2>Print numbers 15 to 20 using While and Do While</h2>";

// Using while loop
echo "<h3>Using While Loop:</h3>";
$i = 15;
while ($i <= 20) {
    echo $i . " ";
    $i++;
}

echo "<br><br>";

// Using do...while loop
echo "<h3>Using Do...While Loop:</h3>";
$j = 15;
do {
    echo $j . " ";
    $j++;
} while ($j <= 20);
?>
