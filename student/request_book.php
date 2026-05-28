<?php
session_start();

require '../db/db.php';
include '../pages/session_check.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $class_name = $_POST['class_name'];
    $book_name = $_POST['book_name'];
    $student_name = $_SESSION['username'];
    $sql1 = "SELECT * FROM Class WHERE class_name = '$class_name'  ";
    $result = $conn->query($sql1);



    $sql = "INSERT INTO request_books (class_name, student_name, book_name)
             VALUES ('$class_name', '$student_name', '$book_name')";


    if ($conn->query($sql) === TRUE) {

        $message = "Book request submitted successfully!";

    } else {

        $message = $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Request a book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div>
        <a href="student_dashboard.php" class="btn btn-outline-primary d-flex justify-content-center">Home</a>
    </div>

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow p-4">

                    <h2 class="text-center mb-4 text-primary">
                        Request book
                    </h2>

                    <?php
                    if ($message != "") {
                        ?>

                        <div class="alert alert-info">

                            <?php echo $message; ?>

                        </div>

                        <?php
                    }
                    ?>

                    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">

                        <div class="mb-3">
                            <label for="writeabookname" class="form-label">Write a book name</label>
                            <textarea class="form-control" rows="3" name="book_name" required></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                For class
                            </label>
                            <select name="class_name" class="form-select" required>

                                <option value="">
                                    Select a class
                                </option>

                                <?php
                                $sql = "SELECT * FROM Class";
                                $result = $conn->query($sql);

                                while ($row = $result->fetch_assoc()) {
                                    ?>

                                    <option value="<?php echo $row['class_name']; ?>">

                                        <?php echo $row['class_name']; ?>

                                    </option>

                                    <?php
                                }
                                ?>

                            </select>


                        </div>

                        <button type="submit" class="btn btn-success w-100" onclick="showMessage()">

                            Submit Bookname

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>
        function showMessage() {
            alert("Book request Successfully!");
        }
    </script>


</body>

</html>