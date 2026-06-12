<?php

$user = 0;
$Invalid = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include "conn.php";
    $username = $_POST['username'];
    $password = $_POST['password'];

    // $sql = "INSERT INTO users (username,password) VALUES  ('$username' , '$password')";

    // $result = mysqli_query($conn,$sql);

    // if($result){
    //     echo "Success fully registraion";
    // } else{
    //     die(mysqli_error($conn));
    // }

    $sql = "SELECT * FROM users WHERE username = '$username' and password = '$password'";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        $num = mysqli_num_rows($result);
        if ($num > 0) {
            // echo "Login successfuly";
            $user = 1;
            session_start();
            $_SESSION['username'] = $username;
            header('location:home.php');
        } else {
            // echo "Invalid data";
            $Invalid = 1 ;
        }
    }
}

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php
    if ($user) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Success</strong> You are Successfuly Logged in  .
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
    }
    if ($Invalid) {
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error</strong>  Invalid data.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
    }

    ?>
    <h1 class="text-center mt-5">Login page</h1>
    <div class="container">
        <form method="post" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Name</label>
                <input type="text" class="form-control" name="username">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password">
            </div>
            <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>