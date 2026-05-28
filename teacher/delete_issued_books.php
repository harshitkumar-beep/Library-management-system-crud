<?php
include '../db/db.php';
include '../pages/session_check.php';

if(isset($_GET['issue_id'])){
    $issue_id= $_GET['issue_id'];
    $sql = "DELETE FROM issued_books WHERE issue_id = '$issue_id'";
    
    if($conn->query($sql)===TRUE) {
        header("Location: issued_books.php");
        exit();
    }  else {
         echo "Error deleting record";  
    }
}

?>