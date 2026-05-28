<?php

session_start();

require '../db/db.php';
include '../pages/session_check.php';

if(!isset($_SESSION['student_id'])){

    header("location:login.php");
    exit();
}

$student_id = $_SESSION['student_id'];


// FETCH STUDENT ISSUED BOOKS
$sql = "SELECT issued_books.*, users.username
        FROM issued_books
        INNER JOIN users
        ON issued_books.student_id = users.id
        WHERE users.id = '$student_id'";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>My Books</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
    

</head>

<body class="bg-light">

<div class="container mt-5">
     <a
    href="student_dashboard.php"
    class="btn btn-outline-primary d-flex justify-content-center"
    >
    Home
    </a>


    <div class="card shadow p-4">
          

        <h2 class="text-center text-primary mb-4">
            My Issued Books
        </h2>

        <table class="table table-bordered table-striped table-hover">

            <tr class="table-dark">

                <th>ID</th>
                <th>Student Name</th>
                <th>Book Name</th>
                <th>Issue Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Action</th>

            </tr>

            <?php
            if($result->num_rows > 0){

                while($row = $result->fetch_assoc()){
            ?>

            <tr>

                <td>
                    <?php echo $row['issue_id']; ?>
                </td>

                <td>
                    <?php echo $row['username']; ?>
                </td>

                <td>
                    <?php echo $row['book_name']; ?>
                </td>

                <td>
                    <?php echo $row['issue_date']; ?>
                </td>
                 <td>
                    <?php echo $row['return_date']; ?>
                </td>
                <td>
                    <?php echo $row['status']; ?>
                </td>

                <td>

                <?php
                if($row['status'] == "Active"){
                ?>

                <a
                href="return_books.php?issue_id=<?php echo $row['issue_id']; ?>"
                class="btn btn-danger btn-sm"
                >
                    Return Book
                </a>

                <?php
                } else {
                ?>

                <button
                class="btn btn-success btn-sm"
                disabled
                >
                    Returned
                </button>

                <?php
                }
                ?>

                </td>

            </tr>

            <?php
                }

            } else {

                echo "
                <tr>
                    <td colspan='6' class='text-center text-danger'>
                        No Books Issued
                    </td>
                </tr>";
            }
            ?>

        </table>

    </div>

    

</div>

</body>
</html>