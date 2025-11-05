<?php
// PHP Program to demonstrate different operators

$a = 20;
$b = 10;

echo "<h2>Operators in PHP</h2>";

// 1. Arithmetic Operators
echo "<h3>1. Arithmetic Operators</h3>";
echo "a + b = " . ($a + $b) . "<br>";
echo "a - b = " . ($a - $b) . "<br>";
echo "a * b = " . ($a * $b) . "<br>";
echo "a / b = " . ($a / $b) . "<br>";
echo "a % b = " . ($a % $b) . "<br>";

// 2. Assignment Operators
echo "<h3>2. Assignment Operators</h3>";
$c = $a; 
echo "c = a → c = $c <br>";
$c += $b;
echo "c += b → c = $c <br>";
$c -= $b;
echo "c -= b → c = $c <br>";

// 3. Comparison Operators
echo "<h3>3. Comparison Operators</h3>";
echo "a == b : "; var_dump($a == $b); echo "<br>";
echo "a != b : "; var_dump($a != $b); echo "<br>";
echo "a > b  : "; var_dump($a > $b); echo "<br>";
echo "a < b  : "; var_dump($a < $b); echo "<br>";

// 4. Logical Operators
echo "<h3>4. Logical Operators</h3>";
$x = true;
$y = false;
echo "x AND y : "; var_dump($x && $y); ec_
