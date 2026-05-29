<?php

session_start();


    ?>
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin_dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
     <script src = "javascript/javascript.js"></script>
          <script src = "javascript/javascript1.js"></script>


</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand">
                Admin Panel
            </a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link" href="add_books.php">
                    Recent Activity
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
                TAGORE ACADEMY PUBLIC SCHOOL
            </h3>

            <p>
                Education and books
            </p>

            
                
        <button type="button" id="load-students" class="btn btn-success w-100">View Students </button>
         <div id="student-data" class="mt-4"></div>
         <br>
        <button type="button" id="load-teacher" class="btn btn-success w-100">View teachers </button>
         <div id="teacher-data" class="mt-4"></div> 
   </div>

</div>

   
</body>

</html>