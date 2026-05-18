<?php
session_start();

include '../db/db.php';

$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$sql = "SELECT * FROM users
            WHERE role = 'student' 
                LIMIT $start, $limit";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand">
                Teacher Panel
            </a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link" href="add_books.php">
                    Add Book
                </a>

                <a class="nav-link" href="view_books.php">
                    View Books
                </a>

                <a class="nav-link" href="issued_books.php">
                    Issued Books
                </a>

                <a class="nav-link text-danger" href="../pages/logout.php">
                    Logout
                </a>

            </div>

        </div>

    </nav>

    
    <div class="container mt-5">

        <h1 class="mb-3">
            Welcome Teacher
        </h1>

        <div class="card p-4 shadow mb-4">

            <h3>
                Library Management System
            </h3>

            <p>
                Manage books, issue records and students.
            </p>

        </div>


        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>id</th>
                    <th>username</th>
                    <th>email</th>
                    
                    <th>role</th>
                </tr>
            </thead>

            <tbody>

            <?php
            if($result->num_rows > 0){

                while($row = $result->fetch_assoc()){
            ?>

                <tr>
                    <td><?php echo $row ['id']?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['email']; ?>  </td>
                    <td><?php echo $row['role']; ?></td>

                </tr>

            <?php
                }

            } else {

                echo "<tr><td colspan='4'>No Records Found</td></tr>";
            }
            ?>

            </tbody>

        </table>
        <?php

       $totalQuery = "SELECT COUNT(*) as total FROM users WHERE role = 'student'";

       $totalResult = $conn->query($totalQuery);

       $totalRow = $totalResult->fetch_assoc();

        $totalRecords = $totalRow['total'];

       $totalPages = ceil($totalRecords / $limit);

for($i = 1; $i <= $totalPages; $i++){
    
    echo "<a href='teacher_dashboard.php?page=$i' class='btn btn-primary m-1'>$i</a>";
}
?>
   
    </div>

</body>
</html>