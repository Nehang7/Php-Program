<?php
if (isset($_GET['name'])) {
    echo "Welcome, " . htmlspecialchars($_GET['name']) . "!";
}
?>

<form method="GET">
  Enter Name: <input type="text" name="name">
  <input type="submit" value="Register">
</form>
