<?php
session_start();

include '../db/db.php';
 include '../pages/session_check.php';




$limit = 5;
$page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
if ($page < 1) {
    $page = 1;
}


$start_from = ($page - 1) * $limit;

$sql = "SELECT * FROM users WHERE role = 'student' LIMIT $start_from, $limit";
$result = $conn->query($sql);

$total_query = "SELECT COUNT(*) as total FROM users WHERE role = 'student'";
$total_result = $conn->query($total_query);

$total_row = mysqli_fetch_assoc($total_result);

$total_records = $total_row['total'];

$totalpages = ceil($total_records / $limit);



?>

<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Dashboard</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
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
               <a class="nav-link" href="issued_books.php">
                    Requested Books
                </a>


                <a class="nav-link text-danger" href="../pages/logout.php">
                    Logout
                </a>

            </div>




        </div>

    </nav>


    <div class="container mt-5">

        <h1 class="mb-3">
            Welcome <?php echo $_SESSION['username']; ?>
        </h1>

        <div class="card p-4 shadow mb-4">

            <h3>
                School  Library Management System
            </h3>

            <p>
                Manage books, issue records and students.
            </p>

        </div>
        <nav class="navbar navbar-light bg-light">
            <div class="container-fluid">
                <form class="d-flex">
                    <input class="form-control me-2" id="searchbtn" type="search" placeholder="Search"
                        aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </nav>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>id</th>
                    <th>username</th>
                    <th>email</th>

                    <th>role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="search_result">

            </tbody>
            <tbody>

                <?php
                if ($result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {
                        ?>

                        <tr>
                            <td><?php echo $row['id'] ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['email']; ?> </td>
                            <td><?php echo $row['role']; ?></td>
                            <td>
                               <a href="delete_student.php?id=<?php echo $row['id']."&page=".$page; ?>" class="btn btn-danger btn-sm">Delete Student</a>
                        </tr>

                        <?php
                    }

                } else {

                    echo "<tr><td colspan='4'>No Records Found</td></tr>";
                }
                ?>

            </tbody>


        </table>
        <script src="javascript/script.js"></script>
        <div class="d-flex justify-content-center gap-3 mt-3">

            <a href="teacher_dashboard.php?page=<?php echo $page - 1; ?>" class="btn btn-primary">
                PREVIOUS
            </a>


            <?php
            echo "<button type='button'>$page</button>";
            ?>



            <a href="teacher_dashboard.php?page=<?php
            if ($page + 1 > $totalpages) {
                echo $page;
            } else {
                echo $page + 1;
            }





            ?>" class="btn btn-success">
                NEXT


            </a>

        </div>
    </div>

</body>

</html>