<?php
$connection = mysqli_connect("localhost", "root", "", "assignment");

if (!$connection) {
    die("No Connection: " . mysqli_connect_error());
}
?>