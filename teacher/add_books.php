<?php



require '../db/db.php';

$edit_mode = false;
$message = "";

$book_name = "";
$quantity = "";
$available_books = "";

$old_image = "";
$old_pdf = "";


// EDIT MODE
if(isset($_GET['book_id'])){

    $edit_mode = true;

    $book_id = $_GET['book_id'];

    $edit = "SELECT * FROM books WHERE book_id='$book_id' AND is_deleted=0";

    $result = $conn->query($edit);

    $edit_row = $result->fetch_assoc();

    $book_name = $edit_row['book_name'];
    $quantity = $edit_row['quantity'];
    $available_books = $edit_row['available_books'];

    $old_image = $edit_row['image'];
    $old_pdf = $edit_row['pdf_file'];
}



// FORM SUBMIT
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $book_name = $_POST['book_name'];
    $quantity = $_POST['quantity'];
    $available_books = $_POST['available_books'];


    // IMAGE
    if($_FILES['image']['name'] != ""){

        $image = $_FILES['image']['name'];

        $temp_image = $_FILES['image']['tmp_name'];

        move_uploaded_file(
            $temp_image,
            "../uploads/images/".$image
        );

    } else {

        $image = $old_image;
    }


    // PDF
    if($_FILES['pdf_file']['name'] != ""){

        $pdf_file = $_FILES['pdf_file']['name'];

        $temp_pdf = $_FILES['pdf_file']['tmp_name'];

        move_uploaded_file(
            $temp_pdf,
            "../uploads/pdfs/".$pdf_file
        );

    } else {

        $pdf_file = $old_pdf;
    }



    // UPDATE
    if(isset($_GET['book_id'])){

        $book_id = $_GET['book_id'];

        $sql = "UPDATE books
                SET
                book_name='$book_name',
                quantity='$quantity',
                available_books='$available_books',
                image='$image',
                pdf_file='$pdf_file'
                WHERE book_id='$book_id' AND is_deleted=0";

    } else {

        // INSERT
        $sql = "INSERT INTO books
                (
                    book_name,
                    quantity,
                    available_books,
                    image,
                    pdf_file
                )
                VALUES
                (
                    '$book_name',
                    '$quantity',
                    '$available_books',
                    '$image',
                    '$pdf_file'
                )";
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

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    >

</head>

<body class="bg-light">

<div class="container-fluid">
 <a
    href="teacher_dashboard.php"
    class="btn btn-outline-primary d-flex justify-content-center"
    >
        Home
    </a>

</div>


<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-4">

                <h2 class="text-center mb-4">

                    <?php
                    if($edit_mode){
                        echo "Update Book";
                    } else {
                        echo "Add New Book";
                    }
                    ?>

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


                <form
                method="POST"
                enctype="multipart/form-data"
                >

                    <!-- BOOK NAME -->

                    <div class="mb-3">

                        <label class="form-label">
                            Book Name
                        </label>

                        <input
                        type="text"
                        name="book_name"
                        class="form-control"
                        required
                        value="<?php echo $book_name; ?>"
                        >

                    </div>



                    <!-- QUANTITY -->

                    <div class="mb-3">

                        <label class="form-label">
                            Quantity
                        </label>

                        <input
                        type="number"
                        name="quantity"
                        class="form-control"
                        required
                        value="<?php echo $quantity; ?>"
                        >

                    </div>



                    <!-- AVAILABLE BOOKS -->

                    <div class="mb-3">

                        <label class="form-label">
                            Available Books
                        </label>

                        <input
                        type="number"
                        name="available_books"
                        class="form-control"
                        required
                        value="<?php echo $available_books; ?>"
                        >

                    </div>



                    <!-- IMAGE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Book Image
                        </label>

                        <input
                        type="file"
                        name="image"
                        class="form-control"
                        >

                        <?php
                        if($edit_mode && $old_image != ""){
                        ?>

                            <img
                            src="../uploads/images/<?php echo $old_image; ?>"
                            width="100"
                            class="mt-2"
                            >

                        <?php
                        }
                        ?>

                    </div>



                    <!-- PDF -->

                    <div class="mb-3">

                        <label class="form-label">
                            Book PDF
                        </label>

                        <input
                        type="file"
                        name="pdf_file"
                        class="form-control"
                        >

                        <?php
                        if($edit_mode && $old_pdf != ""){
                        ?>

                            <a
                            href="../uploads/pdfs/<?php echo $old_pdf; ?>"
                            target="_blank"
                            class="btn btn-primary btn-sm mt-2"
                            >
                                View Current PDF
                            </a>

                        <?php
                        }
                        ?>

                    </div>



                    <!-- BUTTON -->

                    <?php
                    if($edit_mode){
                    ?>

                        <button
                        type="submit"
                        class="btn btn-warning w-100"
                        >
                            Update Book
                        </button>

                    <?php
                    } else {
                    ?>

                        <button
                        type="submit"
                        class="btn btn-success w-100"
                        >
                            Add Book
                        </button>

                    <?php
                    }
                    ?>

                </form>

            </div>

        </div>

    </div>

   

</body>
</html>