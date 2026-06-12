<?php
if($_SERVER["REQUEST_METHOD"] == 'POST'){
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $conn = new mysqli('localhost','root','root','form');

       
    if($conn){
     $sql = "INSERT INTO data(name,gender,mobile,email,password) VALUES ('$name' ,'$gender','$mobile','$email','$password')";
            
            $result = mysqli_query($conn,$sql);
    
            if ($result) {
                echo "data insert successfuly";
            }else{
                die(mysqli_error($conn));
            }
    }else{  
        die(mysqli_error($conn));
    }
}

?>