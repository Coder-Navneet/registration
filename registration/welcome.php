<?php
include 'conn.php';
session_start();
if(!isset($_SESSION['username'])){
    header('location:index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <div class="container">
        <h1 class="text-center mt-5">welcome <?php echo $_SESSION['username']; ?></h1>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Enim labore, nesciunt architecto ipsum harum, voluptas expedita numquam esse vel error repellat quasi molestiae provident quis minima nisi reprehenderit asperiores obcaecati.</p>
        <button class="btn btn-primary px-3 py-2"><a href="logout.php" class="text-light text-decoration-none">logout</a></button>
    </div>
</body>
</html>