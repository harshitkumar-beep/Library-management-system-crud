<?php

include "../db/db.php";

$limit = 3;

$page = isset($_POST['page_no']) ? (int) $_POST['page_no'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;


/* FETCH STUDENTS */

$sql = "SELECT * FROM users 
        WHERE role = 'teacher'
        LIMIT $offset, $limit";

$result = mysqli_query($conn, $sql);


/* TABLE START */

$output = "

<table class='table table-bordered table-striped'>

<tr>
    <th>ID</th>
    <th>teacher Name</th>
    <th>email</th>
     <th>role</th>
</tr>

";


/* STUDENT DATA */

while ($row = mysqli_fetch_assoc($result)) {

    $output .= "

    <tr>
        <td>{$row['id']}</td>
        <td>{$row['username']}</td>
        <td>{$row['email']} </td>
        <td>{$row['role']}</td>
    </tr>

    ";
}


/* TABLE END */

$output .= "</table>";



/* TOTAL RECORDS */

$count_sql = "SELECT COUNT(*) AS total 
              FROM users 
              WHERE role = 'teacher'";

$count_result = mysqli_query($conn, $count_sql);

$count_row = mysqli_fetch_assoc($count_result);

$total_records = $count_row['total'];

$total_pages = ceil($total_records / $limit);



/* PAGINATION START */

$output .= "<ul class='pagination'>";


/* PREVIOUS BUTTON */

if ($page > 1) {

    $previous = $page - 1;

    $output .= "

    <li class='page-item'>
        <a href='' class='page-link' id='{$previous}'>
            Previous
        </a>
    </li>

    ";
}


/* PAGE NUMBERS */



    $active = "active";

    $output .= "

    <li class='page-item {$active}'>
        <a href='' class='page-link' id='{$i}'>
            {$page}/{$total_pages}
        </a>
    </li>

    ";



/* NEXT BUTTON */

if ($page < $total_pages) {

    $next = $page + 1;

    $output .= "

    <li class='page-item'>
        <a href='' class='page-link' id='{$next}'>
            Next
        </a>
    </li>

    ";
}


/* PAGINATION END */

$output .= "</ul>";
echo $output;

?>