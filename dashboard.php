<?php

session_start();
#echo session_id();

$isLoggedIn = $_SESSION['logged_in'];
$message="";

if(!$isLoggedIn){
	header("Location:login.php");
}else{
	$message = "Welcome ".$_SESSION['username']." !";
}

$theme = "light_mode"; // default

if (isset($_COOKIE['theme'])) {
    $theme = $_COOKIE['theme'];
}

// Decide CSS file
if ($theme === "dark_mode") {
    $cssFile = "dark_mode.css";
} else {
    $cssFile = "light_mode.css";
}


?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
	<link rel="stylesheet" href="<?= $cssFile ?>">

</head>
<body>
	<h1><?=$message?></h1>

	<nav>
    <a href="login.php">Login Page</a> |
    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</nav>

<hr>

</body>
</html>