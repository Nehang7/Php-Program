<?php
echo "<h2>Print numbers 5 to 10 using For and Foreach</h2>";

// Using for loop
echo "<h3>Using For Loop:</h3>";
for ($i = 5; $i <= 10; $i++) {
    echo $i . " ";
}

echo "<br><br>";

// Using foreach loop
echo "<h3>Using Foreach Loop:</h3>";
$numbers = range(5, 10); // creates an array [5,6,7,8,9,10]
foreach ($numbers as $num) {
    echo $num . " ";
}
?>
