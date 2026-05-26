<?php
session_start();

require '../db/db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);


if(!isset($_SESSION['student_id'])){
   // die("Login Required");
}

$student_id = $_SESSION['student_id'];


$message = "";
$checkbooks = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $book_name = $_POST['book_name'];
    $issue_date = $_POST['issue_date'];
    $status = $_POST['status']; 

    // die($_SESSION['id']);
    $student_id = $_SESSION['student_id'];
    // print_r($student_id);
    

    $sql = "SELECT * FROM books WHERE book_name = '$book_name'  ";
    $result = $conn->query($sql);
   if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $book_id = $row["book_id"];
                }
   }

    $checkbooks = "SELECT * FROM issued_books
                    WHERE book_name = '$book_name'
                    AND student_id = '$student_id'
                    AND status = 'Active'
                    ";

    $result = $conn->query($checkbooks);

    if ($result->num_rows > 0) {

        $message = "Book is already issued by you";

    } else {

        $sql = "INSERT INTO issued_books(book_name, issue_date, status,student_id,book_id)
            VALUES('$book_name', '$issue_date', '$status', '$student_id','$book_id')";
           
    if($conn->query($sql) == TRUE){
      $sql2 =  "UPDATE books
                        SET available_books =available_books -1,
                        quantity = quantity -1
                        WHERE book_id='$book_id'";
          $result2 = $conn->query($sql2);

    header("Location: my_books.php");
    exit();


        } else {

            $message = $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Issue Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark">

    <div>
        <a href="student_dashboard.php" class="btn btn-outline-primary d-flex justify-content-center">Home</a>
    </div>

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow p-4">

                    <h2 class="text-center mb-4 text-primary">
                        Issue Book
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

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Select Book
                            </label>

                            <select name="book_name" class="form-select" required>

                                <option value="">
                                    Select Book
                                </option>

                                <?php
                                $sql = "SELECT * FROM books";
                                $result = $conn->query($sql);

                                while ($row = $result->fetch_assoc()) {
                                    ?>

                                    <option value="<?php echo $row['book_name']; ?>">

                                        <?php echo $row['book_name']; ?>

                                    </option>

                                    <?php
                                }
                                ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Issue Date
                            </label>

                            <input type="datetime-local" name="issue_date" class="form-control"
                                value="<?php echo date('Y-m-d\TH:i'); ?>" required>



                        </div>
                        <div class="mb-3">

                            <label class="form-label">
                                Status
                            </label>
                            <select name="status" class="form-select" required>

                                <option value="">
                                    Select Status
                                </option>

                                <option value="Active">
                                    Active
                                </option>

                                
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">

                            Issue Book

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

</html>