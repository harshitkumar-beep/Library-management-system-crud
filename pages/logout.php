<?php
    
    require "../db/db.php";
    session_start();
    session_unset();
    session_destroy();

    header("location: Home_index.php");

?>
