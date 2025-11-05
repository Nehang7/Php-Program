<?php
$date1 = new DateTime("2025-01-01");
$date2 = new DateTime("2025-12-31");
$diff = $date1->diff($date2);

echo "Days Difference: " . $diff->days;
?>
