<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include('db.php'); // using $connect as defined in db.php

// Read JSON input from Angular
$data = json_decode(file_get_contents("php://input"));

$fname = isset($data->fname) ? trim($data->fname) : "";
$fdesc = isset($data->fdesc) ? trim($data->fdesc) : "";
$fprice = isset($data->fprice) ? trim($data->fprice) : "";

// Base query
$query = "SELECT * FROM food_items WHERE 1";

// Apply filters based on search input
if ($fname != "") {
    $query .= " AND fname LIKE '%" . mysqli_real_escape_string($connect, $fname) . "%'";
}
if ($fdesc != "") {
    $query .= " AND fdesc LIKE '%" . mysqli_real_escape_string($connect, $fdesc) . "%'";
}
if ($fprice != "") {
    $query .= " AND fprice = '" . mysqli_real_escape_string($connect, $fprice) . "'";
}

$result = mysqli_query($connect, $query);

// Prepare JSON response
$response = array();
$response["records"] = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $record = array();
        $record["fid"] = $row["fid"];
        $record["fname"] = $row["fname"];
        $record["fdesc"] = $row["fdesc"];
        $record["fprice"] = $row["fprice"];
        array_push($response["records"], $record);
    }
} else {
    $response["records"] = [];
}

// Send JSON response
echo json_encode($response);
?>
