<?php
function searchKeyword($text, $keyword) {
    if (stripos($text, $keyword) !== false) {
        return "Keyword '$keyword' found!";
    } else {
        return "Keyword '$keyword' not found.";
    }
}

$abstract = "This research focuses on machine learning techniques.";
echo searchKeyword($abstract, "machine");
?>
