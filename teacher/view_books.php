<?php
require '../db/db.php';
include '../pages/session_check.php';

$sql = "SELECT * FROM books where is_deleted=0";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    </div>
    <a href="teacher_dashboard.php" class="btn btn-outline-primary d-flex justify-content-center">Home</a>
</div>


<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-center mb-4 text-primary">
            Books List
        </h2>

        <table class="table table-bordered table-hover table-striped">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Book Name</th>
                    <th>Quantity</th>
                    <th>Available Books</th>
                    <th>Action</th>
                    <th>Image</th>
                    <th>PDF</th>
                </tr>

            </thead>

            <tbody>

            <?php
            while($row = $result->fetch_assoc()){
            ?>

                <tr>

               <td><?php echo $row['book_id']; ?></td>

              <td><?php echo $row['book_name']; ?></td>

              <td><?php echo $row['quantity']; ?></td>

            <td><?php echo $row['available_books']; ?></td>

              <td>

        <a href="add_books.php?book_id=<?php echo $row['book_id']; ?>"
           class="btn btn-warning btn-sm">
           Update
        </a>

        <a href="delete_view_books.php?book_id=<?php echo $row['book_id']; ?>" 
                   class="btn btn-danger btn-sm">
                  Delete
                </a>

    </td>
   <td>

<img
src="../uploads/images/<?php echo $row['image']; ?>"
width="80"
height="100"
>

</td>

<td>
<a
href="../uploads/pdf/<?php echo $row['pdf_file']; ?>"
target="_blank"
class="btn btn-primary btn-sm"
>
View PDF
</a>
  </td>  

</tr>
            <?php
            }
            ?>

            </tbody>

        </table>
        
    
</body>
</html>