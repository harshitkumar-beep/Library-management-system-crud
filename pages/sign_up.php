
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    
    <h2 class="mb-4">Sign Up Form</h2>

    <form action="registration.php" method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter Username">
             </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input  type="password" name="password" class="form-control" placeholder="Enter Password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Select Role</label>

            <select name="role" class="form-select" required>
                <option value="">Choose Role</option>
                <option value="teacher">Teacher</option>
                <option value="student">Student</option>
            </select>
        </div>


        <button type="submit" class="btn btn-primary">
            Submit
        </button>

</body>
</html>

