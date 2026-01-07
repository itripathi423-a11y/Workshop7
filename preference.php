<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
header("Location: login.php");
exit;
}
$currentTheme = $_COOKIE['theme'] ?? 'light';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$theme = ($_POST['theme'] === 'dark') ? 'dark' : 'light';
setcookie("theme", $theme, time() + (86400 * 30), "/");
header("Location: dashboard.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<body>
<h3>Select Theme</h3>
<form method="POST">
<select name="theme">
<option value="light" <?= $currentTheme === 'light' ? 'selected' :
'' ?>>Light Mode</option>
<option value="dark" <?= $currentTheme === 'dark' ? 'selected' :
'' ?>>Dark Mode</option>
</select>
<br><br>
<button type="submit">Save Preference</button>
</form>
</body>
</html>