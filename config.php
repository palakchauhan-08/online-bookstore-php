<?php

$host = "mysql.railway.internal";        // Railway se milega
$username = "root"; // Railway se milega
$password = "SgvhNKbbgJtrbtAPLAjCbxARyMhYVHRj"; // Railway se milega
$database = "railway"; // Railway se milega
$port = 3306;           // Railway se milega (usually 3306)

$conn = mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
