<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$css = "light_mode.css";

// after form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $selectedTheme = $_POST['theme'];

    setcookie("theme", $selectedTheme, time() + 86400 * 30, "/");
    $_COOKIE['theme'] = $selectedTheme; 
    //go back to dashboard 
      header("Location: dashboard.php");
    exit;
}

// Decide CSS
if (isset($_COOKIE['theme']) && $_COOKIE['theme'] === "dark_mode") {
    $css = "dark_mode.css";
}
?>




<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Preference</title>
	<link rel="stylesheet" type="text/css" href="<?=$css?>">
</head>
<body>
<form method="POST">
    <select name="theme">
        <option value="light_mode">Light Mode</option>
        <option value="dark_mode">Dark Mode</option>
    </select>
    <br><br>
    <button type="submit">Save Preference</button>
</form>
<br>

<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>