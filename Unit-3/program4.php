<?php
if (isset($_POST['theme'])) {
    setcookie("theme", $_POST['theme'], time() + 3600); // 1 hr
    echo "Theme set to " . htmlspecialchars($_POST['theme']);
}

if (isset($_COOKIE['theme'])) {
    echo "<p>Your preferred theme: " . htmlspecialchars($_COOKIE['theme']) . "</p>";
}
?>

<form method="POST">
  Select Theme: 
  <select name="theme">
    <option value="Light">Light</option>
    <option value="Dark">Dark</option>
  </select>
  <input type="submit" value="Save">
</form>
