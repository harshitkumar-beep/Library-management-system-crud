<?php
session_start();
require '../db/db.php';



$sql = "SELECT * FROM books";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://jquery.com/"></script>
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

                <tbody>

                <?php
                if($result->num_rows > 0){

                    while($row = $result->fetch_assoc()){
                ?>

                    <tr>

                        <td><?php echo $row['book_id']; ?></td>

                        <td><?php echo $row['book_name']; ?></td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td><?php echo $row['available_books']; ?></td>

                    </tr>

                <?php
                    }

                } else {

                    echo "<tr><td colspan='4'>No Books Found</td></tr>";
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>
    <script>
       $(document).ready(function()){
        $(#loadbooks).click(function(data)){
            $.ajax({
             
              url:"fetch_books.php",
              type: "POST",
              data : id,
              datatype:"json";
                  
              
              success: function(data){
                 let row = "";
                
                 $.each(data,function(index,book){
                   row +=
                   <tr>
                    
                 })
              } 
            })

        }
       }



    </script>
</body>
</html>