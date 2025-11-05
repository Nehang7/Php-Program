<?php
echo "<h3>Using include:</h3>";
include("header.php");   // includes file, gives a warning if file not found but continues execution

echo "<p>This is the main page content after include.</p><br>";

echo "<h3>Using require:</h3>";
require("header.php");   // includes file, gives a fatal error if file not found and stops execution

echo "<p>This is the main page content after require.</p>";
?>