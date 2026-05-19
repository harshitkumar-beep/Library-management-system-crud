<?php

require '../db/db.php';

$edit_mode = false;
$message = "";

$book_name = "";
$quantity = "";
$available_books = "";

$button = "Add Book";


// EDIT MODE
if(isset($_GET['book_id'])){
      $edit_mode = true;
    $book_id = $_GET['book_id'];

    $edit = "SELECT * FROM books WHERE book_id='$book_id'";

    $result = $conn->query($edit);

    $edit_row = $result->fetch_assoc();

    $book_name = $edit_row['book_name'];
    $quantity = $edit_row['quantity'];
    $available_books = $edit_row['available_books'];

    $button = "Update Book";
}



// FORM SUBMIT
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $book_name = $_POST['book_name'];
    $quantity = $_POST['quantity'];
    $available_books = $_POST['available_books'];



    // UPDATE
    if(isset($_GET['book_id'])){

        $book_id = $_GET['book_id'];

        $sql = "UPDATE books
                SET
                book_name='$book_name',
                quantity='$quantity',
                available_books='$available_books'
                WHERE book_id='$book_id'";

    } else {

        // INSERT
        $sql = "INSERT INTO books(book_name, quantity, available_books)
                VALUES('$book_name', '$quantity', '$available_books')";
    }



    if($conn->query($sql) == TRUE){

        header("Location:view_books.php");
        exit();

    } else {

        $message = "Operation Failed";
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

                <form method="POST"  enctype="multipart/form-data">

                    <div class="mb-3">

                        <label class="form-label">
                            book_name
                        </label>

                        <input 
                            type="text" 
                            name="book_name"
                            class="form-control"
                            required
                            value="<?php echo $book_name; ?>"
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
                             value="<?php echo $quantity; ?>"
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
                            value="<?php  echo $available_books; ?>"
                        >

                    </div>

                    <?php
if($edit_mode){
?>

<button type="submit" class="btn btn-warning w-100">
    Update Book
</button>

<?php
} else {
?>

<button type="submit" class="btn btn-success w-100">
    Add Book
</button>

<?php
}
?>
                 
                    <div class="mb-3">

                    <label class="form-label">
                        Book Image
                  </label>

                   <input type="file"
                   name="image"
                   class="form-control">
                   
                   </div>
                
                   <div class="mb-3">

                 <label class="form-label">
                 Book PDF
                 </label>

                 <input type="file"
                 name="pdf_file"
                 class="form-control">

</div>


                </form>

            </div>

        </div>

    </div>

</div>
    <a href="teacher_dashboard.php" class="btn btn-outline-primary">Home</a>
</body>
</html>