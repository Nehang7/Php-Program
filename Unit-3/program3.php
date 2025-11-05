<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $filename = $_FILES['file']['name'];
    echo "Uploaded File: " . htmlspecialchars($filename);
}
?>

<form method="POST" enctype="multipart/form-data">
  Select file: <input type="file" name="file">
  <input type="submit" value="Upload">
</form>
