<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "gale";

$conn =mysqli_connect($host , $user , $password , $database)

if (!$conn) {
    die("koneksi datbase gagal: " . mysqli_connect_error())
}

