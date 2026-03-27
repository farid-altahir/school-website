<<?php 
session_start();
include 'database/dbconnect.php';
$user_id = $_SESSION['user_id'];
mysqli_query($dbconn,"UPDATE user_logs SET login_status = 'Inactive' WHERE user_id='$user_id'  ");
header('location: login.php');
 ?>