<?php

session_start();

require '../db/db.php';
include '../pages/session_check.php';

if(isset($_GET['issue_id'])){

    $issue_id = $_GET['issue_id'];

    
    $get_book = "SELECT * FROM issued_books
                 WHERE issue_id='$issue_id'";

    $result = $conn->query($get_book);

    $row = $result->fetch_assoc();

    $book_id = $row['book_id'];


    
    $sql = "UPDATE issued_books
            SET status='Returned'
            WHERE issue_id='$issue_id'";

    if($conn->query($sql) == TRUE){

        // INCREASE AVAILABLE BOOKS
        $update_book = "UPDATE books
                        SET available_books =
                        available_books + 1,quantity = quantity + 1
                        WHERE book_id='$book_id' & is_deleted=0";

        $conn->query($update_book);
         
        

        header("Location:my_books.php");

        exit();
    }
}

?>