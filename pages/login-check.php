<?php
 session_start();
include '../db/db.php';

if($_SERVER["REQUEST_METHOD"]== "POST"){
    $username = $_POST["Username"];
    $password = $_POST["password"];

    $sql ="SELECT * FROM users
            WHERE username ='$username'
            AND password = '$password'";

       $result = $conn->query($sql);
       
       if($result->num_rows > 0){
             
       $row = $result->fetch_assoc();

       $_SESSION['username'] = $row['username']; 

       $_SESSION['student_id'] = $row['id'];
       $_SESSION['role'] = $row['role'];

       if($row['role']== "teacher"){
                  header("Location: ../teacher/teacher_dashboard.php");
       } elseif($row['role']=="student"){
                  header("Location:../student/student_dashboard.php");
       }
       exit();
       } else {
          echo "Invalid Username or password";
       } 

}
?>