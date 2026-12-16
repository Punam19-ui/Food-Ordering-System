<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include('db.php');
$output = array();
$query = "SELECT * FROM food_items";
$result = mysqli_query($connect, $query);

while ($row = mysqli_fetch_array($result)) {
    $output[] = $row;
}

echo json_encode(array("records" => $output));
?>
