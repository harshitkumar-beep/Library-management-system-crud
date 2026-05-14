<?php 
require '../db/db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['username']) &&
       isset($_POST['email']) &&
       isset($_POST['password']) &&
       isset($_POST['role'])){

        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $role = trim($_POST['role']);
      
        if(empty($username)){
                $usernameErr="username is required";
        }
        elseif(!preg_match("/^[a-zA-Z]*$/",$username)){
                $username ="only letters and spaces allowed";
        }

        if(empty($email)){
                $emailErr = "Email is required";
        }
        elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                        $emailErr = "Invalid email format";
        }

        if(empty($password)){
                $passwordErr="Password is required";
        }elseif(strlen($password) < 6){
                $passwordErr = "Password must be at least 6 characters";
        }

        if(empty($role)){
                $roleErr="Role is required";
        }


        if(empty($username) || empty($email) || empty($password) || empty($role)){

            echo "All fields are required";
            header("location:sign_up.php");
            exit;
        } else {
                $sql= "INSERT INTO users
                (username,email,password,role)
                VALUES
                ('$username','$email','$password','$role')";

        if($conn->query($sql) === TRUE){
                
        echo "Registration Successful";
        } else {
                
        echo "Error: " . mysqli_error($conn);
        }
  
        }
        
          
       
       }
}



