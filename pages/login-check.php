<?php

session_start();

include '../db/db.php';







if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["Username"];

    $password = $_POST["password"];

    $message = "";
    // GET USER
    $sql = "SELECT * FROM users
            WHERE username='$username'";

    $result = $conn->query($sql);


    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();


        // VERIFY PASSWORD
        if (password_verify($password, $row['password'])) {

            $_SESSION['username'] = $row['username'];

            $_SESSION['student_id'] = $row['id'];

            $_SESSION['role'] = $row['role'];
            $_SESSION['LAST_ACTIVITY'] = time();

            // ROLE CHECK
            if ($row['role'] == "teacher") {

                header("Location: ../teacher/teacher_dashboard.php");

            } elseif ($row['role'] == "student") {

                header("Location: ../student/student_dashboard.php");
            }
             elseif ($row['role'] == "Admin") {
                  
               
             
                header("Location: ../admin/admin_dashboard.php");
            } 
             

            exit();

        } else {

            echo "Invalid Username or Password";
            echo "
                     
                  <a href='login.php'>back</a>
          ";


        }

    } else {

        echo "User Not Found";
    }
}

?>