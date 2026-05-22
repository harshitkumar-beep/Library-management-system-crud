<?php
require_once '../db/db.php';

$limit = 5;

$sql ="SELECT * FROM books where is_deleted=0";
$result = $conn->query( $sql);

$books =[];

while( $row = $result->fetch_assoc() ) {
    $books[] = $row;
}

echo json_encode($books );

?>