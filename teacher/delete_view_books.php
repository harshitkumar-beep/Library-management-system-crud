<?php
include '../db/db.php';

if(isset($_GET['book_id'])){
    $book_id= $_GET['book_id'];
    $sql = "DELETE FROM books WHERE book_id = '$book_id'";
    
    if($conn->query($sql)===TRUE) {
        header("Location: view_books.php");
        exit();
    }  else {
         echo "Error deleting record";  
    }
}

?>