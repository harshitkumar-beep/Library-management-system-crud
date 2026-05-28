<?php

require '../db/db.php';

$message = "";

$usernameErr = "";
$emailErr = "";
$passwordErr = "";
$roleErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);

    $email = trim($_POST['email']);

    $plain_password = trim($_POST['password']);

    $role = trim($_POST['role']);


    // VALIDATION

    if (empty($username)) {

        $usernameErr = "Username is required";
    }

    if (empty($email)) {

        $emailErr = "Email is required";
    }

    if (empty($plain_password)) {

        $passwordErr = "Password is required";
    }

    if (empty($role)) {

        $roleErr = "Role is required";
    }


    // IF NO ERRORS
    if (
        empty($usernameErr) &&
        empty($emailErr) &&
        empty($passwordErr) &&
        empty($roleErr)
    ) {

        // CHECK EMAIL
        $checkemail = "SELECT * FROM users
                       WHERE email='$email'";

        $result = $conn->query($checkemail);


        if ($result->num_rows > 0) {

            $emailErr = "Email already registered";

        } else {

            // HASH PASSWORD
            $password = password_hash(
                $plain_password,
                PASSWORD_DEFAULT
            );


            // INSERT USER
            $sql = "INSERT INTO users
                    (username,email,password,role)

                    VALUES
                    ('$username','$email','$password','$role')";


            if ($conn->query($sql) == TRUE) {

                $message = "Registration Successful";

                header("refresh:3;url=Home_index.php");

            } else {

                echo "Error : " . $conn->error;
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

    <title>Sign Up</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <div>
        <a href="Home_index.php" class="btn btn-outline-primary d-flex justify-content-center">
            Home
        </a>
    </div>

    <div class="container mt-5">



        <div class="row justify-content-center">


            <div class="col-md-6">

                <div class="card shadow p-4">

                    <h2 class="text-center mb-4">
                        Sign Up Form
                    </h2>

                    <?php
                    if (!empty($message)) {
                        ?>

                        <div class="alert alert-success">

                            <?php echo $message; ?>

                        </div>

                        <?php
                    }
                    ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Username
                            </label>

                            <input type="text" name="username" class="form-control" placeholder="Enter Username">

                            <span class="text-danger">

                                <?php echo $usernameErr; ?>

                            </span>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email" name="email" class="form-control" placeholder="Enter Email">

                            <span class="text-danger">

                                <?php echo $emailErr; ?>

                            </span>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input type="password" name="password" class="form-control" placeholder="Enter Password">

                            <span class="text-danger">

                                <?php echo $passwordErr; ?>

                            </span>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Select Role
                            </label>

                            <select name="role" class="form-select">

                                <option value="">
                                    Choose Role
                                </option>

                                <option value="teacher">
                                    Teacher
                                </option>

                                <option value="student">
                                    Student
                                </option>

                                 <option value="Admin">
                                    Admin
                                </option>

                            </select>

                            <span class="text-danger">

                                <?php echo $roleErr; ?>

                            </span>

                        </div>


                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

</html>