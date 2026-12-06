<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "campus_lost_found"
);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

?>