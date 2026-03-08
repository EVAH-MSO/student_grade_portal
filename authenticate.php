<?php

// start session to remember logged-in user
session_start();

// include database connection
include "db.php";

// get values from form
$reg = $_POST['reg_no'];
$pass = $_POST['password'];

// SQL query to check student
$sql = "SELECT * FROM students WHERE reg_no='$reg' AND password_hash='$pass'";

$result = $conn->query($sql);

// check if user exists
if($result->num_rows == 1){

$row = $result->fetch_assoc();

// store student id in session
$_SESSION['student_id'] = $row['id'];

// store student name
$_SESSION['name'] = $row['name'];

// redirect to dashboard
header("Location: dashboard.php");

}else{

echo "Invalid login details";

}

?>