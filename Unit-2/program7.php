<?php
$bonus = 5; // global variable

function calculateGrade($marks) {
    global $bonus;
    $total = $marks + $bonus;
    return $total >= 50 ? "Pass" : "Fail";
}

echo "Result: " . calculateGrade(45);
?>
