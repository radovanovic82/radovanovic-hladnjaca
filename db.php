<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "hladnjaca";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Greška pri povezivanju: " . $conn->connect_error);
}

?>