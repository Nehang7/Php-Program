<?php
$inventory = [
    "Book" => 10,
    "Pen" => 25,
    "Notebook" => 5
];

function checkStock($item, $inventory) {
    return isset($inventory[$item]) ? $inventory[$item] : 0;
}

$item = "Pen";
echo "$item stock: " . checkStock($item, $inventory);
?>
