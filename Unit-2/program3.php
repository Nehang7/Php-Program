<?php
function averageScore($responses) {
    $sum = array_sum($responses);
    return $sum / count($responses);
}

$responses = [4, 5, 3, 4, 5]; // survey ratings
echo "Average Survey Score: " . averageScore($responses);
?>
