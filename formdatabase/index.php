<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <h1 class="text-center mt-5">Form</h1>
    <div class="container w-50 ">
        <form action="connect.php" method="post">
            <div class="mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your name" autocomplete="off">
            </div>
            
            <div class="mb-3">
                <label class="me-5" for="gender">Gender</label>
                <input type="radio" name="gender" value="m" id="male" ><label class="me-3" for="male">Male</label>
                <input type="radio" name="gender" value="f" id="female"><label class="me-3" for="female">Female</label>
                <input type="radio" name="gender" value="o" id="other"><label class="me-3" for="other">Other</label>
            </div>
            <div class="mb-3">
                <label for="mobile">Mobile</label>
                <input type="number" name="mobile" class="form-control" placeholder="Enter your Mobile" >
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" autocomplete="off">
            </div>
            <div class="mb-3">
                <label for="password">password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" autocomplete="off">
            </div>
            <input type="submit" value="Submit"  class="btn btn-primary w-50 d-block">
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>