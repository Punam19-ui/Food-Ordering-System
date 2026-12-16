<?php
include('db.php');
$data = json_decode(file_get_contents("php://input"));
$id = isset($data->id) ? $data->id : "";

$query = "DELETE FROM food_items WHERE fid = '$id'";
if (mysqli_query($connect, $query)) {
    echo "Food Item Deleted Successfully!";
} else {
    echo "Error deleting record: " . mysqli_error($connect);
}
?>
