<?php
$resume = [
    "Name" => "John Doe",
    "Email" => "john@example.com",
    "Skills" => ["PHP", "JavaScript", "SQL"]
];

echo "===== Resume =====\n";
echo "Name: {$resume['Name']}\n";
echo "Email: {$resume['Email']}\n";
echo "Skills: " . implode(", ", $resume['Skills']);
?>
