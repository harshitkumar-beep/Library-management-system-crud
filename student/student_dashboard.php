<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
   <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">
                Library System
            </a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link" href="issue_book.php">
                    Issue Book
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

        <h1 class="mb-3">Student Dashboard</h1>

        <h2 class="text-secondary">
            Welcome to Library
        </h2>

    </div>
    
    
        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Book Name</th>
                <th>Author Name</th>
                <th>Quantity</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody>

        <?php
        if($result->num_rows > 0){

            while($row = $result->fetch_assoc()){
        ?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo $row['book_name']; ?>
                </td>

                <td>
                    <?php echo $row['author_name']; ?>
                </td>

                <td>
                    <?php echo $row['quantity']; ?>
                </td>

                <td>

                    <a href="../pages/issue-book.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-primary btn-sm">
                        Issue Book
                    </a>

                </td>

            </tr>

        <?php
            }

        } else {

            echo "<tr><td colspan='5'>No Books Found</td></tr>";
        }
        ?>

        </tbody>

    </table>

</body>
</html>
