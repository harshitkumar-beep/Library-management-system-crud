<?php
session_start();


include '../db/db.php';

if (isset($_GET['id'])) {
    $id = ($_GET['id']);
    $sql = "DELETE FROM users  WHERE id ='$id'";

    $page=$_GET['page']; 

    if ($conn->query($sql) === TRUE) {

        header("Location:teacher_dashboard.php?page=".$page);
        exit();
    } else {
        echo "Error deleting record";
    }

}
?>