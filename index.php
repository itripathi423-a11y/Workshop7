<?php
session_start();
/*
If user is already logged in,
redirect directly to dashboard
*/

if (isset($_SESSION['logged_in'])) {
header("Location: dashboard.php");
exit;
}
/*
Read theme preference from cookie
*/
$theme = $_COOKIE['theme'] ?? "light";
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Grade Portal</title>
<style>
body {
background-color: <?= $theme === "dark" ? "#121212" :
"#f4f4f4" ?>;
color: <?= $theme === "dark" ? "#ffffff" : "#000000" ?>;
font-family: Arial, sans-serif;
text-align: center;
padding-top: 100px;
}
.box {
background: <?= $theme === "dark" ? "#1e1e1e" : "#ffffff" ?>;
width: 350px;
margin: auto;
padding: 30px;
border-radius: 10px;
box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
a {
display: block;

margin: 15px 0;
text-decoration: none;
font-weight: bold;
color: <?= $theme === "dark" ? "#4dabf7" : "#007bff" ?>;
}
</style>
</head>
<body>
<div class="box">
<h1>Student Grade Portal</h1>
<p>Please login or register to continue</p>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
</div>
</body>
</html>