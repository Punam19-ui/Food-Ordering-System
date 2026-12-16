<?php

$connect = mysqli_connect("localhost", "root", "", "fooddb");

if (!$connect) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>