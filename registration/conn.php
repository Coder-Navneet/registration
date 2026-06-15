<?php
$host = "localhost";
$username = "root";
$password="root";
$db ="registration-data";

$conn = new mysqli($host,$username,$password,$db);
if(!$conn){
    die(mysqli_error($conn));
}

?>