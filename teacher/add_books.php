<?php
$message = "";
require '../db/db.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){

    
    $book_name = $_POST['book_name'];
    $quantity = $_POST['quantity'];
    $available_books = $_POST['available_books'];

    $sql = "INSERT INTO books( book_name, quantity,available_books)
            VALUES( '$book_name', '$quantity','$available_books')";

    if($conn->query($sql) == TRUE){

        $message = "Book Added Successfully";
        header("location:view_books.php");

    } else {

        $message = "Failed To Add Book";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-4">

                <h2 class="text-center mb-4">
                    Add New Book
                </h2>

                <?php
                if($message != ""){
                ?>

                    <div class="alert alert-info">
                        <?php echo $message; ?>
                    </div>

                <?php
                }
                ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            book_name
                        </label>

                        <input 
                            type="text" 
                            name="book_name"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            quantity
                        </label>

                        <input 
                            type="text" 
                            name="quantity"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            available_books
                        </label>

                        <input 
                            type="number" 
                            name="available_books"
                            class="form-control"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Add Book
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
    
</body>
</html>