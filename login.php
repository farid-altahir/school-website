<?php 
session_start();
$msg ='';
include 'database/dbconnect.php'; 
if (isset($_POST['login'])) {
	$username = $_POST['username'];
	$password = $_POST['password'];
	//encrypt the user password
	$new_password = md5($password);
	//check wheather the user exits in the database
	$checkuser = mysqli_query($dbconn,"SELECT * FROM users WHERE username = '$username' AND password= '$new_password'  ");
	//counting how many rows we got
	$count = mysqli_num_rows($checkuser);
	//if we have found maching user details continue
	if ($count>0) {
		//collect usre details using the while loop
		while ($row = mysqli_fetch_assoc($checkuser)) {
			//store the user details,
			$user_id = $row['user_id']; 
			$username = $row['username']; 
			//create sessions
			$_SESSION['user_id'] = $user_id;
			$_SESSION['username'] = $username;
			//stoer user logs
			$user_logs = mysqli_query($dbconn,"INSERT INTO user_logs  (user_id) VALUES('$user_id')  ");
			//redirect the user thier dashboard page
			header('location: admin/index.php');
		}
	}else{
		$msg = "wrong username or password";
	}

}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login page</title>
	<link rel="stylesheet" type="text/css" href="login.css">
</head>
<body>
<form method="POST">
	<h1>login form</h1>
	<p><?php  echo $msg; ?></p>
	<label>username</label>
	<input type="text" name="username">
	<label>password</label>
	<input type="password" name="password">
	<button type="submit" name="login">Login</button>
	<p>Not a member? click here to register<a href="register.php">Register</a></p>
</form>
</body>
</html>