<?php
    $servername = "localhost";
    $username= "root";
    $password = "phpmyadmin";
    $dbname = "Harshit";
    
    $conn = new mysqli ($servername,$username,$password,$dbname);

    if($conn->connect_error){
        die("connection failed:".$conn->connect_error);
    }
    // echo "Connected Successfully";


