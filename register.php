<?php
require "db.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$student_id = trim($_POST['student_id']);
$name = trim($_POST['name']);
$password = password_hash($_POST['password'],
PASSWORD_BCRYPT);
try {
$stmt = $pdo->prepare(
"INSERT INTO students (student_id, full_name,
password_hash)
VALUES (:student_id, :full_name, :password_hash)"
);
$stmt->execute([
'student_id' => $student_id,
'full_name' => $name,
'password_hash' => $password
]);
header("Location: login.php");
exit;
} catch (PDOException $e) {
echo "Registration failed: " . $e->getMessage();
}
}
?>
<!DOCTYPE html>
<html>

<body>
<form method="POST">
<input type="text" name="student_id" placeholder="Student ID"
required><br>
<input type="text" name="name" placeholder="Name"
required><br>
<input type="password" name="password"
placeholder="Password" required><br>
<button type="submit">Register</button>
</form>
</body>