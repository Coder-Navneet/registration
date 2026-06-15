<?php
$success = 0;
$availabel = 0;
$match = 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'conn.php';

    if (isset($_POST['signup'])) {
        $username = $_POST['name'];
        $password = md5($_POST['password']);
        $cpassword = md5($_POST['cpassword']);



        $sql = "SELECT * from users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $num = mysqli_num_rows($result);
            if ($num > 0) {
                // echo "User already exist";
                $availabel = 1 ;
            } else {
                if ($password === $cpassword) {
                    $sql = "INSERT INTO users (username,password) VALUES ('$username','$password')";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        // echo "data insert succefully";
                        $success = 1 ;
                        // header('location:index.php');
                    } else {
                        die(mysqli_error($conn));
                    }
                } else {
                    // echo "password does not match";
                    $match = 1 ;
                }
            }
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
    if($success){ echo '<div class="alert alert-success" role="alert">
            sign up successfully
                            </div>';}
    if($availabel){ echo '<div class="alert alert-danger" role="alert">
            User already exist
                            </div>';}
    if($match){ echo '<div class="alert alert-danger" role="alert">
                password does not match
                </div>';}

            
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>