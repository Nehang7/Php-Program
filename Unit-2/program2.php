<?php
$eventDate = strtotime("2025-12-31");
$today = time();
$daysLeft = ceil(($eventDate - $today) / (60 * 60 * 24));

echo "Days left until New Year 2025: $daysLeft days";
?>
