<?php

require "../db/db.php";
include '../pages/session_check.php';

$search_result = $_POST['search'];

$sql = "SELECT * FROM users
        WHERE username LIKE '$search_result%'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){

    echo "

    <tr>

        <td>".$row['id']."</td>

        <td>".$row['username']."</td>

        <td>".$row['email']."</td>

        <td>".$row['role']."</td>

        <td>

            <a href='delete_student.php?id=".$row['id']."' 
               class='btn btn-danger btn-sm'>

               Delete

            </a>

        </td>

    </tr>

    ";
}

?>