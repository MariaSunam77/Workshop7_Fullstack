<?php
require 'db.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        $student_id = $_POST['student_id'];
        $name = $_POST['name'];
        $password = $_POST['password'];

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO students(student_id, full_name, password_hash)
                VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id, $name, $hashedPassword]);

        echo "Student Added Successfully!";
        header("Refresh:2,url=login.php"); #page redirects to login page after 2 second 
    }
} catch (PDOException $e) {
    die("Database Error " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Form</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    <form method="POST">
        Student Id: <input type="text" name="student_id" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Register</button>
    </form>

</body>
</html>
