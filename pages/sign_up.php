<?php

require '../db/db.php';
$message = "";
$usernameErr = $emailErr = $passwordErr = $roleErr = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    

    if(empty($username)){
        $usernameErr = "Username is required";
    }

    if(empty($email)){
        $emailErr = "Email is required";
    }

    if(empty($password)){
        $passwordErr = "Password is required";
    }

    if(empty($role)){
        $roleErr = "Role is required";
    }

    

    if(empty($usernameErr) &&
       empty($emailErr) &&
       empty($passwordErr) &&
       empty($roleErr)){

       $checkemail = "SELECT * FROM users WHERE email ='$email'";
       $result = $conn->query($checkemail);

       if($result->num_rows > 0){
          $emailErr = "Email already registered";
          } else{

        $sql = "INSERT INTO users(username,email,password,role)
                VALUES('$username','$email','$password','$role')";

        if($conn->query($sql) === TRUE){

            $message = "Registration Successful";

            header("refresh:7;url=Home_index.php");

        } else {

            echo "Error: " . $conn->error;
        }
    }
}
}
?>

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
    <?php
      if(!empty($message)){
    echo "<div class='alert alert-success'>$message</div>";
       }
     ?>

     

    <form method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter Username">
            <span class="text-danger" id="usernameErr"><?php echo $usernameErr; ?></span>
             </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter Email" >
            <span class="text-danger" id="emailErr"><?php echo $emailErr ?></span>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input  type="password" name="password" class="form-control" placeholder="Enter Password" >
             <span class="text-danger">
        <?php echo $passwordErr; ?>
    </span>
        </div>
        <div class="mb-3">
            <label class="form-label">Select Role</label>

            <select name="role" class="form-select" >
                <option value="">Choose Role</option>
                <option value="teacher">Teacher</option>
                <option value="student">Student</option>
            </select>

            <span class = "text-danger">
                <?php echo $roleErr ; ?>
            </span>
        </div>


        <button type="submit" class="btn btn-primary">
            Submit
        </button>
    </form> 

    

</body>
</html>

