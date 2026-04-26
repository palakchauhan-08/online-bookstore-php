<?php
$conn = mysqli_connect("localhost", "root", "palak08", "bookstore");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>