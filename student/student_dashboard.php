<?php
session_start();
require '../db/db.php';
include '../pages/session_check.php';




$sql = "SELECT * FROM books WHERE is_deleted=0";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand" href="#">
                Library System
            </a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link" href="issue_book.php">
                    Issue Book
                </a>

               <a class="nav-link" href="request_book.php">
                    Request a Book
                </a>



                <a class="nav-link" href="my_books.php">
                    My Books
                </a>

                <a class="nav-link text-danger" href="../pages/logout.php">
                    Logout
                </a>

            </div>

        </div>

    </nav>

    <div class="container mt-5">

        <h1 class="mb-3">
            Student Dashboard
        </h1>

        <h4 class="text-secondary mb-4">
            Welcome <?php echo $_SESSION['username']; ?>
        </h4>

       <button type="submit" id="loadbooks" class="btn btn-success w-100">

                        Available Books

                    </button>

            <table class="table table-bordered table-hover table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Book Name</th>
                        <th>Quantity</th>
                        <th>Available Books</th>
                        
                    </tr>

                </thead>

                <tbody id="tableBody">

                 </tbody>
            </table>
         <script src = "javascript/script.js"></script>
        </div>

    </div>
    </body>
</html>