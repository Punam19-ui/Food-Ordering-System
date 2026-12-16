<?php
include('db.php');
$data = json_decode(file_get_contents("php://input"));
$fname = isset($data->fname) ? $data->fname : "";
$fdesc = isset($data->fdesc) ? $data->fdesc : "";
$fprice = isset($data->fprice) ? $data->fprice : "";
$btnname = isset($data->btnname) ? $data->btnname : "";
$id = isset($data->id) ? $data->id : "";

if ($btnname == 'Add') {
    $query = "INSERT INTO food_items(fname, fdesc, fprice) VALUES('$fname', '$fdesc', '$fprice')";
    if (mysqli_query($connect, $query)) {
        echo "Food Item Added Successfully!";
    } else {
        echo "Error: " . mysqli_error($connect);
    }
} elseif ($btnname == 'Update') {
    $query = "UPDATE food_items SET fname='$fname', fdesc='$fdesc', fprice='$fprice' WHERE fid='$id'";
    if (mysqli_query($connect, $query)) {
        echo "Food Item Updated Successfully!";
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}
?>