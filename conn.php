<?php

$host = "localhost";
$username = "root";
$password = "root";
$database = "registration";

$conn = new mysqli("$host","$username","$password","$database");

if(!$conn){
    echo $conn->connect_error ;
}

?>