<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include DB connectection (must set $connect)
include('db.php');

$response = ["records" => [], "status" => "ok", "error" => ""];

// make sure $connect exists
if (!isset($connect) || !$connect) {
    $response["status"] = "error";
    $response["error"] = "Database connection not found or failed.";
    echo json_encode($response);
    exit;
}

$query = "SELECT * FROM food_items ORDER BY fname ASC";
$result = mysqli_query($connect, $query);

if ($result === false) {
    $response["status"] = "error";
    $response["error"] = "SQL error: " . mysqli_error($connect);
    echo json_encode($response);
    exit;
}

while ($row = mysqli_fetch_assoc($result)) {
    $response["records"][] = $row;
}

echo json_encode($response);
?>
