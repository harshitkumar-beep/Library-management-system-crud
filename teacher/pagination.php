<?php 

    require_once "../db/db.php";
    include '../pages/session_check.php';

    $limit = 5;  
        
    if ($page=isset($_GET["page"])??'') { 
      $page = $_GET["page"]; 
    } 
    else { 
      $page=1; 
    };

    $start_from = ($page-1) * $limit;  

    $sql = "SELECT * FROM users WHERE role = 'student'LIMIT $start_from, $limit";  
    $result = $conn->query ($sql); 
    


  
  ?>
  