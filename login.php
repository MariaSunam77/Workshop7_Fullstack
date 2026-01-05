<?php
require 'db.php';



try {
    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        $student_id = $_POST['student_id'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM students WHERE student_id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id]);
        $student = $stmt->fetch(); #get student info from database 

        if ($student){
        $hashedPassword = $student['password_hash'];
        $isPasswordValid = password_verify($password,$hashedPassword);
            echo "Student Found ";

        if($isPasswordValid){
            session_start();   #info on server side that user cant change ,for cookies, user can change info 
            $_SESSION['logged_in']=true;  #check whether login is true
            $_SESSION['username']=$student['full_name']; # in login page after login , also display username

            header('Location:dashboard.php'); #redirects to dashboard page 
         }

        } else {
            echo "Invalid Student Id.Please Try Again.";
        }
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
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>

</body>
</html>
