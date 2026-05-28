<?php
include '../db/db.php';
include '../pages/session_check.php';

error_reporting(E_ALL);

if(isset($_GET['book_id'])){
    $book_id= ($_GET['book_id']);
    $sql = "UPDATE  books SET is_deleted=1 WHERE book_id = '$book_id'";
 
    
    if($conn->query($sql)===TRUE) {

        header("Location:view_books.php");
        exit();
    }  else {
         echo "Error deleting record";  
    }
    
}
?>