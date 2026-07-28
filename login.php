<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$validUser = "admin";
$validPassword = "admin123";

if($username == $validUser && $password == $validPassword){

    $_SESSION['username'] = $username;

    header("Location: dashboard.php");

}else{

    echo "<h2>Invalid Username or Password</h2>";

    echo "<a href='index.php'>Try Again</a>";
}
?>